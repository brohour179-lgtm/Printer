<?php
/**
 * Migration Script: Migrate data from JSON to MySQL
 * Run this script once to set up MySQL tables and import existing data
 * 
 * Usage: php database/migrations/migrate-to-mysql.php
 */

$projectRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/config/config.php';
require_once $projectRoot . '/core/Database.php';

echo "========================================\n";
echo "  MySQL Migration Script\n";
echo "========================================\n\n";

$db = new Database();
$db->connect();

// Step 1: Create branches table
echo "Step 1: Creating branches table...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS branches (
        id INT PRIMARY KEY AUTO_INCREMENT,
        code VARCHAR(50) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        location VARCHAR(255),
        remark TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->query($sql);
    $db->execute();
    echo "✓ Branches table created\n\n";
} catch (Exception $e) {
    echo "✗ Error creating branches table: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Step 2: Create printers table
echo "Step 2: Creating printers table...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS printers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        code VARCHAR(50) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        type ENUM('HO', 'Branch') NOT NULL DEFAULT 'Branch',
        branch_code VARCHAR(50) NOT NULL,
        branch_name VARCHAR(100) NOT NULL,
        location VARCHAR(255) NOT NULL,
        ip VARCHAR(15) NOT NULL,
        status ENUM('Online', 'Offline', 'Maintenance') NOT NULL DEFAULT 'Online',
        is_print_active TINYINT(1) NOT NULL DEFAULT 1,
        print_config JSON NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (branch_code) REFERENCES branches(code) ON DELETE CASCADE,
        INDEX idx_branch_code (branch_code),
        INDEX idx_type (type),
        INDEX idx_print_active (is_print_active),
        INDEX idx_code (code)
    )";
    $db->query($sql);
    $db->execute();
    echo "✓ Printers table created\n\n";
} catch (Exception $e) {
    echo "✗ Error creating printers table: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Step 2b: Create printer attachments and print jobs tables
echo "Step 2b: Creating attachment and print job tables...\n";
try {
    $db->query("SHOW COLUMNS FROM printers LIKE 'is_print_active'");
    if (!$db->single()) {
        $db->query("ALTER TABLE printers
            ADD COLUMN is_print_active TINYINT(1) NOT NULL DEFAULT 1 AFTER status,
            ADD COLUMN print_config JSON NULL AFTER is_print_active,
            ADD INDEX idx_print_active (is_print_active)");
        $db->execute();
    }

    $sql = "CREATE TABLE IF NOT EXISTS printer_attachments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        printer_id INT NOT NULL,
        attachment_name VARCHAR(255) NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        original_filename VARCHAR(255) NOT NULL,
        file_size INT UNSIGNED,
        file_type VARCHAR(100),
        description VARCHAR(500),
        upload_order INT NOT NULL DEFAULT 0,
        is_primary TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_printer_attachments_printer
            FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
        INDEX idx_printer_attachments_printer (printer_id),
        INDEX idx_printer_attachments_primary (printer_id, is_primary),
        INDEX idx_printer_attachments_order (printer_id, upload_order)
    )";
    $db->query($sql);
    $db->execute();

    $sql = "CREATE TABLE IF NOT EXISTS print_jobs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        printer_id INT NOT NULL,
        document_name VARCHAR(255),
        pages_count INT UNSIGNED,
        status ENUM('Pending', 'Processing', 'Completed', 'Failed') NOT NULL DEFAULT 'Pending',
        created_by INT NULL,
        completed_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_print_jobs_printer
            FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
        CONSTRAINT fk_print_jobs_user
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_print_jobs_printer (printer_id),
        INDEX idx_print_jobs_status (status),
        INDEX idx_print_jobs_created_at (created_at)
    )";
    $db->query($sql);
    $db->execute();

    echo "Attachment and print job tables created\n\n";
} catch (Exception $e) {
    echo "Warning creating optional related tables: " . $e->getMessage() . "\n\n";
}

