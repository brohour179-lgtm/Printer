<?php

class PrintJob {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    public function all($filters = []) {
        $where = [];
        $bindings = [];

        if (!empty($filters['printer_id'])) {
            $where[] = 'j.printer_id = :printer_id';
            $bindings[':printer_id'] = (int) $filters['printer_id'];
        }
        if (!empty($filters['user_id'])) {
            $where[] = 'j.created_by = :user_id';
            $bindings[':user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = 'j.status = :status';
            $bindings[':status'] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(j.created_at) >= :date_from';
            $bindings[':date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(j.created_at) <= :date_to';
            $bindings[':date_to'] = $filters['date_to'];
        }

        $sql = 'SELECT j.*, p.code AS printer_code, p.name AS printer_name, u.name AS user_name, u.email AS user_email
                FROM print_jobs j
                LEFT JOIN printers p ON p.id = j.printer_id
                LEFT JOIN users u ON u.id = j.created_by';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY j.created_at DESC LIMIT 500';

        $this->db->query($sql);
        foreach ($bindings as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet() ?: [];
    }

    public function summary() {
        $this->db->query("SELECT
            COUNT(*) AS total_jobs,
            COALESCE(SUM(pages_count), 0) AS total_pages,
            SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) AS daily_jobs,
            SUM(CASE WHEN YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) THEN 1 ELSE 0 END) AS monthly_jobs
            FROM print_jobs");
        return $this->db->single() ?: [
            'total_jobs' => 0,
            'total_pages' => 0,
            'daily_jobs' => 0,
            'monthly_jobs' => 0,
        ];
    }

    public function updateStatus($id, $status) {
        $allowed = ['Pending', 'Paused', 'Processing', 'Completed', 'Failed', 'Canceled', 'Reprinted'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $this->db->query('UPDATE print_jobs SET status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', (int) $id);
        return $this->db->execute();
    }
}
