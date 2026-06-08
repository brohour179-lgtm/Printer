<?php
/**
 * Printer Model - MySQL backed
 * Handles printer database operations
 */

class Printer {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    /**
     * Get all printers
     */
    public function all() {
        $this->db->query('SELECT * FROM printers ORDER BY code ASC');
        return $this->db->resultSet() ?: [];
    }

    /**
     * Find printer by code
     */
    public function find($code) {
        $this->db->query('SELECT * FROM printers WHERE code = :code LIMIT 1');
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    /**
     * Find printer by ID
     */
    public function findById($id) {
        $this->db->query('SELECT * FROM printers WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Create new printer
     */
    public function create($data) {
        $errors = $this->validatePrinter($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Determine print active status
        $isPrintActive = isset($data['is_print_active']) ? (int)(bool)$data['is_print_active'] : 1;

        $this->db->query('INSERT INTO printers (code, name, type, branch_code, branch_name, location, ip, status, is_print_active, model, driver_info, monitor_url, snmp_community, toner_level, current_paper_count, is_web_portal_ok) 
                         VALUES (:code, :name, :type, :branch_code, :branch_name, :location, :ip, :status, :is_print_active, :model, :driver_info, :monitor_url, :snmp_community, :toner_level, :current_paper_count, :is_web_portal_ok)');
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':branch_code', $data['branch_code']);
        $this->db->bind(':branch_name', $data['branch_name']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':ip', $data['ip']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':is_print_active', $isPrintActive);
        $this->db->bind(':model', $data['model'] ?? '');
        $this->db->bind(':driver_info', $data['driver_info'] ?? '');
        $this->db->bind(':monitor_url', $data['monitor_url'] ?? '');
        $this->db->bind(':snmp_community', ($data['snmp_community'] ?? '') !== '' ? $data['snmp_community'] : 'public');
        $this->db->bind(':toner_level', $this->nullableInt($data['toner_level'] ?? null));
        $this->db->bind(':current_paper_count', $this->nullableInt($data['current_paper_count'] ?? null));
        $this->db->bind(':is_web_portal_ok', (int) !empty($data['is_web_portal_ok']));

        if ($this->db->execute()) {
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        }

        return ['success' => false, 'errors' => ['Failed to create printer']];
    }

    /**
     * Update printer - RETAINS Print Active Status if not explicitly changed
     * 
     * This method preserves the is_print_active state during updates.
     * If is_print_active is NOT in the submitted data AND the printer was previously active,
     * it will remain active after the update.
     */
    public function update($code, $data) {
        $printer = $this->find($code);
        if (!$printer) {
            return ['success' => false, 'error' => 'Printer not found'];
        }

        $errors = $this->validatePrinter($data, $code);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // ✨ KEY LOGIC: RETAIN PRINT ACTIVE STATE ✨
        // If is_print_active is not explicitly provided in the update, keep the current value
        if (!isset($data['is_print_active'])) {
            // Preserve existing state
            $isPrintActive = $printer['is_print_active'];
        } else {
            // Explicitly set if provided
            $isPrintActive = (int)(bool)$data['is_print_active'];
        }

        $this->db->query('UPDATE printers SET code = :code, name = :name, type = :type, branch_code = :branch_code, 
                         branch_name = :branch_name, location = :location, ip = :ip, status = :status, is_print_active = :is_print_active,
                         model = :model, driver_info = :driver_info, monitor_url = :monitor_url, snmp_community = :snmp_community, toner_level = :toner_level, current_paper_count = :current_paper_count
                         WHERE code = :oldCode');
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':branch_code', $data['branch_code']);
        $this->db->bind(':branch_name', $data['branch_name']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':ip', $data['ip']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':is_print_active', $isPrintActive);
        $this->db->bind(':model', $data['model'] ?? '');
        $this->db->bind(':driver_info', $data['driver_info'] ?? '');
        $this->db->bind(':monitor_url', $data['monitor_url'] ?? '');
        $this->db->bind(':snmp_community', $data['snmp_community'] ?? 'public');
        $this->db->bind(':toner_level', $this->nullableInt($data['toner_level'] ?? null));
        $this->db->bind(':current_paper_count', $this->nullableInt($data['current_paper_count'] ?? null));
        $this->db->bind(':oldCode', $code);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update printer'];
    }

    /**
     * Delete printer
     */
    public function delete($code) {
        $printer = $this->find($code);
        if (!$printer) {
            return ['success' => false, 'error' => 'Printer not found'];
        }

        $this->db->query('DELETE FROM printers WHERE code = :code');
        $this->db->bind(':code', $code);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to delete printer'];
    }

    /**
     * Count printers by branch
     */
    public function countByBranch($branchCode) {
        $this->db->query('SELECT COUNT(*) as count FROM printers WHERE type = :type AND branch_code = :code');
        $this->db->bind(':type', 'Branch');
        $this->db->bind(':code', $branchCode);
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }

    /**
     * Import printers from CSV
     */
    public function importCsv($filePath) {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ['imported' => 0, 'errors' => ['Could not open import file.']];
        }

        $headers = null;
        $imported = 0;
        $errors = [];
        $rowNumber = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if ($rowNumber === 1 && $this->looksLikeHeader($row)) {
                $headers = array_map('trim', $row);
                continue;
            }

            $printer = $headers ? $this->printerFromHeaderRow($headers, $row) : $this->printerFromRow($row);
            $printer = $this->normalizePrinter($printer);
            $rowErrors = $this->validatePrinter($printer);

            if (!empty($rowErrors)) {
                $errors[] = 'Row ' . $rowNumber . ': ' . implode(' ', $rowErrors);
                continue;
            }

            $existing = $this->find($printer['code']);
            if ($existing) {
                $result = $this->update($printer['code'], $printer);
            } else {
                $result = $this->create($printer);
            }

            if ($result['success'] ?? false) {
                $imported++;
            } else {
                $errors[] = 'Row ' . $rowNumber . ': ' . ($result['error'] ?? 'Unknown error');
            }
        }

        fclose($handle);
        return ['imported' => $imported, 'errors' => $errors];
    }

    /**
     * Normalize printer data
     */
    public function normalizePrinter($printer) {
        $printer = array_merge([
            'code' => '',
            'name' => '',
            'type' => 'Branch',
            'branch_code' => '',
            'branch_name' => '',
            'location' => '',
            'ip' => '',
            'status' => 'Online',
            'model' => '',
            'driver_info' => '',
            'monitor_url' => '',
            'snmp_community' => '',
            'toner_level' => null,
            'current_paper_count' => null,
        ], $printer);

        $type = strtolower($printer['type']);
        $status = strtolower($printer['status']);

        $printer['type'] = $type === 'ho' ? 'HO' : 'Branch';
        $printer['status'] = [
            'online' => 'Online',
            'offline' => 'Offline',
            'printing' => 'Printing',
            'idle' => 'Idle',
            'error' => 'Error',
            'out of paper' => 'Out of paper',
            'out_of_paper' => 'Out of paper',
            'low toner' => 'Low toner',
            'low_toner' => 'Low toner',
            'paper jam' => 'Paper jam',
            'paper_jam' => 'Paper jam',
            'maintenance' => 'Maintenance',
        ][$status] ?? 'Online';

        if ($printer['type'] === 'HO') {
            $printer['branch_code'] = 'HO';
            $printer['branch_name'] = 'Head Office';
        } else {
            $printer['branch_name'] = $this->branchNameForCode($printer['branch_code']);
        }

        return $printer;
    }

    /**
     * Validate printer data
     */
    public function validatePrinter($printer, $originalCode = null) {
        $errors = [];

        if (empty($printer['code'])) {
            $errors[] = 'Printer code is required.';
        }

        if (empty($printer['name'])) {
            $errors[] = 'Printer name is required.';
        }

        if (empty($printer['location'])) {
            $errors[] = 'Location is required.';
        }

        if (!filter_var($printer['ip'], FILTER_VALIDATE_IP)) {
            $errors[] = 'IP address is invalid.';
        }

        if (!empty($printer['monitor_url']) && !Security::validateHttpUrl($printer['monitor_url'])) {
            $errors[] = 'Monitor URL must be a valid http/https URL and cannot point to localhost or link-local addresses.';
        }

        if ($printer['toner_level'] !== null && $printer['toner_level'] !== '' && ((int) $printer['toner_level'] < 0 || (int) $printer['toner_level'] > 100)) {
            $errors[] = 'Toner level must be between 0 and 100.';
        }

        if ($printer['current_paper_count'] !== null && $printer['current_paper_count'] !== '' && (int) $printer['current_paper_count'] < 0) {
            $errors[] = 'Current paper count cannot be negative.';
        }

        if ($printer['type'] === 'Branch') {
            if (empty($printer['branch_code'])) {
                $errors[] = 'Branch is required.';
            } elseif (empty($printer['branch_name'])) {
                $errors[] = 'Branch code does not exist.';
            }
        }

        $existing = $this->find($printer['code']);
        if ($existing && $printer['code'] !== $originalCode) {
            $errors[] = 'Cannot save printer: code "' . $printer['code'] . '" already exists.';
        }

        return $errors;
    }

    /**
     * Set printer print active status
     */
    public function setPrintActive($code, $active) {
        $printer = $this->find($code);
        if (!$printer) {
            return ['success' => false, 'error' => 'Printer not found'];
        }

        $this->db->query('UPDATE printers SET is_print_active = :active WHERE code = :code');
        $this->db->bind(':active', (int)(bool)$active);
        $this->db->bind(':code', $code);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update print status'];
    }

    /**
     * Get printer print active status
     */
    public function isPrintActive($code) {
        $printer = $this->find($code);
        return $printer ? (bool)$printer['is_print_active'] : false;
    }

    /**
     * Get all active printers
     */
    public function getActivePrinters() {
        $this->db->query('SELECT * FROM printers WHERE is_print_active = 1 ORDER BY code ASC');
        return $this->db->resultSet() ?: [];
    }

    public function updateTelemetry($id, $telemetry) {
        $sets = ['status = :status', 'is_web_portal_ok = :is_web_portal_ok', 'last_ping_at = NOW()'];
        if (array_key_exists('current_paper_count', $telemetry) && $telemetry['current_paper_count'] !== null) {
            $sets[] = 'current_paper_count = :current_paper_count';
        }
        if (array_key_exists('toner_level', $telemetry) && $telemetry['toner_level'] !== null) {
            $sets[] = 'toner_level = :toner_level';
        }

        $this->db->query('UPDATE printers SET ' . implode(', ', $sets) . ' WHERE id = :id');
        $this->db->bind(':status', $telemetry['status']);
        $this->db->bind(':is_web_portal_ok', (int) !empty($telemetry['is_web_portal_ok']));
        if (array_key_exists('current_paper_count', $telemetry) && $telemetry['current_paper_count'] !== null) {
            $this->db->bind(':current_paper_count', (int) $telemetry['current_paper_count']);
        }
        if (array_key_exists('toner_level', $telemetry) && $telemetry['toner_level'] !== null) {
            $this->db->bind(':toner_level', (int) $telemetry['toner_level']);
        }
        $this->db->bind(':id', (int) $id);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update printer telemetry'];
    }

    public function statusCounts() {
        $counts = [
            'total' => 0,
            'online' => 0,
            'offline' => 0,
            'printing' => 0,
            'idle' => 0,
            'error' => 0,
            'paperIssues' => 0,
            'lowToner' => 0,
            'webDown' => 0,
            'lowPaper' => 0,
        ];

        foreach ($this->all() as $printer) {
            $counts['total']++;
            $status = strtolower($printer['status'] ?? '');
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
            if (in_array($printer['status'] ?? '', ['Out of paper', 'Paper jam'], true)) {
                $counts['paperIssues']++;
            }
            if (($printer['status'] ?? '') === 'Low toner' || (isset($printer['toner_level']) && $printer['toner_level'] !== null && (int) $printer['toner_level'] <= 15)) {
                $counts['lowToner']++;
            }
            if (isset($printer['current_paper_count']) && $printer['current_paper_count'] !== null && (int) $printer['current_paper_count'] <= 50) {
                $counts['lowPaper']++;
            }
            if (array_key_exists('is_web_portal_ok', $printer) && empty($printer['is_web_portal_ok'])) {
                $counts['webDown']++;
            }
        }

        return $counts;
    }

    /**
     * Get printer print config
     */
    public function getPrintConfig($code) {
        $printer = $this->find($code);
        if (!$printer || empty($printer['print_config'])) {
            return [];
        }
        return json_decode($printer['print_config'], true) ?: [];
    }

    /**
     * Set printer print config
     */
    public function setPrintConfig($code, $config) {
        $printer = $this->find($code);
        if (!$printer) {
            return ['success' => false, 'error' => 'Printer not found'];
        }

        $this->db->query('UPDATE printers SET print_config = :config WHERE code = :code');
        $this->db->bind(':config', json_encode($config));
        $this->db->bind(':code', $code);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update print config'];
    }

    /**
     * Get branch name for branch code
     */
    private function branchNameForCode($branchCode) {
        if ($branchCode === 'HO') {
            return 'Head Office';
        }

        require_once __DIR__ . '/Branch.php';
        $branchModel = new Branch($this->db);
        $branch = $branchModel->find($branchCode);
        return $branch ? $branch['name'] : '';
    }

    /**
     * Check if row looks like header
     */
    private function looksLikeHeader($row) {
        $first = strtolower(trim($row[0] ?? ''));
        return in_array($first, ['code', 'printer_code'], true);
    }

    /**
     * Parse printer from header row
     */
    private function printerFromHeaderRow($headers, $row) {
        $printer = [];
        foreach ($headers as $index => $header) {
            $key = strtolower(trim($header));
            if ($key === 'printer_code') {
                $key = 'code';
            } elseif ($key === 'printer_name') {
                $key = 'name';
            } elseif ($key === 'ip_address') {
                $key = 'ip';
            } elseif ($key === 'printer_model') {
                $key = 'model';
            } elseif ($key === 'driver') {
                $key = 'driver_info';
            } elseif (in_array($key, ['url', 'test_url', 'web_url', 'monitor_link'], true)) {
                $key = 'monitor_url';
            } elseif (in_array($key, ['community', 'snmp'], true)) {
                $key = 'snmp_community';
            } elseif ($key === 'paper_count') {
                $key = 'current_paper_count';
            }
            $printer[$key] = trim($row[$index] ?? '');
        }

        return $printer;
    }

    /**
     * Parse printer from row
     */
    private function printerFromRow($row) {
        return [
            'code' => trim($row[0] ?? ''),
            'name' => trim($row[1] ?? ''),
            'type' => trim($row[2] ?? ''),
            'branch_code' => trim($row[3] ?? ''),
            'branch_name' => trim($row[4] ?? ''),
            'location' => trim($row[5] ?? ''),
            'ip' => trim($row[6] ?? ''),
            'status' => trim($row[7] ?? ''),
            'model' => trim($row[8] ?? ''),
            'driver_info' => trim($row[9] ?? ''),
            'monitor_url' => trim($row[10] ?? ''),
            'snmp_community' => trim($row[11] ?? 'public'),
            'current_paper_count' => trim($row[12] ?? ''),
            'toner_level' => trim($row[13] ?? ''),
        ];
    }

    private function nullableInt($value) {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }
}
