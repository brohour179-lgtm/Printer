<?php

class MonitorController extends Controller {
    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    private function logModel() {
        require_once __DIR__ . '/../models/PrinterLog.php';
        return new PrinterLog();
    }

    public function index() {
        Middleware::requireLogin();

        $printers = $this->printerModel()->all();
        $this->view('monitor/index', [
            'title' => 'Live Monitor',
            'printers' => $printers,
            'counts' => $this->printerModel()->statusCounts(),
            'logs' => $this->logModel()->recent(12),
        ]);
    }

    public function ping($id) {
        Middleware::requireLogin();
        Middleware::rateLimit('monitor-ping', 60, 60);
        Middleware::verifyCSRFToken();
        $this->model('ActivityLog')->record('security.monitor_ping', 'User requested single monitor ping');
        $printer = $this->printerModel()->findById(Security::routeInt($id));
        if (!$printer) {
            $this->json(['success' => false, 'errors' => ['Printer not found.']], 404);
        }

        $telemetry = $this->checkPrinter($printer);
        $this->printerModel()->updateTelemetry($printer['id'], $telemetry);
        $this->logModel()->create([
            'printer_id' => $printer['id'],
            'status' => $telemetry['status'],
            'ping_ms' => $telemetry['ping_ms'],
            'paper_count_recorded' => $printer['current_paper_count'] ?? null,
            'web_portal_status' => $telemetry['is_web_portal_ok'] ? 'Reachable' : 'Down',
            'error_message' => $telemetry['error_message'],
        ]);

        $this->json(['success' => true] + $telemetry);
    }

    public function pingAll() {
        Middleware::requireLogin();
        Middleware::rateLimit('monitor-ping-all', 5, 60);
        Middleware::verifyCSRFToken();
        $this->model('ActivityLog')->record('security.monitor_ping_all', 'User requested ping-all monitor check');

        $results = [];
        foreach ($this->printerModel()->all() as $printer) {
            $telemetry = $this->checkPrinter($printer);
            $this->printerModel()->updateTelemetry($printer['id'], $telemetry);
            $this->logModel()->create([
                'printer_id' => $printer['id'],
                'status' => $telemetry['status'],
                'ping_ms' => $telemetry['ping_ms'],
                'paper_count_recorded' => $printer['current_paper_count'] ?? null,
                'web_portal_status' => $telemetry['is_web_portal_ok'] ? 'Reachable' : 'Down',
                'error_message' => $telemetry['error_message'],
            ]);
            $results[] = ['printer_id' => (int) $printer['id'], 'code' => $printer['code']] + $telemetry;
        }

        $this->json(['success' => true, 'checked' => count($results), 'results' => $results]);
    }

    public function pingSelected() {
        Middleware::requireLogin();
        Middleware::rateLimit('monitor-ping-selected', 20, 60);
        Middleware::verifyCSRFToken();
        $this->model('ActivityLog')->record('security.monitor_ping_selected', 'User requested selected monitor status refresh');

        $tokens = array_filter(explode(',', $_POST['ids'] ?? ''));
        $pairs = [];
        foreach ($tokens as $token) {
            $id = Security::routeInt($token);
            if ($id > 0) {
                $pairs[$id] = $token;
            }
        }
        $pairs = array_slice($pairs, 0, 20, true);
        $results = [];
        $model = $this->printerModel();

        foreach ($pairs as $id => $requestId) {
            $printer = $model->findById($id);
            if (!$printer) {
                continue;
            }

            $telemetry = $this->checkPrinterFast($printer);
            $model->updateTelemetry($printer['id'], $telemetry);
            $results[] = ['printer_id' => (int) $printer['id'], 'request_id' => $requestId, 'code' => $printer['code']] + $telemetry;
        }

        $this->json(['success' => true, 'checked' => count($results), 'results' => $results]);
    }

