<?php
/**
 * Migration Script: Add Print Activation & Attachments
 * Adds is_print_active field and printer_attachments table
 * 
 * Usage: php database/migrations/migrate-add-print-activation.php
 */

$projectRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/config/config.php';
require_once $projectRoot . '/core/Database.php';

echo "========================================\n";
echo "  Print Activation & Attachments Migration\n";
echo "========================================\n\n";

$db = new Database();
$db->connect();

// Step 1: Add print activation columns to printers
echo "Step 1: Adding print activation fields to printers table...\n";
try {
    // Check if column already exists
    $db->query("SHOW COLUMNS FROM printers LIKE 'is_print_active'");
    $result = $db->single();
    
    if (!$result) {
        $sql = "ALTER TABLE printers 
                ADD COLUMN is_print_active TINYINT(1) DEFAULT 1 AFTER status,
                ADD COLUMN print_config JSON AFTER is_print_active,
                ADD INDEX idx_print_active (is_print_active)";
        $db->query($sql);
        $db->execute();
        echo "✓ Added is_print_active and print_config columns\n";
    } else {
        echo "✓ Print activation columns already exist\n";
    }
    echo "\n";
} catch (Exception $e) {
    echo "⚠ Warning: " . $e->getMessage() . "\n\n";
}

// Step 2: Create printer_attachments table
echo "Step 2: Creating printer_attachments table...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS printer_attachments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        printer_id INT NOT NULL,
        attachment_name VARCHAR(255) NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        original_filename VARCHAR(255) NOT NULL,
        file_size INT,
        file_type VARCHAR(50),
        description VARCHAR(500),
        upload_order INT DEFAULT 0,
        is_primary TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
        INDEX idx_printer_id (printer_id),
        INDEX idx_is_primary (is_primary),
        INDEX idx_printer_primary (printer_id, is_primary)
    )";
    $db->query($sql);
    $db->execute();
    echo "✓ printer_attachments table created\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Step 3: Create print_jobs table (optional, for tracking)
echo "Step 3: Creating print_jobs table...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS print_jobs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        printer_id INT NOT NULL,
        document_name VARCHAR(255),
        pages_count INT,
        status ENUM('Pending', 'Processing', 'Completed', 'Failed') DEFAULT 'Pending',
        created_by INT,
        completed_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_printer_id (printer_id),
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    )";
    $db->query($sql);
    $db->execute();
    echo "✓ print_jobs table created\n\n";
} catch (Exception $e) {
    echo "⚠ Warning: " . $e->getMessage() . "\n\n";
}

// Step 4: Verify changes
echo "Step 4: Verifying schema...\n";
$db->query('DESCRIBE printers');
$printerColumns = $db->resultSet();
$hasPrintActive = false;

foreach ($printerColumns as $col) {
    if ($col['Field'] === 'is_print_active') {
        $hasPrintActive = true;
        break;
    }
}

if ($hasPrintActive) {
    echo "✓ Printers table schema verified\n";
} else {
    echo "✗ Print active column not found\n";
}

try {
    $db->query('SHOW TABLES LIKE "printer_attachments"');
    $result = $db->single();
    if ($result) {
        echo "✓ printer_attachments table verified\n";
    } else {
        echo "✗ printer_attachments table not found\n";
    }
} catch (Exception $e) {
    echo "⚠ Could not verify attachments table\n";
}

echo "\n";

// Step 5: Check for existing data
try {
    $db->query('SELECT COUNT(*) as count FROM printers');
    $result = $db->single();
    $printerCount = $result['count'] ?? 0;
    
    $db->query('SELECT COUNT(*) as count FROM printer_attachments');
    $result = $db->single();
    $attachmentCount = $result['count'] ?? 0;
    
    echo "Step 5: Current Data\n";
    echo "✓ Total printers: $printerCount\n";
    echo "✓ Total attachments: $attachmentCount\n";
} catch (Exception $e) {
    echo "Could not retrieve data counts\n";
}

echo "\n";
echo "========================================\n";
echo "  Migration Complete!\n";
echo "========================================\n";
echo "\nYour database now supports:\n";
echo "  ✓ Print activation status per printer\n";
echo "  ✓ Printer attachments (pictures/documents)\n";
echo "  ✓ Print job tracking (optional)\n";
echo "\nNext: Create upload directory\n";
echo "  mkdir -p storage/uploads/printers\n";
echo "  chmod 755 storage/uploads/printers\n";
