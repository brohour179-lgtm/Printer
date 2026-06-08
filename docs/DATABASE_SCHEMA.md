# Database Schema

## Users Table

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Indexes

```sql
-- Email index for faster lookups
CREATE INDEX idx_email ON users(email);
```

## Branches Table

```sql
CREATE TABLE branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255),
    remark TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Printers Table

```sql
CREATE TABLE printers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    type ENUM('HO', 'Branch') NOT NULL DEFAULT 'Branch',
    branch_code VARCHAR(50) NOT NULL,
    branch_name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    ip VARCHAR(15) NOT NULL,
    status ENUM('Online', 'Offline', 'Maintenance') NOT NULL DEFAULT 'Online',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_code) REFERENCES branches(code) ON DELETE CASCADE,
    INDEX idx_branch_code (branch_code),
    INDEX idx_type (type),
    INDEX idx_code (code)
);
```

## Indexes

```sql
-- Branch indexes
CREATE INDEX idx_branch_code ON branches(code);

-- Printer indexes
CREATE INDEX idx_printer_code ON printers(code);
CREATE INDEX idx_printer_branch ON printers(branch_code);
CREATE INDEX idx_printer_type ON printers(type);
```
