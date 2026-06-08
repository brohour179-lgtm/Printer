<?php
/**
 * Branch Model - MySQL backed
 * Handles branch database operations
 */

class Branch {
    private $db;

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
    }

    /**
     * Get all branches
     */
    public function all() {
        $this->db->query('SELECT id, code, name, location, remark, created_at, updated_at FROM branches ORDER BY name ASC');
        return $this->db->resultSet() ?: [];
    }

    /**
     * Find branch by code
     */
    public function find($code) {
        $this->db->query('SELECT * FROM branches WHERE code = :code LIMIT 1');
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    /**
     * Find branch by ID
     */
    public function findById($id) {
        $this->db->query('SELECT * FROM branches WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Create new branch
     */
    public function create($data) {
        if ($this->find($data['code'])) {
            return ['success' => false, 'error' => 'Branch code already exists'];
        }

        $this->db->query('INSERT INTO branches (code, name, location, remark) VALUES (:code, :name, :location, :remark)');
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':location', $data['location'] ?? '');
        $this->db->bind(':remark', $data['remark'] ?? '');

        if ($this->db->execute()) {
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        }

        return ['success' => false, 'error' => 'Failed to create branch'];
    }

    /**
     * Update branch
     */
    public function update($code, $data) {
        $branch = $this->find($code);
        if (!$branch) {
            return ['success' => false, 'error' => 'Branch not found'];
        }

        // If code is being changed, check for duplicates
        if ($data['code'] !== $code && $this->find($data['code'])) {
            return ['success' => false, 'error' => 'New branch code already exists'];
        }

        if ($data['code'] !== $code && $this->countPrinters($code) > 0) {
            return ['success' => false, 'error' => 'Move printers before changing this branch code'];
        }

        $this->db->query('UPDATE branches SET code = :code, name = :name, location = :location, remark = :remark WHERE code = :oldCode');
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':location', $data['location'] ?? '');
        $this->db->bind(':remark', $data['remark'] ?? '');
        $this->db->bind(':oldCode', $code);

        if ($this->db->execute()) {
            // Update printers that reference this branch
            $this->updatePrinterBranchReferences($code, $data['code'], $data['name']);
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update branch'];
    }

    /**
     * Delete branch
     */
    public function delete($code) {
        $branch = $this->find($code);
        if (!$branch) {
            return ['success' => false, 'error' => 'Branch not found'];
        }

        $this->db->query('DELETE FROM branches WHERE code = :code');
        $this->db->bind(':code', $code);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to delete branch'];
    }

    /**
     * Count printers for a branch
     */
    public function countPrinters($branchCode) {
        $this->db->query('SELECT COUNT(*) as count FROM printers WHERE branch_code = :code');
        $this->db->bind(':code', $branchCode);
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }

    /**
     * Update printer branch references when branch code changes
     */
    private function updatePrinterBranchReferences($oldCode, $newCode, $newName) {
        $this->db->query('UPDATE printers SET branch_code = :newCode, branch_name = :newName WHERE branch_code = :oldCode');
        $this->db->bind(':newCode', $newCode);
        $this->db->bind(':newName', $newName);
        $this->db->bind(':oldCode', $oldCode);
        $this->db->execute();
    }

    /**
     * Validate branch data
     */
    public function validate($data, $originalCode = null) {
        $errors = [];

        if (empty($data['code'])) {
            $errors[] = 'Branch code is required';
        } elseif (strlen($data['code']) > 50) {
            $errors[] = 'Branch code must be 50 characters or less';
        }

        if (empty($data['name'])) {
            $errors[] = 'Branch name is required';
        } elseif (strlen($data['name']) > 100) {
            $errors[] = 'Branch name must be 100 characters or less';
        }

        if (isset($data['location']) && strlen($data['location']) > 255) {
            $errors[] = 'Location must be 255 characters or less';
        }

        // Check for duplicate code
        $existing = $this->find($data['code']);
        if ($existing && $data['code'] !== $originalCode) {
            $errors[] = 'Branch code already exists';
        }

        return $errors;
    }

    /**
     * Normalize branch data from forms/imports.
     */
    public function normalizeBranch($data) {
        return [
            'code' => strtoupper(trim($data['code'] ?? '')),
            'name' => trim($data['name'] ?? ''),
            'location' => trim($data['location'] ?? ''),
            'remark' => trim($data['remark'] ?? ''),
        ];
    }

    /**
     * Backward-compatible validator name used by BranchController.
     */
    public function validateBranch($data, $originalCode = null) {
        return $this->validate($data, $originalCode);
    }
}
