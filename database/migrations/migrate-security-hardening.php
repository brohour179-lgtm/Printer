<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../core/Database.php';

$db = new Database();
$db->connect();

function security_column_exists($db, $table, $column) {
    $table = preg_replace('/[^A-Za-z0-9_]/', '', $table);
    $column = str_replace("'", "\\'", $column);
    $db->query("SHOW COLUMNS FROM {$table} LIKE '{$column}'");
    return $db->single() !== false;
}

echo "Migrating security hardening fields...\n";

$db->query("CREATE TABLE IF NOT EXISTS security_alerts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    alert_type VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_security_alerts_type (alert_type),
    INDEX idx_security_alerts_created_at (created_at)
)");
echo $db->execute() ? "security_alerts ready\n" : "Could not create security_alerts: " . $db->getError() . "\n";

echo "Done.\n";
