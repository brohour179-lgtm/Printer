# Data Storage Analysis - Complete Project Review

## 📊 Storage Mechanisms Overview

Your project uses **3 different storage systems**:

### 1. **MySQL Database** (Primary for Users)
- **Location**: MySQL Server (configured in [config/config.php](config/config.php))
- **Configuration**:
  - Host: `DB_HOST` (default: localhost)
  - User: `DB_USER` (default: root)
  - Database: `DB_NAME` (default: mvc_project)
  - Password: `DB_PASS` (from .env file)
  
- **Tables**:
  - `users` - User accounts with authentication
    - Stores: id, name, email, password (hashed), created_at, updated_at
    - Indexed on email for faster lookups
    - Password hashing via `Security::hashPassword()`

- **Connection Details**:
  - PDO with prepared statements (SQL injection protection)
  - Charset: utf8
  - Error mode: Exceptions

- **Related Files**:
  - [core/Database.php](core/Database.php) - Database connection class
  - [app/models/User.php](app/models/User.php) - User CRUD operations

---

### 2. **JSON File Storage** (Branches & Printers)
Located in: `storage/` directory

#### **2a. Branches Storage**
- **File**: [storage/branches.json](storage/branches.json)
- **Model**: [app/models/Branch.php](app/models/Branch.php)
- **Stored Data**:
  ```json
  {
    "code": "BKK",           // Unique branch code
    "name": "Bangkok Branch", // Branch name
    "location": "",          // Branch location
    "remark": ""             // Additional notes
  }
  ```
- **Current Branches**: 5 (BKK, CNX, HKT, KOR, PTE)
- **Operations**: Create, Read, Update, Delete, Find by code

#### **2b. Printers Storage**
- **File**: [storage/printers.json](storage/printers.json)
- **Model**: [app/models/Printer.php](app/models/Printer.php)
- **Stored Data**:
  ```json
  {
    "code": "HO-PRN-01",           // Unique printer code
    "name": "HO Front Desk",       // Printer name
    "type": "HO",                  // HO or Branch
    "branch_code": "HO",           // Associated branch
    "branch_name": "Head Office",  // Branch name
    "location": "...",             // Physical location
    "ip": "192.168.10.21",         // IP address (validated)
    "status": "Online"             // Online/Offline/Maintenance
  }
  ```
- **Current Printers**: 8+ devices
- **Operations**: CRUD + CSV import/export, search, filter by type/branch

- **CSV Import Feature**:
  - Accepts CSV files with columns: code, name, type, branch_code, branch_name, location, ip, status
  - Validates IP addresses and printer data
  - Updates existing printers if code matches
  - [app/controllers/PrinterController.php](app/controllers/PrinterController.php) - `handleImport()` method

---

### 3. **Session Storage** (User Sessions)
- **Location**: `storage/sessions/` directory
- **Files**: Named as `sess_*` (session IDs)
- **Content**: Serialized PHP session data
- **Current Sessions**: 12 active session files
- **Managed By**: PHP's native session handler
- **Uses**: 
  - User authentication state
  - CSRF tokens
  - Flash messages (success/errors)

---

### 4. **File Uploads** (User-Uploaded Content)
- **Location**: `storage/uploads/` directory
- **Current Status**: Directory exists (empty)
- **Permissions Required**: 755 (read/write for web server)
- **Use Cases**:
  - CSV imports (temporary files via `$_FILES['tmp_name']`)
  - Potential future user file uploads
- **Security Considerations**:
  - CSV files validated by extension (.csv only)
  - Temporary upload files processed immediately then removed
  - No persistent file storage in uploads yet

---

### 5. **Logs** (Error & Event Logging)
- **Location**: `storage/logs/` directory
- **Current Status**: Directory exists (appears empty)
- **Potential Uses**:
  - Application errors
  - Access logs
  - Import operation logs
  - Security events

---

## 🔐 Security Features

### Password Security
- **Hashing**: `Security::hashPassword()` via bcrypt (recommended)
- **Storage**: In MySQL database (never plain text)
- **Location**: [core/Security.php](core/Security.php)

