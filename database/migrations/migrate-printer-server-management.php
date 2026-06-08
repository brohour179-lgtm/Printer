<?php
/**
 * Adds printer server management fields: roles, monitoring telemetry,
 * printer logs, and queue/reporting fields.
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../core/Database.php';

$db = new Database();
$db->connect();

function column_exists($db, $table, $column) {
    $column = str_replace("'", "''", $column);
    $db->query("SHOW COLUMNS FROM {$table} LIKE '{$column}'");
    return $db->single() !== false;
}

function add_column($db, $table, $column, $ddl) {
    if (!column_exists($db, $table, $column)) {
        $db->query("ALTER TABLE {$table} ADD COLUMN {$ddl}");
        if ($db->execute()) {
            echo "Added {$table}.{$column}\n";
        } else {
            echo "Could not add {$table}.{$column}: " . $db->getError() . "\n";
        }
    }
}

echo "Migrating printer server management features...\n\n";

add_column($db, 'users', 'role', "role ENUM('Administrator','Operator','User') NOT NULL DEFAULT 'User' AFTER password");
add_column($db, 'users', 'department', "department VARCHAR(100) NULL AFTER role");

add_column($db, 'printers', 'model', "model VARCHAR(150) NULL AFTER name");
add_column($db, 'printers', 'driver_info', "driver_info VARCHAR(255) NULL AFTER model");
add_column($db, 'printers', 'monitor_url', "monitor_url VARCHAR(500) NULL AFTER driver_info");
add_column($db, 'printers', 'snmp_community', "snmp_community VARCHAR(100) NOT NULL DEFAULT 'public' AFTER monitor_url");
add_column($db, 'printers', 'toner_level', "toner_level TINYINT UNSIGNED NULL AFTER is_print_active");
add_column($db, 'printers', 'current_paper_count', "current_paper_count INT UNSIGNED NULL AFTER toner_level");
add_column($db, 'printers', 'is_web_portal_ok', "is_web_portal_ok TINYINT(1) NOT NULL DEFAULT 0 AFTER current_paper_count");
add_column($db, 'printers', 'last_ping_at', "last_ping_at TIMESTAMP NULL AFTER is_web_portal_ok");

$db->query("ALTER TABLE printers MODIFY status ENUM('Online','Offline','Printing','Idle','Error','Out of paper','Low toner','Paper jam','Maintenance') NOT NULL DEFAULT 'Idle'");
if ($db->execute()) {
    echo "Updated printers.status values\n";
} else {
    echo "Could not update printers.status enum: " . $db->getError() . "\n";
}

$db->query("CREATE TABLE IF NOT EXISTS printer_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    printer_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    ping_ms INT UNSIGNED NULL,
    paper_count_recorded INT UNSIGNED NULL,
    web_portal_status VARCHAR(50) NULL,
    error_message VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_printer_logs_printer
        FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
    INDEX idx_printer_logs_printer (printer_id),
    INDEX idx_printer_logs_status (status),
    INDEX idx_printer_logs_created_at (created_at)
)");
echo $db->execute() ? "printer_logs ready\n" : "Could not create printer_logs: " . $db->getError() . "\n";

$db->query("CREATE TABLE IF NOT EXISTS user_activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_activity_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_activity_logs_user (user_id),
    INDEX idx_user_activity_logs_created_at (created_at)
)");
echo $db->execute() ? "user_activity_logs ready\n" : "Could not create user_activity_logs: " . $db->getError() . "\n";

$db->query("CREATE TABLE IF NOT EXISTS print_jobs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    printer_id INT NOT NULL,
    document_name VARCHAR(255) NULL,
    pages_count INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('Pending','Paused','Processing','Completed','Failed','Canceled','Reprinted') NOT NULL DEFAULT 'Pending',
    created_by INT NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_print_jobs_printer
        FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
    CONSTRAINT fk_print_jobs_user
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_print_jobs_printer (printer_id),
    INDEX idx_print_jobs_user (created_by),
    INDEX idx_print_jobs_status (status),
    INDEX idx_print_jobs_created_at (created_at)
)");
echo $db->execute() ? "print_jobs ready\n" : "Could not create print_jobs: " . $db->getError() . "\n";

echo "\nDone.\n";
