# Getting Started with PHP MVC Application

## 🚀 Quick Start (Recommended)

### Step 1: Run the Application

Simply double-click one of the batch files:

- **`start.bat`** - Simple one-click start (Recommended for beginners)
- **`run.bat`** - Standard development server runner
- **`run-advanced.bat`** - Advanced menu with utilities and options

### Step 2: Set Up Database

Before running for the first time:

1. **Create MySQL Database:**
   ```sql
   CREATE DATABASE mvc_project;
   ```

2. **Import Schema:**
   - Open MySQL and run the SQL from `DATABASE_SCHEMA.md`
   - Or use command line:
   ```bash
   mysql -u root mvc_project < schema.sql
   ```

3. **Update Configuration:**
   - Open `config/config.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'mvc_project');
   ```

### Step 3: Access Application

After running the batch file:
1. Browser automatically opens to: `local app URL`
2. Click **"Get Started"** to register
3. Fill in your details and create an account
4. You'll be redirected to **Login page**
5. Enter your credentials
6. ✅ **Automatic redirect to Dashboard!**

## 📋 Batch Files Explained

### `start.bat` - Simple Start
```
✓ One-click setup
✓ Perfect for beginners
✓ Auto-opens browser
✓ Clear error messages
```

**Usage:** Double-click to start

**Port:** `8000`

**URL:** `local app URL`

---

### `run.bat` - Standard Server
```
✓ Formatted output
✓ Server information display
✓ Easy to stop/start
✓ Terminal window stays open
```

**Usage:** Double-click to start

**Features:**
- Shows PHP version
- Displays server address
- Press Ctrl+C to stop

---

### `run-advanced.bat` - Advanced Control
```
✓ Interactive menu system
✓ System requirement checks
✓ Configuration editor
✓ Log viewer
✓ Port conflict detection
```

**Usage:** Double-click to open menu

**Menu Options:**
```
1. Start Development Server
2. Stop Development Server
3. Check Requirements
4. Edit Configuration
5. Open in Browser
6. View Logs
7. Exit
```

**Commands:**
```bash
run-advanced.bat start    # Start server
run-advanced.bat stop     # Stop server
run-advanced.bat check    # Check requirements
run-advanced.bat config   # Edit config
run-advanced.bat help     # Show help
```

---

## 🔐 Authentication Flow

### Registration Flow
```
1. User clicks "Get Started"
2. Fills in: Name, Email, Password, Confirm Password
3. System validates input
4. Password hashed with bcrypt (cost 12)
5. User data saved to database
6. Success message appears
7. Redirected to Login page
```

### Login Flow
```
1. User enters Email & Password
2. System sanitizes input (XSS prevention)
3. Verifies CSRF token
4. Checks email exists in database
5. Verifies password hash matches
6. ✅ Creates session
7. 🚀 REDIRECTS TO DASHBOARD
8. User sees personalized dashboard
```

### Dashboard Access
```
Protected Route:
- User must be logged in (Middleware::requireLogin())
- Session must be valid
- CSRF token verified
- User info loaded from database
- Profile card displayed
- Quick action buttons available
```

---

## 🛠️ Troubleshooting

### Port 8000 Already in Use

**With `start.bat` or `run.bat`:**
- Change port in the batch file (line with `php -S localhost:8000`)
- Example: `php -S localhost:8001 -t "%~dp0public"`

**With `run-advanced.bat`:**
- Select option 1 (Start Server)
- Script automatically detects and asks for new port

### PHP Not Found Error

```
[ERROR] PHP not found. Please install PHP or add it to PATH.
```

**Solution:**
1. Download PHP from: PHP downloads page
2. Extract to folder (e.g., `C:\php`)
3. Add to Windows PATH:
   - Right-click Computer → Properties
   - Advanced System Settings → Environment Variables
   - Add PHP folder to PATH

### Database Connection Error

```
Database Connection Error
```

**Solution:**
1. Verify MySQL is running
2. Check database exists: `mvc_project`
3. Update credentials in `config/config.php`
4. Ensure MySQL user has permissions

### 404 Errors on Routes

**Solution:**
1. Check `.htaccess` is in `public` folder
2. Verify Apache `mod_rewrite` is enabled
3. Ensure `APP_URL` in config matches your URL

### Sessions Not Persisting

**Solution:**
1. Verify `storage/logs/` directory exists and is writable
2. Check PHP session settings
3. Clear browser cookies and try again

---

## 🔒 Security Features

✅ **Password Security:** Bcrypt hashing with cost 12

✅ **CSRF Protection:** Tokens on all forms

✅ **XSS Prevention:** Input sanitization & output escaping

✅ **SQL Injection:** PDO prepared statements

✅ **Session Security:** Automatic timeout (1 hour)

✅ **Input Validation:** Email, URL, file type checking

✅ **Security Headers:** Anti-clickjacking, XSS protection

✅ **Prepared Statements:** Every database query

---

## 📁 Project Structure

```
Myproject/
├── start.bat              ← Simple start (click me!)
├── run.bat                ← Standard runner
├── run-advanced.bat       ← Advanced menu
├── config/
│   └── config.php         ← Database settings
├── public/
│   ├── index.php          ← Entry point
│   ├── .htaccess          ← Rewrite rules
│   ├── css/               ← Tailwind styles
│   └── js/                ← JavaScript
├── app/
│   ├── controllers/       ← Application logic
│   ├── models/            ← Database models
│   └── views/             ← HTML templates
├── core/                  ← Framework classes
├── storage/               ← Logs & uploads
└── README.md              ← Full documentation
```

---

## 🎨 Default Users (For Testing)

After importing database schema, no default users exist.

**First Time:**
1. Register a new account using "Get Started"
2. Fill in your details
3. You'll be logged in automatically → Dashboard

---

## 📞 Common Tasks

### Change Database

Edit `config/config.php`:
```php
define('DB_NAME', 'my_database');
define('DB_USER', 'my_user');
define('DB_PASS', 'my_password');
```

### Change Server Port

Edit batch file, line with `php -S localhost:8000`:
```
php -S localhost:9000 -t "%~dp0public"
```

### Stop Server

- Press `Ctrl+C` in the command window
- Or run `run-advanced.bat` → Select option 2

### View Error Logs

- Open `storage/logs/error.log`
- Or use `run-advanced.bat` → Select option 6

---

## ✨ Features

- 🔒 Secure authentication system
- 🎨 Modern iOS-style UI (Tailwind CSS)
- 📱 Fully responsive design
- 🚀 Fast & optimized
- 🛡️ Enterprise-grade security
- 📊 User dashboard
- 👤 Profile management
- 🔐 Password hashing
- 🚫 CSRF protection
- 💉 SQL injection prevention
- 🧹 XSS prevention

---

## 🚀 Next Steps

1. ✅ Run the batch file
2. ✅ Create your account
3. ✅ Explore the dashboard
4. ✅ Read SECURITY.md
5. ✅ Check QUICKSTART.md
6. ✅ Customize the app

---

**Happy coding! 🎉**
