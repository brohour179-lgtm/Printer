# Batch Files Guide - PHP MVC Application

## 🚀 Quick Reference

| File | Purpose | Best For | Complexity |
|------|---------|----------|-----------|
| **setup.bat** | Complete wizard setup | First time users | Easy |
| **start.bat** | Simple one-click start | Regular use | Easy |
| **setup-db.bat** | Database configuration | Initial setup | Medium |
| **run.bat** | Standard server runner | Development | Easy |
| **run-advanced.bat** | Advanced control panel | Advanced users | Hard |

---

## 📍 Which File Should I Use?

### 🆕 **First Time Setting Up?**
→ Run **`setup.bat`**

This is the master wizard that guides you through:
- System requirements check
- Database creation
- Configuration
- First server start

### 🏃 **Just Want to Start Coding?**
→ Run **`start.bat`**

Simple, one-click startup:
- Auto-detects PHP
- Opens browser automatically
- Shows all essential info

### 🔧 **Need Advanced Control?**
→ Run **`run-advanced.bat`**

Full-featured menu system:
- Start/stop server
- Check system
- Edit configuration
- View logs
- Handle port conflicts

---

## 📄 Detailed File Descriptions

### 1. `setup.bat` - Complete Setup Wizard ⭐ START HERE

**Best for:** First-time setup

**What it does:**
```
Menu:
  [1] First Time Setup (checks PHP, MySQL, creates DB)
  [2] Start Application
  [3] Setup Database Only
  [4] Configuration (edit files)
  [5] Utilities (view logs, check permissions)
  [6] Exit
```

**First Time Setup Flow:**
1. Check PHP and MySQL installed
2. Run database setup
3. Configure settings
4. Start server
5. Open browser

**Quick Usage:**
```
Double-click setup.bat
→ Choose [1] for first setup
→ Follow the wizard
→ Done! App is running
```

---

### 2. `start.bat` - Quick Start ⚡ RECOMMENDED

**Best for:** Daily development work

**What it does:**
- Checks PHP installation
- Displays server info
- Starts server
- Auto-opens browser
- Shows login instructions

**Features:**
```
✓ One click to start
✓ Auto-opens browser
✓ Clear instructions
✓ Easy to stop (Ctrl+C)
```

**Usage:**
```
1. Double-click start.bat
2. Follow on-screen instructions
3. Browser opens automatically
4. Start coding!
```

**Output Example:**
```
════════════════════════════════════════════════════════════
  PHP MVC Application - Quick Start
════════════════════════════════════════════════════════════

[+] Starting server on localhost port 8000
[+] Features:
    - Secure authentication system
    - Modern iOS-style UI with Tailwind CSS
    - Password hashing with bcrypt
    - CSRF protection
```

---

### 3. `setup-db.bat` - Database Setup

**Best for:** Initial database configuration

**What it does:**
- Creates MySQL database
- Creates users table
- Sets up indexes
- Updates config file (optional)

**Interactive Setup:**
```
Enter MySQL Host [default: localhost]: localhost
Enter MySQL Username [default: root]: root
Enter MySQL Password: [your_password]

[Creates database 'mvc_project']
[Creates 'users' table]
[Creates indexes]
```

**Features:**
- Connection validation
- Error handling
- Backup creation
- Auto-config update option

**Usage:**
```
1. Double-click setup-db.bat
2. Enter MySQL credentials
3. Wizard creates database & tables
4. Config file updated (optional)
```

---

### 4. `run.bat` - Standard Server Runner

**Best for:** Preferred terminal window setup

**What it does:**
- Standard PHP development server
- Shows configuration details
- Detects port conflicts
- Clear startup info

**Features:**
```
✓ Formatted output
✓ Server information display
✓ Conflict detection
✓ Professional presentation
```

**Output Example:**
```
[INFO] PHP detected:
PHP 8.1.0 ...

[INFO] Starting development server...

    Server Address: local app URL
    Port: 8000
    Document Root: d:\Myproject\public

[INFO] Opening application in browser...
```

**Usage:**
```
1. Double-click run.bat
2. Browser opens
3. App is ready
4. Press Ctrl+C to stop
```

---

### 5. `run-advanced.bat` - Advanced Control Panel

**Best for:** Power users and developers

**Interactive Menu:**
```
[1] Start Development Server
[2] Stop Development Server
[3] Check Requirements
[4] Edit Configuration
[5] Open in Browser
[6] View Logs
[7] Exit
```

**Features:**
```
✓ Full control menu
✓ System requirements check
✓ Configuration editor
✓ Error log viewer
✓ Port conflict detection
✓ Auto port assignment
```

**Command-Line Usage:**
```bash
run-advanced.bat start    # Start server
run-advanced.bat stop     # Stop server
run-advanced.bat check    # Check requirements
run-advanced.bat config   # Edit config
run-advanced.bat help     # Show help
```

