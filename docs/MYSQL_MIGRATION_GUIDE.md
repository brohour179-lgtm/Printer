# MySQL Migration Guide

## Overview
Your project has been converted to store **all data in MySQL**. Previously, branches and printers were stored in JSON files. Now everything is in your database for better performance and scalability.

## What Changed

### Before (JSON Storage)
- 📄 **Branches**: `storage/branches.json`
- 📄 **Printers**: `storage/printers.json`
- 🗄️ **Users**: MySQL database

### After (MySQL Storage)
- 🗄️ **Branches**: `branches` table in MySQL
- 🗄️ **Printers**: `printers` table in MySQL
- 🗄️ **Users**: `users` table in MySQL
- ✅ **Everything in one place!**

## Setup Steps

### Step 1: Verify Database Connection
Ensure your `.env` file has correct database credentials:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=mvc_project
```

Or if using environment variables:
```bash
set DB_HOST=localhost
set DB_USER=root
set DB_PASS=your_password
set DB_NAME=mvc_project
```

### Step 2: Run Migration Script
Execute the migration script to:
1. ✅ Create `branches` table
2. ✅ Create `printers` table with foreign keys
3. ✅ Import all data from JSON files
4. ✅ Verify the migration

**Run in PowerShell:**
```powershell
php migrate-to-mysql.php
```

**Expected Output:**
```
========================================
  MySQL Migration Script
========================================

Step 1: Creating branches table...
✓ Branches table created

Step 2: Creating printers table...
✓ Printers table created

Step 3: Migrating branches data from JSON...
✓ Migrated 5 branches

Step 4: Migrating printers data from JSON...
✓ Migrated 8 printers

Step 5: Verifying migration...
✓ Total branches in database: 5
✓ Total printers in database: 8

========================================
  Migration Complete!
========================================
```

### Step 3: Verify in Database
Connect to your MySQL database and verify:

```sql
-- Check branches
SELECT * FROM branches;

-- Check printers
SELECT * FROM printers;

-- Verify relationships
SELECT p.code, p.name, p.branch_name, b.name as actual_branch_name
FROM printers p
LEFT JOIN branches b ON p.branch_code = b.code;
```

## Database Schema

### Branches Table
```sql
CREATE TABLE branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,           -- BKK, CNX, etc.
    name VARCHAR(100) NOT NULL,                 -- Bangkok Branch, etc.
    location VARCHAR(255),                      -- Physical location
    remark TEXT,                                -- Additional notes
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Printers Table
```sql
CREATE TABLE printers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,          -- HO-PRN-01, etc.
    name VARCHAR(100) NOT NULL,                -- Printer name
    type ENUM('HO', 'Branch') NOT NULL,        -- Type
    branch_code VARCHAR(50) NOT NULL,          -- FK to branches.code
    branch_name VARCHAR(100) NOT NULL,         -- Cached branch name
    location VARCHAR(255) NOT NULL,            -- Physical location
    ip VARCHAR(15) NOT NULL,                   -- IP address (validated)
    status ENUM(...) DEFAULT 'Online',         -- Online/Offline/Maintenance
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_code) REFERENCES branches(code) ON DELETE CASCADE
);
```

## Updated Models

### Branch Model
**Location**: [app/models/Branch.php](app/models/Branch.php)

**New Methods:**
- `all()` - Get all branches from database
- `find($code)` - Find branch by code
- `findById($id)` - Find branch by ID
- `create($data)` - Create new branch with validation
- `update($code, $data)` - Update existing branch
- `delete($code)` - Delete branch (cascades to printers)
- `countPrinters($code)` - Count printers for a branch
- `validate($data)` - Validate branch data

**Example Usage:**
```php
$db = new Database();
$db->connect();
$branch = new Branch($db);

// Get all branches
$all = $branch->all();

// Find by code
$bkk = $branch->find('BKK');

// Create new
$result = $branch->create([
    'code' => 'HCM',
    'name' => 'Ho Chi Minh Branch',
    'location' => 'District 1',
    'remark' => 'New branch'
]);
```

### Printer Model
**Location**: [app/models/Printer.php](app/models/Printer.php)

**New Methods:**
- `all()` - Get all printers from database
- `find($code)` - Find printer by code
- `findById($id)` - Find printer by ID
- `create($data)` - Create new printer with validation
- `update($code, $data)` - Update existing printer
- `delete($code)` - Delete printer
- `countByBranch($code)` - Count printers for branch
- `importCsv($filePath)` - Import from CSV file
- `normalizePrinter($data)` - Normalize printer data
- `validatePrinter($data)` - Validate printer data

**Example Usage:**
```php
$db = new Database();
$db->connect();
$printer = new Printer($db);

// Get all printers
$all = $printer->all();

// Find by code
$prn = $printer->find('HO-PRN-01');

// Create new
$result = $printer->create([
    'code' => 'NEW-PRN-01',
    'name' => 'New Printer',
    'type' => 'HO',
    'branch_code' => 'HO',
    'branch_name' => 'Head Office',
    'location' => 'Office Reception',
    'ip' => '192.168.10.100',
    'status' => 'Online'
]);

// Import from CSV
$result = $printer->importCsv('/path/to/file.csv');
```

## Controllers - No Changes Needed!

The controllers work exactly the same because the models maintain the same interface. No changes to:
- [app/controllers/BranchController.php](app/controllers/BranchController.php)
- [app/controllers/PrinterController.php](app/controllers/PrinterController.php)

All CRUD operations automatically use MySQL instead of JSON files.

## Backup Your JSON Files

It's recommended to backup your JSON files before deleting them:

```powershell
# Copy to backup folder
Copy-Item storage/branches.json storage/branches.json.backup
Copy-Item storage/printers.json storage/printers.json.backup
```

## Benefits of MySQL Storage

✅ **Performance** - Faster queries with proper indexing
✅ **Scalability** - Handle larger datasets
✅ **Relationships** - Foreign keys between tables
✅ **Transactions** - ACID compliance
✅ **Backup** - Standard database backups
✅ **Queries** - Complex SQL queries possible
✅ **Concurrency** - Better handling of simultaneous access
✅ **Validation** - Database-level constraints

## Troubleshooting

### Migration Script Fails
**Problem**: "Database Connection Error"
**Solution**: Check your `.env` file or environment variables for correct DB credentials

### Foreign Key Constraint Error
**Problem**: "Cannot add or update a child row"
**Solution**: Ensure all printers' `branch_code` values exist in branches table

### Duplicate Key Error
**Problem**: "Duplicate entry for key 'code'"
**Solution**: The table already exists and has data. You can:
- Delete tables and re-run migration: `DROP TABLE printers, branches;`
- Skip migration and use existing data

### No Data Imported
**Problem**: JSON files not imported
**Solution**: Check that JSON files exist at:
- `storage/branches.json`
- `storage/printers.json`

## Next Steps

1. ✅ Run the migration script
2. ✅ Verify data in database
3. ✅ Backup JSON files
4. ✅ Test your application
5. ✅ (Optional) Delete JSON files once confident

## Database Maintenance

### Regular Backups
```bash
# Backup database
mysqldump -u root -p mvc_project > backup_mvc_project.sql

# Restore from backup
mysql -u root -p mvc_project < backup_mvc_project.sql
```

### Monitor Table Sizes
```sql
SELECT TABLE_NAME, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'mvc_project'
ORDER BY (data_length + index_length) DESC;
```

---

**Status**: ✅ Ready to migrate!
**Generated**: May 26, 2026