// Step 3: Migrate branches data
echo "Step 3: Migrating branches data from JSON...\n";
$branchesJsonFile = $projectRoot . '/storage/branches.json';
if (file_exists($branchesJsonFile)) {
    $json = file_get_contents($branchesJsonFile);
    $branches = json_decode($json, true);
    
    if (is_array($branches) && count($branches) > 0) {
        $imported = 0;
        $skipped = 0;
        
        foreach ($branches as $branch) {
            $code = trim($branch['code'] ?? '');
            
            // Check if already exists
            $db->query('SELECT id FROM branches WHERE code = :code LIMIT 1');
            $db->bind(':code', $code);
            $existing = $db->single();
            
            if ($existing) {
                $skipped++;
                continue;
            }
            
            $db->query('INSERT INTO branches (code, name, location, remark) VALUES (:code, :name, :location, :remark)');
            $db->bind(':code', $code);
            $db->bind(':name', $branch['name'] ?? '');
            $db->bind(':location', $branch['location'] ?? '');
            $db->bind(':remark', $branch['remark'] ?? '');
            
            if ($db->execute()) {
                $imported++;
            }
        }
        
        echo "✓ Migrated $imported branches\n";
        if ($skipped > 0) {
            echo "  (Skipped $skipped existing branches)\n";
        }
    } else {
        echo "  No branches data found in JSON\n";
    }
} else {
    echo "  Branches JSON file not found\n";
}
echo "\n";

// Step 4: Migrate printers data
echo "Step 4: Migrating printers data from JSON...\n";
$printersJsonFile = $projectRoot . '/storage/printers.json';
if (file_exists($printersJsonFile)) {
    $json = file_get_contents($printersJsonFile);
    $printers = json_decode($json, true);
    
    if (is_array($printers) && count($printers) > 0) {
        $imported = 0;
        $skipped = 0;
        $failed = 0;
        
        foreach ($printers as $printer) {
            $code = trim($printer['code'] ?? '');
            
            // Check if already exists
            $db->query('SELECT id FROM printers WHERE code = :code LIMIT 1');
            $db->bind(':code', $code);
            $existing = $db->single();
            
            if ($existing) {
                $skipped++;
                continue;
            }
            
            // Validate IP
            if (!filter_var($printer['ip'] ?? '', FILTER_VALIDATE_IP)) {
                echo "  ⚠ Skipping printer $code: invalid IP address\n";
                $failed++;
                continue;
            }
            
            $db->query('INSERT INTO printers (code, name, type, branch_code, branch_name, location, ip, status, is_print_active) 
                       VALUES (:code, :name, :type, :branch_code, :branch_name, :location, :ip, :status, :is_print_active)');
            $db->bind(':code', $code);
            $db->bind(':name', $printer['name'] ?? '');
            $db->bind(':type', $printer['type'] ?? 'Branch');
            $db->bind(':branch_code', $printer['branch_code'] ?? '');
            $db->bind(':branch_name', $printer['branch_name'] ?? '');
            $db->bind(':location', $printer['location'] ?? '');
            $db->bind(':ip', $printer['ip'] ?? '');
            $db->bind(':status', $printer['status'] ?? 'Online');
            $db->bind(':is_print_active', isset($printer['is_print_active']) ? (int) (bool) $printer['is_print_active'] : 1);
            
            if ($db->execute()) {
                $imported++;
            } else {
                $failed++;
            }
        }
        
        echo "✓ Migrated $imported printers\n";
        if ($skipped > 0) {
            echo "  (Skipped $skipped existing printers)\n";
        }
        if ($failed > 0) {
            echo "  (Failed to import $failed printers)\n";
        }
    } else {
        echo "  No printers data found in JSON\n";
    }
} else {
    echo "  Printers JSON file not found\n";
}
echo "\n";

// Step 5: Verify migration
echo "Step 5: Verifying migration...\n";
$db->query('SELECT COUNT(*) as count FROM branches');
$result = $db->single();
$branchCount = $result['count'] ?? 0;

$db->query('SELECT COUNT(*) as count FROM printers');
$result = $db->single();
$printerCount = $result['count'] ?? 0;

echo "✓ Total branches in database: $branchCount\n";
echo "✓ Total printers in database: $printerCount\n";
echo "\n";

echo "========================================\n";
echo "  Migration Complete!\n";
echo "========================================\n";
echo "\nYour application is now using MySQL for all data storage.\n";
echo "JSON files are no longer used for branches and printers.\n";
echo "\nYou can backup your JSON files for reference:\n";
echo "  - storage/branches.json\n";
echo "  - storage/printers.json\n";