    public function preview($id) {
        Middleware::requireLogin();

        $printer = $this->printerModel()->findById(Security::routeInt($id));
        if (!$printer || empty($printer['monitor_url'])) {
            $_SESSION['errors'] = ['Preview URL not found for this printer.'];
            $this->redirect('/printers');
        }

        $this->view('monitor/preview', [
            'title' => 'Website Preview',
            'printer' => $printer,
        ]);
    }

    private function checkPrinter($printer) {
        $ip = $printer['ip'] ?? '';
        $monitorUrl = trim($printer['monitor_url'] ?? '');

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            if ($monitorUrl !== '') {
                return $this->checkMonitorUrl($monitorUrl);
            }

            return [
                'status' => 'Error',
                'ping_ms' => null,
                'is_web_portal_ok' => 0,
                'checked_ports' => [],
                'error_message' => 'Invalid IP address.',
                'checked_at' => date('Y-m-d H:i:s'),
            ];
        }

        $started = microtime(true);
        $icmp = $this->pingHost($ip);
        $raw = $this->checkPort($ip, 9100, 0.6);
        $http = $this->checkPort($ip, 80, 0.45);
        $https = $this->checkPort($ip, 443, 0.45);
        $url = $monitorUrl !== '' ? $this->checkMonitorUrl($monitorUrl) : null;
        $snmp = $this->readSnmpSupplies($printer);
        $online = $icmp['ok'] || $raw['ok'] || ($url && $url['status'] === 'Online');
        $webOk = $http['ok'] || $https['ok'] || ($url && !empty($url['is_web_portal_ok']));
        $pingMs = $icmp['ok'] ? $icmp['ms'] : ($online ? (int) round((microtime(true) - $started) * 1000) : null);

        return [
            'status' => $online ? 'Online' : 'Offline',
            'ping_ms' => $pingMs,
            'is_web_portal_ok' => $webOk ? 1 : 0,
            'current_paper_count' => $snmp['paper_count'],
            'toner_level' => $snmp['toner_level'],
            'checked_ports' => [
                'icmp_ping' => $icmp['ok'],
                'raw_9100' => $raw['ok'],
                'http_80' => $http['ok'],
                'https_443' => $https['ok'],
                'monitor_url' => $monitorUrl,
                'snmp' => $snmp['available'],
            ],
            'error_message' => $online ? ($snmp['error'] ?: '') : ($icmp['error'] ?: ($raw['error'] ?: 'Printer is not reachable.')),
            'checked_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function checkMonitorUrl($url) {
        if (!Security::validateHttpUrl($url)) {
            return [
                'status' => 'Error',
                'ping_ms' => null,
                'is_web_portal_ok' => 0,
                'checked_ports' => [],
                'error_message' => 'Monitor URL is not allowed.',
                'checked_at' => date('Y-m-d H:i:s'),
            ];
        }

        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return [
                'status' => 'Error',
                'ping_ms' => null,
                'is_web_portal_ok' => 0,
                'checked_ports' => [],
                'error_message' => 'Monitor URL is invalid.',
                'checked_at' => date('Y-m-d H:i:s'),
            ];
        }

        $scheme = strtolower($parts['scheme'] ?? 'https');
        $port = (int) ($parts['port'] ?? ($scheme === 'http' ? 80 : 443));
        $started = microtime(true);
        $check = $this->checkPort($parts['host'], $port, 1.2);

