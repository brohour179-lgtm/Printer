<?php

class ActivityLog {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    public function record($action, $details = '', $userId = null) {
        $this->db->query('INSERT INTO user_activity_logs (user_id, action, details, ip_address, user_agent, created_at)
                          VALUES (:user_id, :action, :details, :ip_address, :user_agent, NOW())');
        $this->db->bind(':user_id', $userId ?? Security::getUserId());
        $this->db->bind(':action', substr((string) $action, 0, 100));
        $this->db->bind(':details', (string) $details);
        $this->db->bind(':ip_address', $_SERVER['REMOTE_ADDR'] ?? '');
        $this->db->bind(':user_agent', substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255));
        return $this->db->execute();
    }

    public function all($limit = 200) {
        $this->db->query('SELECT l.*, u.name AS user_name, u.email AS user_email, u.role AS user_role
                          FROM user_activity_logs l
                          LEFT JOIN users u ON u.id = l.user_id
                          ORDER BY l.created_at DESC, l.id DESC
                          LIMIT :limit');
        $this->db->bind(':limit', (int) $limit);
        return $this->db->resultSet() ?: [];
    }

    public function paginated($searchTerm = '', $page = 1, $perPage = 10) {
        $searchTerm = trim((string) $searchTerm);
        $perPage = max(1, min((int) $perPage, 100));
        $where = $this->searchWhere($searchTerm);

        $this->db->query('SELECT COUNT(*) AS total
                          FROM user_activity_logs l
                          LEFT JOIN users u ON u.id = l.user_id
                          ' . $where['sql']);
        foreach ($where['bindings'] as $param => $value) {
            $this->db->bind($param, $value);
        }
        $countRow = $this->db->single() ?: ['total' => 0];
        $total = (int) ($countRow['total'] ?? 0);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $page, $pages));
        $offset = ($page - 1) * $perPage;

        $this->db->query('SELECT l.*, u.name AS user_name, u.email AS user_email, u.role AS user_role
                          FROM user_activity_logs l
                          LEFT JOIN users u ON u.id = l.user_id
                          ' . $where['sql'] . '
                          ORDER BY l.created_at DESC, l.id DESC
                          LIMIT :limit OFFSET :offset');
        foreach ($where['bindings'] as $param => $value) {
            $this->db->bind($param, $value);
        }
        $this->db->bind(':limit', $perPage);
        $this->db->bind(':offset', $offset);

        return [
            'items' => $this->db->resultSet() ?: [],
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
        ];
    }

    private function searchWhere($searchTerm) {
        if ($searchTerm === '') {
            return ['sql' => '', 'bindings' => []];
        }

        $like = '%' . $searchTerm . '%';

        return [
            'sql' => 'WHERE (
                CAST(l.created_at AS CHAR) LIKE :search_created_at
                OR COALESCE(u.name, \'\') LIKE :search_name
                OR COALESCE(u.email, \'\') LIKE :search_email
                OR COALESCE(u.role, \'\') LIKE :search_role
                OR COALESCE(l.action, \'\') LIKE :search_action
                OR COALESCE(l.details, \'\') LIKE :search_details
                OR COALESCE(l.ip_address, \'\') LIKE :search_ip
                OR COALESCE(l.user_agent, \'\') LIKE :search_agent
            )',
            'bindings' => [
                ':search_created_at' => $like,
                ':search_name' => $like,
                ':search_email' => $like,
                ':search_role' => $like,
                ':search_action' => $like,
                ':search_details' => $like,
                ':search_ip' => $like,
                ':search_agent' => $like,
            ],
        ];
    }
}
