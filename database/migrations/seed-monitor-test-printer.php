<?php
/**
 * Adds a demo monitor target for testing without a real printer.
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../core/Database.php';

$db = new Database();
$db->connect();

$db->query("SHOW COLUMNS FROM printers LIKE 'monitor_url'");
if (!$db->single()) {
    $db->query("ALTER TABLE printers ADD COLUMN monitor_url VARCHAR(500) NULL AFTER driver_info");
    $db->execute();
}

$db->query("SHOW COLUMNS FROM printers LIKE 'snmp_community'");
if (!$db->single()) {
    $db->query("ALTER TABLE printers ADD COLUMN snmp_community VARCHAR(100) NOT NULL DEFAULT 'public' AFTER monitor_url");
    $db->execute();
}

$db->query("SELECT id FROM printers WHERE code = 'TEST-WEB-01' LIMIT 1");
$existing = $db->single();

if ($existing) {
    $db->query("UPDATE printers
                SET name = :name, ip = :ip, monitor_url = :monitor_url, model = :model, driver_info = :driver_info,
                    status = :status, current_paper_count = :paper, toner_level = :toner, snmp_community = :snmp_community
                WHERE code = :code");
} else {
    $db->query("INSERT INTO printers
                (code, name, type, branch_code, branch_name, location, ip, status, is_print_active, model, driver_info, monitor_url, snmp_community, current_paper_count, toner_level)
                VALUES
                (:code, :name, :type, :branch_code, :branch_name, :location, :ip, :status, :is_print_active, :model, :driver_info, :monitor_url, :snmp_community, :paper, :toner)");
    $db->bind(':type', 'HO');
    $db->bind(':branch_code', 'HO');
    $db->bind(':branch_name', 'Head Office');
    $db->bind(':location', 'Monitor Test');
    $db->bind(':is_print_active', 1);
}

$db->bind(':code', 'TEST-WEB-01');
$db->bind(':name', 'Local Monitor Test');
$db->bind(':ip', '127.0.0.1');
$db->bind(':monitor_url', '');
$db->bind(':snmp_community', 'public');
$db->bind(':model', 'URL Test Target');
$db->bind(':driver_info', 'No real printer required');
$db->bind(':status', 'Idle');
$db->bind(':paper', 500);
$db->bind(':toner', 100);

if ($db->execute()) {
    echo "Demo monitor printer ready: TEST-WEB-01 / 127.0.0.1 / no remote monitor URL\n";
} else {
    echo "Could not seed demo monitor printer: " . $db->getError() . "\n";
}
