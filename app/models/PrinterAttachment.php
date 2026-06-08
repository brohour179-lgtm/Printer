<?php
/**
 * PrinterAttachment Model
 * Handles printer attachments/pictures
 */

class PrinterAttachment {
    private $db;
    private $uploadDir = __DIR__ . '/../../storage/uploads/printers';
    private $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'application/pdf' => 'pdf',
        'image/webp' => 'webp',
    ];
    private $maxFileSize = 5242880; // 5MB

    public function __construct($database = null) {
        if ($database === null) {
            $database = new Database();
            $database->connect();
        }
        $this->db = $database;
        $this->ensureUploadDir();
    }

    /**
     * Get all attachments for a printer
     */
    public function getByPrinterId($printerId) {
        $this->db->query('SELECT * FROM printer_attachments WHERE printer_id = :printer_id ORDER BY upload_order ASC, created_at ASC');
        $this->db->bind(':printer_id', $printerId);
        return $this->db->resultSet() ?: [];
    }

    /**
     * Get primary (cover) image for printer
     */
    public function getPrimaryImage($printerId) {
        $this->db->query('SELECT * FROM printer_attachments WHERE printer_id = :printer_id AND is_primary = 1 LIMIT 1');
        $this->db->bind(':printer_id', $printerId);
        return $this->db->single();
    }

    /**
     * Get attachment by ID
     */
    public function getById($id) {
        $this->db->query('SELECT * FROM printer_attachments WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Upload attachment
     */
    public function upload($printerId, $fileInput, $description = '') {
        $errors = [];

        // Validate file exists
        if (empty($fileInput) || $fileInput['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'No file uploaded or upload error occurred.';
            return ['success' => false, 'errors' => $errors];
        }

        // Validate file size
        if ($fileInput['size'] > $this->maxFileSize) {
            $errors[] = 'File size exceeds 5MB limit.';
            return ['success' => false, 'errors' => $errors];
        }

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $fileInput['tmp_name']);
        finfo_close($finfo);

        if (!isset($this->allowedMimes[$mimeType])) {
            $errors[] = "File type '$mimeType' not allowed. Use: JPEG, PNG, GIF, PDF, WebP";
            return ['success' => false, 'errors' => $errors];
        }

        // Get printer
        $this->db->query('SELECT code FROM printers WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $printerId);
        $printer = $this->db->single();

        if (!$printer) {
            $errors[] = 'Printer not found.';
            return ['success' => false, 'errors' => $errors];
        }

        // Generate unique filename
        $safePrinterCode = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $printer['code']);
        $filename = bin2hex(random_bytes(16)) . '.' . $this->allowedMimes[$mimeType];
        $printerDir = $this->uploadDir . '/' . $safePrinterCode;
        $filePath = $printerDir . '/' . $filename;
        $relativePath = 'uploads/printers/' . $safePrinterCode . '/' . $filename;

        // Create directory
        if (!is_dir($printerDir)) {
            mkdir($printerDir, 0755, true);
        }

        // Move file
        if (!move_uploaded_file($fileInput['tmp_name'], $filePath)) {
            $errors[] = 'Failed to save file.';
            return ['success' => false, 'errors' => $errors];
        }

        // Get next order
        $this->db->query('SELECT MAX(upload_order) as max_order FROM printer_attachments WHERE printer_id = :printer_id');
        $this->db->bind(':printer_id', $printerId);
        $result = $this->db->single();
        $nextOrder = ($result['max_order'] ?? 0) + 1;

        // Check if this should be primary
        $isPrimary = 0;
        $this->db->query('SELECT COUNT(*) as count FROM printer_attachments WHERE printer_id = :printer_id');
        $this->db->bind(':printer_id', $printerId);
        $result = $this->db->single();
        if (($result['count'] ?? 0) === 0) {
            $isPrimary = 1; // First image is primary
        }

        // Insert into database
        $this->db->query('INSERT INTO printer_attachments 
                        (printer_id, attachment_name, file_path, original_filename, file_size, file_type, description, upload_order, is_primary) 
                        VALUES (:printer_id, :attachment_name, :file_path, :original_filename, :file_size, :file_type, :description, :upload_order, :is_primary)');
        $this->db->bind(':printer_id', $printerId);
        $this->db->bind(':attachment_name', substr(pathinfo($fileInput['name'], PATHINFO_FILENAME), 0, 120));
        $this->db->bind(':file_path', $relativePath);
        $this->db->bind(':original_filename', basename($fileInput['name']));
        $this->db->bind(':file_size', $fileInput['size']);
        $this->db->bind(':file_type', $mimeType);
        $this->db->bind(':description', $description);
        $this->db->bind(':upload_order', $nextOrder);
        $this->db->bind(':is_primary', $isPrimary);

        if ($this->db->execute()) {
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        }

        // Clean up file if insert failed
        unlink($filePath);
        $errors[] = 'Failed to save attachment record.';
        return ['success' => false, 'errors' => $errors];
    }

    /**
     * Delete attachment
     */
    public function delete($id) {
        $attachment = $this->getById($id);
        if (!$attachment) {
            return ['success' => false, 'error' => 'Attachment not found'];
        }

        // Delete file
        $storageRoot = realpath(__DIR__ . '/../../storage');
        $fullPath = $storageRoot ? realpath($storageRoot . '/' . $attachment['file_path']) : false;
        if ($storageRoot && $fullPath && strpos($fullPath, $storageRoot) === 0 && file_exists($fullPath)) {
            unlink($fullPath);
        }

        // Delete from database
        $this->db->query('DELETE FROM printer_attachments WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            // If deleted primary, set new primary
            if ($attachment['is_primary']) {
                $this->db->query('SELECT id FROM printer_attachments WHERE printer_id = :printer_id ORDER BY upload_order ASC LIMIT 1');
                $this->db->bind(':printer_id', $attachment['printer_id']);
                $newPrimary = $this->db->single();
                if ($newPrimary) {
                    $this->setPrimary($newPrimary['id']);
                }
            }
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to delete attachment'];
    }

    /**
     * Set attachment as primary
     */
    public function setPrimary($id) {
        $attachment = $this->getById($id);
        if (!$attachment) {
            return ['success' => false, 'error' => 'Attachment not found'];
        }

        // Remove primary from others for this printer
        $this->db->query('UPDATE printer_attachments SET is_primary = 0 WHERE printer_id = :printer_id');
        $this->db->bind(':printer_id', $attachment['printer_id']);
        $this->db->execute();

        // Set this as primary
        $this->db->query('UPDATE printer_attachments SET is_primary = 1 WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to set primary'];
    }

    /**
     * Reorder attachments
     */
    public function reorder($printerId, $attachmentIds) {
        if (empty($attachmentIds) || !is_array($attachmentIds)) {
            return ['success' => false, 'error' => 'Invalid order data'];
        }

        foreach ($attachmentIds as $order => $id) {
            $this->db->query('UPDATE printer_attachments SET upload_order = :order WHERE id = :id AND printer_id = :printer_id');
            $this->db->bind(':order', $order);
            $this->db->bind(':id', $id);
            $this->db->bind(':printer_id', $printerId);
            $this->db->execute();
        }

        return ['success' => true];
    }

    /**
     * Update attachment description
     */
    public function updateDescription($id, $description) {
        $attachment = $this->getById($id);
        if (!$attachment) {
            return ['success' => false, 'error' => 'Attachment not found'];
        }

        $this->db->query('UPDATE printer_attachments SET description = :description WHERE id = :id');
        $this->db->bind(':description', $description);
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update'];
    }

    /**
     * Delete all attachments for printer
     */
    public function deleteByPrinterId($printerId) {
        $attachments = $this->getByPrinterId($printerId);
        foreach ($attachments as $attachment) {
            $this->delete($attachment['id']);
        }
        return ['success' => true];
    }

    /**
     * Ensure upload directory exists
     */
    private function ensureUploadDir() {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Get file icon class
     */
    public static function getFileIcon($mimeType) {
        if (strpos($mimeType, 'image/') === 0) {
            return 'fa-image';
        }
        if ($mimeType === 'application/pdf') {
            return 'fa-file-pdf';
        }
        return 'fa-file';
    }

    /**
     * Get file display name
     */
    public static function getFileSizeDisplay($bytes) {
        $units = ['B', 'KB', 'MB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= 1024 ** $pow;
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