**System Check Example:**
```
[*] Checking PHP...
[+] PHP: OK
    PHP 8.1.0 ...

[*] Checking MySQL...
[+] MySQL: OK
    MySQL 8.0.26-0ubuntu0.20.04.1 ...

[*] Checking configuration file...
[+] Config file: OK
    Location: d:\Myproject\config\config.php

[*] Checking directories...
[+] Logs directory: OK
[+] Uploads directory: OK
```

---

## 🔄 Login → Dashboard Flow

After running any batch file:

### 1. **First Visit**
```
URL: local app URL
    ↓
Click "Get Started" (Register)
    ↓
Fill in: Name, Email, Password, Confirm
    ↓
Click "Create Account"
    ↓
✅ Account created
    ↓
Redirected to Login page
```

### 2. **Login**
```
Enter: Email & Password
Click: "Sign In"
    ↓
System validates credentials
    ↓
✅ Login successful
    ↓
🚀 AUTOMATIC REDIRECT TO DASHBOARD
    ↓
You see: Welcome message, profile card, quick actions
```

### 3. **Dashboard Features**
```
✓ Account Status (Active/Verified)
✓ Member Since date
✓ Account Type display
✓ User Profile Card
✓ Quick Actions:
  - Edit Profile
  - Logout
  - Security Settings
  - App Settings
```

---

## 🆘 Troubleshooting

### Problem: "PHP not installed"

**Solutions:**
1. Install PHP: PHP downloads page
2. Extract to folder: `C:\php`
3. Add to Windows PATH
4. Restart command prompt
5. Verify: `php -v`

**From start.bat:**
```
The batch will show clear error message
with download link
```

### Problem: "MySQL not found"

**Solutions:**
1. Install MySQL: MySQL downloads page
2. Start MySQL service
3. Verify: `mysql --version`
4. Run setup-db.bat

### Problem: "Port 8000 already in use"

**Solution 1 - run.bat:** Automatically detects and asks for new port

**Solution 2 - start.bat:** Edit batch file:
```batch
Change: php -S localhost:8000
To:     php -S localhost:8001
```

**Solution 3 - run-advanced.bat:** Menu option handles it

### Problem: Database connection error

**Solutions:**
1. Verify MySQL is running
2. Check database exists: `mysql -u root -e "SHOW DATABASES;"`
3. Update config/config.php with correct credentials
4. Run setup-db.bat to reconfigure

### Problem: 404 errors on all pages

**Solutions:**
1. Check .htaccess in public folder exists
2. Enable Apache mod_rewrite
3. Verify APP_URL in config matches your URL
4. Check router configuration in public/index.php

---

## 📋 Setup Checklist

- [ ] Windows (or Linux/Mac with WSL)
- [ ] PHP installed and in PATH
- [ ] MySQL server installed
- [ ] Project downloaded
- [ ] Run setup.bat
- [ ] Create database
- [ ] Create account
- [ ] Login successfully
- [ ] See dashboard
- [ ] Start coding! 🎉

---

## 🎯 Recommended Workflow

### Day 1 - Initial Setup
```
1. Run: setup.bat
2. Follow wizard [1] First Time Setup
3. Create your account
4. Explore dashboard
```

### Day 2+ - Daily Development
```
1. Run: start.bat
2. Browser opens automatically
3. Login with your credentials
4. Start developing
5. Press Ctrl+C to stop
```

### When You Need Advanced Control
```
1. Run: run-advanced.bat
2. Choose from menu
3. Check system status
4. Manage configuration
5. View logs if needed
```

---

## 📞 Getting Help

### If something breaks:

1. **Read the error message** - It usually tells you what's wrong
2. **Check GETTING_STARTED.md** - Comprehensive troubleshooting
3. **Check README.md** - Full documentation
4. **Run system check** - Use run-advanced.bat → option 3

### Error Messages:

| Error | Meaning | Fix |
|-------|---------|-----|
| PHP not found | PHP not installed | Install PHP |
| MySQL not found | MySQL not installed | Install MySQL |
| Port in use | Another app using port 8000 | Use different port |
| DB connection error | Wrong credentials | Check config.php |
| 404 on routes | .htaccess missing | Check .htaccess |

---

## 🎓 Key Concepts

### CSRF Token
Prevents form attacks - automatically included in all forms

### Password Hashing
Uses bcrypt with cost 12 - extremely secure

### Session Management
Auto-logout after 1 hour of inactivity

### SQL Injection Prevention
All queries use prepared statements

### XSS Prevention
All output is HTML-escaped

---

## ✨ Features Available After Login

✅ **View Profile**
- See account information
- Update name and email
- View member since date

✅ **Dashboard**
- Personalized greeting
- Account statistics
- Quick action buttons
- Security information

✅ **Security Features**
- Password protected with bcrypt
- CSRF tokens on all forms
- XSS prevention on all output
- SQL injection protection

✅ **User Management**
- Create account
- Login/Logout
- Update profile
- Secure sessions

---

**🎉 That's it! You're ready to start developing your modern, secure PHP MVC application!**

*For more details, check the documentation files: README.md, SECURITY.md, QUICKSTART.md*
