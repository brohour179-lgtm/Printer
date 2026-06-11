<?php

class AllowedIp {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }

        $this->db = $database;
    }

    public function all() {
        $this->db->query('
            SELECT id, ip_address, description, is_active, created_at
            FROM allowed_ips
            ORDER BY created_at DESC
        ');

        return $this->db->resultSet() ?: [];
    }

    public function findByIp($ip) {
        $this->db->query('
            SELECT *
            FROM allowed_ips
            WHERE ip_address = :ip_address
            LIMIT 1
        ');

        $this->db->bind(':ip_address', trim($ip));

        return $this->db->single();
    }

    public function getActiveIp($ip) {
        $this->db->query('
            SELECT *
            FROM allowed_ips
            WHERE ip_address = :ip_address
            AND is_active = 1
            LIMIT 1
        ');

        $this->db->bind(':ip_address', trim($ip));

        return $this->db->single();
    }

    public function isAllowed($ip) {
        return $this->getActiveIp($ip) ? true : false;
    }

    public function create($ip, $description = '') {
        $ip = trim($ip);
        $description = trim($description);

        if ($this->findByIp($ip)) {
            return false;
        }

        $this->db->query('
            INSERT INTO allowed_ips (ip_address, description, is_active)
            VALUES (:ip_address, :description, 1)
        ');

        $this->db->bind(':ip_address', $ip);
        $this->db->bind(':description', $description);

        return $this->db->execute();
    }

    public function toggle($id) {
        $this->db->query('
            UPDATE allowed_ips
            SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END
            WHERE id = :id
        ');

        $this->db->bind(':id', (int) $id);

        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query('
            DELETE FROM allowed_ips
            WHERE id = :id
        ');

        $this->db->bind(':id', (int) $id);

        return $this->db->execute();
    }
}