<?php

class PrinterLog {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    public function create($data) {
        $this->db->query('INSERT INTO printer_logs (printer_id, status, ping_ms, paper_count_recorded, web_portal_status, error_message, created_at)
                          VALUES (:printer_id, :status, :ping_ms, :paper_count_recorded, :web_portal_status, :error_message, NOW())');
        $this->db->bind(':printer_id', (int) $data['printer_id']);
        $this->db->bind(':status', $data['status'] ?? 'Unknown');
        $this->db->bind(':ping_ms', $data['ping_ms'] ?? null);
        $this->db->bind(':paper_count_recorded', $data['paper_count_recorded'] ?? null);
        $this->db->bind(':web_portal_status', $data['web_portal_status'] ?? 'Unknown');
        $this->db->bind(':error_message', $data['error_message'] ?? '');
        return $this->db->execute();
    }

    public function recent($limit = 20) {
        $limit = max(1, min(200, (int) $limit));
        $this->db->query('SELECT l.*, p.code, p.name, p.branch_name
                          FROM printer_logs l
                          LEFT JOIN printers p ON p.id = l.printer_id
                          ORDER BY l.created_at DESC
                          LIMIT ' . $limit);
        return $this->db->resultSet() ?: [];
    }

    public function forPrinter($printerId, $limit = 50) {
        $limit = max(1, min(200, (int) $limit));
        $this->db->query('SELECT * FROM printer_logs WHERE printer_id = :printer_id ORDER BY created_at DESC LIMIT ' . $limit);
        $this->db->bind(':printer_id', (int) $printerId);
        return $this->db->resultSet() ?: [];
    }
}