### CSRF Protection
- **Token Management**: CSRF tokens generated per session
- **Validation**: Required for POST operations
- **Session Storage**: Stored in PHP sessions

### SQL Injection Prevention
- **Prepared Statements**: All database queries use PDO prepared statements
- **Parameter Binding**: Values bound separately from SQL queries
- **Location**: [core/Database.php](core/Database.php) - `bind()` and `query()` methods

### Input Validation
- **Sanitization**: `Security::sanitizeInput()` for GET/POST parameters
- **HTML Escaping**: `Security::escapeHTML()` for output
- **File Type Validation**: CSV import checks file extension and MIME type

---

## 📋 Data Flow Summary

```
User Input (Web Form/CSV)
        ↓
[Controllers] - Handle requests
        ↓
    ├─→ [Branch Model] → branches.json
    ├─→ [Printer Model] → printers.json (with CSV import)
    └─→ [User Model] → MySQL Database
        ↓
[Security Layer] - Sanitize, Validate, Escape
        ↓
Display/Storage
```

---

## ⚠️ Current Issues & Recommendations

### 1. **Mixed Storage Approach**
- **Issue**: Using both MySQL and JSON files
- **Recommendation**: Consider migrating Branch & Printer data to MySQL for:
  - Better scalability
  - Easier relationships
  - Better transactions
  - Easier backup/restore

### 2. **No Explicit Logging**
- **Issue**: `storage/logs/` directory exists but no logging implementation found
- **Recommendation**: Implement error logging and audit trails

### 3. **Session Management**
- **Issue**: Using default PHP session handler with file storage
- **Recommendation**: 
  - For production, consider database sessions or Redis
  - Implement session timeout
  - Secure session cookie configuration

### 4. **Backup Strategy**
- **Missing**: No backup automation identified
- **Recommendation**: Implement backup scripts for:
  - MySQL database
  - JSON files (branches.json, printers.json)
  - Session data

### 5. **Data Validation**
- **Good**: CSV import validates IP addresses
- **Could Improve**: Add data type validation for all fields

---

## 📁 Storage Directory Permissions

Required directory permissions:
```bash
chmod 755 storage/             # Read/write for web server
chmod 755 storage/uploads/     # For file uploads
chmod 755 storage/sessions/    # For session files
chmod 755 storage/logs/        # For log files
```

---

## 🔄 Data Access Patterns

### Reading Data
- **Users**: Query MySQL via prepared statements
- **Branches**: Load JSON file, iterate array
- **Printers**: Load JSON file, search/filter in memory

### Writing Data
- **Users**: Insert/Update in MySQL
- **Branches**: Read all → modify → write entire JSON back
- **Printers**: Read all → modify → write entire JSON back (atomic operation)

### Performance Considerations
- JSON files re-read on each operation (consider caching for large datasets)
- No database query caching implemented
- Pagination implemented for printer list (5 items per page)

---

## 📊 Storage Statistics

| Storage Type | Current Items | File Size | Status |
|---|---|---|---|
| MySQL Users | TBD | Database | ✅ Active |
| JSON Branches | 5 | ~400 bytes | ✅ Active |
| JSON Printers | 8+ | ~2KB+ | ✅ Active |
| Sessions | 12 | Variable | ✅ Active |
| Uploads | 0 | Empty | ⚠️ Ready |
| Logs | 0 | Empty | ⚠️ Configured |

---

## 🎯 Key Configuration Files

1. **[config/config.php](config/config.php)** - All storage configuration
2. **[.env](../.env)** - Environment-specific settings (DB credentials)
3. **[core/Database.php](core/Database.php)** - Database operations
4. **[core/Security.php](core/Security.php)** - Security & validation
5. **[app/models/User.php](app/models/User.php)** - User data operations
6. **[app/models/Printer.php](app/models/Printer.php)** - Printer data operations
7. **[app/models/Branch.php](app/models/Branch.php)** - Branch data operations

---

**Generated**: May 26, 2026
**Status**: ✅ All data storage mechanisms identified and documented
