<?php
/**
 * User Model
 * Handles user database operations
 */

class User {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    /**
     * Create new user
     */
    public function create($email, $password, $name, $role = 'User') {
        $hashedPassword = Security::hashPassword($password);
        $role = $this->normalizeRole($role);
        
        $this->db->query('INSERT INTO users (email, password, name, role, created_at) VALUES (:email, :password, :name, :role, NOW())');
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $hashedPassword);
        $this->db->bind(':name', $name);
        $this->db->bind(':role', $role);
        
        return $this->db->execute();
    }

    /**
     * Get user by email
     */
    public function getByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email LIMIT 1');
        $this->db->bind(':email', $email);
        
        return $this->db->single();
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }

    public function all() {
        $this->db->query('SELECT id, name, email, role, created_at, updated_at FROM users ORDER BY created_at DESC, id DESC');
        return $this->db->resultSet() ?: [];
    }

    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $this->db->query('SELECT id FROM users WHERE email = :email LIMIT 1');
        $this->db->bind(':email', $email);
        
        return $this->db->single() !== false;
    }

    /**
     * Update user
     */
    public function update($id, $data) {
        if (empty($data)) {
            return false;
        }

        $allowed = ['name', 'email', 'role', 'department'];
        $updates = [];
        $bindings = [':id' => $id];
        
        foreach ($data as $key => $value) {
            if (!in_array($key, $allowed, true)) {
                continue;
            }
            if ($key === 'role') {
                $value = $this->normalizeRole($value);
            }
            $updates[] = "$key = :$key";
            $bindings[":$key"] = $value;
        }

        if (empty($updates)) {
            return false;
        }
        
        $sql = 'UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = :id';
        $this->db->query($sql);
        
        foreach ($bindings as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->execute();
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

    public function roles() {
        return ['Super Admin', 'Administrator', 'Operator', 'User'];
    }

    public function normalizeRole($role) {
        $role = trim((string) $role);
        return in_array($role, $this->roles(), true) ? $role : 'User';
    }

    public function validateAdminCreate($data) {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'Name is required.';
        }

        if (empty($data['email']) || !Security::validateEmail($data['email'])) {
            $errors[] = 'Valid email is required.';
        } elseif ($this->emailExists($data['email'])) {
            $errors[] = 'Email already exists.';
        }

        if (empty($data['password']) || strlen($data['password']) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if (($data['password'] ?? '') !== ($data['password_confirm'] ?? '')) {
            $errors[] = 'Passwords do not match.';
        }

        if (!in_array($data['role'] ?? '', $this->roles(), true)) {
            $errors[] = 'Please choose a valid role.';
        }

        return $errors;
    }
}