        return [
            'status' => $check['ok'] ? 'Online' : 'Offline',
            'ping_ms' => $check['ok'] ? (int) round((microtime(true) - $started) * 1000) : null,
            'is_web_portal_ok' => $check['ok'] ? 1 : 0,
            'checked_ports' => [
                'monitor_url' => $url,
                'host' => $parts['host'],
                'port' => $port,
            ],
            'error_message' => $check['ok'] ? '' : ($check['error'] ?: 'Monitor URL is not reachable.'),
            'checked_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function checkPrinterFast($printer) {
        $ip = $printer['ip'] ?? '';
        $monitorUrl = trim($printer['monitor_url'] ?? '');

        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            $icmp = $this->pingHost($ip);
            if ($icmp['ok']) {
                $snmp = $this->readSnmpSupplies($printer);
                return [
                    'status' => 'Online',
                    'ping_ms' => $icmp['ms'],
                    'is_web_portal_ok' => !empty($printer['is_web_portal_ok']) ? 1 : 0,
                    'current_paper_count' => $snmp['paper_count'],
                    'toner_level' => $snmp['toner_level'],
                    'checked_ports' => ['icmp_ping' => true, 'snmp' => $snmp['available']],
                    'error_message' => $snmp['error'],
                    'checked_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        if ($monitorUrl !== '') {
            return $this->checkMonitorUrl($monitorUrl);
        }

        return [
            'status' => 'Offline',
            'ping_ms' => null,
            'is_web_portal_ok' => 0,
            'checked_ports' => ['icmp_ping' => false],
            'error_message' => 'Ping did not receive a reply.',
            'checked_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function readSnmpSupplies($printer) {
        $result = [
            'available' => false,
            'paper_count' => null,
            'toner_level' => null,
            'error' => '',
        ];

        if (!function_exists('snmp2_get')) {
            $result['error'] = 'SNMP extension is not enabled; using saved paper/toner values.';
            return $result;
        }

        $host = $printer['ip'] ?? '';
        if (!filter_var($host, FILTER_VALIDATE_IP)) {
            return $result;
        }

        $community = trim($printer['snmp_community'] ?? '') ?: 'public';
        $oids = [
            'paper_count' => [
                '1.3.6.1.2.1.43.8.2.1.10.1.1',
                '1.3.6.1.2.1.43.8.2.1.10.1.2',
            ],
            'toner_level' => [
                '1.3.6.1.2.1.43.11.1.1.9.1.1',
                '1.3.6.1.2.1.43.11.1.1.9.1.2',
            ],
        ];

        foreach ($oids as $key => $candidates) {
            foreach ($candidates as $oid) {
                $raw = @snmp2_get($host, $community, $oid, 450000, 0);
                $value = $this->snmpInt($raw);
                if ($value !== null && $value >= 0) {
                    $result[$key] = $key === 'toner_level' ? min(100, $value) : $value;
                    $result['available'] = true;
                    break;
                }
            }
        }

        if (!$result['available']) {
            $result['error'] = 'SNMP did not return paper or toner counters.';
        }

        return $result;
    }

    private function snmpInt($value) {
        if ($value === false || $value === null) {
            return null;
        }

        if (preg_match('/-?\d+/', (string) $value, $match)) {
            return (int) $match[0];
        }

        return null;
    }

    private function checkPort($host, $port, $timeout) {
        $errno = 0;
        $errstr = '';
        $socket = @fsockopen($host, $port, $errno, $errstr, $timeout);
        if ($socket) {
            fclose($socket);
            return ['ok' => true, 'error' => ''];
        }

        return ['ok' => false, 'error' => $errstr ?: ('Port ' . $port . ' closed or timed out.')];
    }

    private function pingHost($host) {
        $host = escapeshellarg($host);
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $command = $isWindows ? "ping -n 1 -w 450 {$host}" : "ping -c 1 -W 1 {$host}";
        $output = [];
        $code = 1;
        @exec($command, $output, $code);
        $text = implode("\n", $output);
        $ok = $code === 0 && (stripos($text, 'TTL=') !== false || stripos($text, 'ttl=') !== false);
        $ms = null;

        if (preg_match('/time[=<]([0-9]+)ms/i', $text, $match)) {
            $ms = (int) $match[1];
        } elseif (preg_match('/time=([0-9.]+)\s*ms/i', $text, $match)) {
            $ms = (int) round((float) $match[1]);
        }

        return [
            'ok' => $ok,
            'ms' => $ms,
            'error' => $ok ? '' : 'Ping did not receive a reply.',
        ];
    }
}
