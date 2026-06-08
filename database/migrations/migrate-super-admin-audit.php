<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../core/Database.php';

$db = new Database();
$db->connect();

function column_exists($db, $table, $column) {
    $db->query("SHOW COLUMNS FROM {$table} LIKE :column");
    $db->bind(':column', $column);
    return $db->single() !== false;
}

echo "Migrating super admin and audit logs...\n";

$db->query("ALTER TABLE users MODIFY role ENUM('Super Admin','Administrator','Operator','User') NOT NULL DEFAULT 'User'");
echo $db->execute() ? "users.role supports Super Admin\n" : "Could not update users.role: " . $db->getError() . "\n";

$db->query("CREATE TABLE IF NOT EXISTS user_activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_activity_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_activity_logs_user (user_id),
    INDEX idx_user_activity_logs_action (action),
    INDEX idx_user_activity_logs_created_at (created_at)
)");
echo $db->execute() ? "user_activity_logs ready\n" : "Could not create user_activity_logs: " . $db->getError() . "\n";

if (!column_exists($db, 'user_activity_logs', 'user_agent')) {
    $db->query("ALTER TABLE user_activity_logs ADD COLUMN user_agent VARCHAR(255) NULL AFTER ip_address");
    echo $db->execute() ? "Added user_activity_logs.user_agent\n" : "Could not add user_agent: " . $db->getError() . "\n";
}

$email = $argv[1] ?? '';
if ($email !== '') {
    $db->query("UPDATE users SET role = 'Super Admin' WHERE email = :email");
    $db->bind(':email', $email);
    echo $db->execute() ? "Promoted {$email} to Super Admin\n" : "Could not promote {$email}: " . $db->getError() . "\n";
} else {
    echo "Optional: run php database/migrations/migrate-super-admin-audit.php your@email.com to promote an account.\n";
}

echo "Done.\n";
