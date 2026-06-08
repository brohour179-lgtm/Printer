# Refactored Database Schema

This schema supports branches, printers/items, retained print activation, attachments, and optional print job tracking.

## Relationships

- `branches` 1:N `printers` via `printers.branch_code -> branches.code`
- `printers` 1:N `printer_attachments` via `printer_attachments.printer_id -> printers.id`
- `printers` 1:N `print_jobs` via `print_jobs.printer_id -> printers.id`
- `users` 1:N `print_jobs` via `print_jobs.created_by -> users.id`

## SQL DDL

```sql
CREATE TABLE IF NOT EXISTS branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255),
    remark TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_branches_code (code)
);

CREATE TABLE IF NOT EXISTS printers (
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
    CONSTRAINT fk_printers_branch
        FOREIGN KEY (branch_code) REFERENCES branches(code) ON DELETE CASCADE,
    INDEX idx_printers_code (code),
    INDEX idx_printers_branch_code (branch_code),
    INDEX idx_printers_type (type),
    INDEX idx_printers_print_active (is_print_active)
);

CREATE TABLE IF NOT EXISTS printer_attachments (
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
);

CREATE TABLE IF NOT EXISTS print_jobs (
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
);
```

## Update Rule

On update, `Printer::update()` first reads the existing row. If `is_print_active` is absent from the submitted data, the current database value is reused. This prevents active printers from being reset by unrelated item edits or partial update requests.
