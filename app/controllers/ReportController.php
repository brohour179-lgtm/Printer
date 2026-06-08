<?php

class ReportController extends Controller {
    private function jobModel() {
        require_once __DIR__ . '/../models/PrintJob.php';
        return new PrintJob();
    }

    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    public function index() {
        Middleware::requireLogin();

        $filters = $this->filters();
        $this->view('reports/index', [
            'title' => 'Reports',
            'jobs' => $this->jobModel()->all($filters),
            'summary' => $this->jobModel()->summary(),
            'printers' => $this->printerModel()->all(),
            'filters' => $filters,
        ]);
    }

    public function export() {
        Middleware::requireLogin();

        $format = strtolower($this->encryptedValue('format', 'csv'));
        $jobs = $this->jobModel()->all($this->filters());
        $fileName = 'print-report-' . date('Ymd-His');

        if ($format === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $fileName . '.pdf"');
            echo $this->simplePdf($jobs);
            exit();
        }

        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="' . $fileName . '.xls"');
        } else {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $fileName . '.csv"');
        }

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Date/Time', 'Username', 'Printer', 'Document', 'Pages', 'Status']);
        foreach ($jobs as $job) {
            fputcsv($out, [
                $job['created_at'],
                $job['user_name'] ?: $job['user_email'],
                $job['printer_name'] ?: $job['printer_code'],
                $job['document_name'],
                $job['pages_count'],
                $job['status'],
            ]);
        }
        fclose($out);
        exit();
    }

    public function filter() {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $filters = [
            'date_from' => trim($_POST['date_from'] ?? ''),
            'date_to' => trim($_POST['date_to'] ?? ''),
            'printer_id' => $this->decryptPostedValue('printer_id'),
            'status' => $this->decryptPostedValue('status'),
        ];

        $filters = array_filter($filters, function ($value) {
            return $value !== '';
        });

        $query = empty($filters) ? '' : '?' . Security::encryptedPayloadQuery('state', $filters);
        $this->redirect('/reports' . $query);
    }

    private function filters() {
        $state = $this->encryptedState();
        return [
            'date_from' => Security::sanitizeInput($state['date_from'] ?? ($_GET['date_from'] ?? '')),
            'date_to' => Security::sanitizeInput($state['date_to'] ?? ($_GET['date_to'] ?? '')),
            'printer_id' => Security::sanitizeInput($state['printer_id'] ?? ($_GET['printer_id'] ?? '')),
            'status' => Security::sanitizeInput($state['status'] ?? ($_GET['status'] ?? '')),
        ];
    }

    private function encryptedState() {
        return !empty($_GET['state_token']) ? Security::decryptUrlPayload($_GET['state_token']) : [];
    }

    private function encryptedValue($name, $fallback = '') {
        if (!empty($_GET[$name . '_token'])) {
            $value = Security::decryptUrlValue($_GET[$name . '_token']);
            return $value === null ? $fallback : Security::sanitizeInput($value);
        }

        return Security::sanitizeInput($_GET[$name] ?? $fallback);
    }

    private function decryptPostedValue($name) {
        $token = $_POST[$name] ?? '';
        $value = $token === '' ? '' : Security::decryptUrlValue($token);
        return $value === null ? '' : Security::sanitizeInput($value);
    }

    private function simplePdf($jobs) {
        $lines = ['Print Usage Report', 'Generated: ' . date('Y-m-d H:i:s'), ''];
        foreach (array_slice($jobs, 0, 40) as $job) {
            $lines[] = ($job['created_at'] ?? '') . ' | ' .
                (($job['user_name'] ?? '') ?: ($job['user_email'] ?? '')) . ' | ' .
                (($job['printer_name'] ?? '') ?: ($job['printer_code'] ?? '')) . ' | ' .
                ($job['document_name'] ?? '') . ' | ' .
                (int) ($job['pages_count'] ?? 0) . ' pages | ' .
                ($job['status'] ?? '');
        }

        $content = "BT /F1 11 Tf 40 790 Td ";
        foreach ($lines as $index => $line) {
            $safe = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], substr($line, 0, 105));
            $content .= ($index === 0 ? '' : '0 -16 Td ') . '(' . $safe . ') Tj ';
        }
        $content .= 'ET';

        $objects = [];
        $objects[] = '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj';
        $objects[] = '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj';
        $objects[] = '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj';
        $objects[] = '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj';
        $objects[] = '5 0 obj << /Length ' . strlen($content) . ' >> stream' . "\n" . $content . "\nendstream endobj";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object . "\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= str_pad((string) $offsets[$i], 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }
        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";

        return $pdf;
    }
}
