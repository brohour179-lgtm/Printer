# PHP MVC Framework with Security

A secure, modern PHP MVC framework with built-in security features for developing web applications.

## Clean Project Layout

The root folder is kept small on purpose:

```text
app/                  MVC controllers, models, and views
config/               App configuration
core/                 Framework classes
database/migrations/  Database migration scripts
docs/                 Project notes, guides, and schema docs
public/               Web entry point and frontend assets
scripts/windows/      Full Windows helper scripts
storage/              Logs, sessions, uploads, and local data
.env                  Local environment settings
README.md             Main project guide
start.bat             Quick launcher
run.bat               Standard launcher
setup.bat             Setup launcher
```

Useful commands:

```bat
start.bat
run.bat
setup.bat
scripts\windows\run-advanced.bat
php database\migrations\migrate-to-mysql.php
php database\migrations\migrate-add-print-activation.php
```

## Features

✅ **MVC Architecture** - Clean separation of concerns
✅ **Security** - CSRF protection, XSS prevention, password hashing
✅ **Authentication** - User registration and login system
✅ **Database** - PDO with prepared statements for SQL injection prevention
✅ **Routing** - Simple and intuitive URL routing
✅ **Error Handling** - Comprehensive error logging
✅ **Session Management** - Secure session handling with timeout
✅ **Input Validation** - Sanitization and validation utilities
✅ **File Upload Validation** - Safe file upload handling

## Project Structure

```
Myproject/
├── app/
│   ├── controllers/       # Application controllers
│   ├── models/           # Data models
│   └── views/            # View templates
├── core/                 # Core framework classes
│   ├── Database.php      # Database connection and queries
│   ├── Router.php        # URL routing
│   ├── Controller.php    # Base controller class
│   ├── Security.php      # Security utilities
│   └── Middleware.php    # Middleware handling
├── config/
│   └── config.php        # Application configuration
├── public/
│   ├── index.php         # Application entry point
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/           # Images
└── storage/
    ├── logs/             # Application logs
    └── uploads/          # User uploads

```

## Setup Instructions

### 1. Database Setup

Create a new MySQL database and import the schema:

```sql
CREATE DATABASE mvc_project;
USE mvc_project;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 2. Configuration

Edit `config/config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'mvc_project');
```

### 3. Web Server Setup

Set up your web server to point to the `public` directory:

**Apache (.htaccess):**
```
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /Myproject/public/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.php [L]
</IfModule>
```

**Nginx:**
```nginx
location /Myproject/public/ {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 4. File Permissions

Make sure the storage directories are writable:

```bash
chmod 755 storage/logs
chmod 755 storage/uploads
```

## Security Features

### CSRF Protection
Every form automatically includes a CSRF token. The token is validated on POST requests.

```php
<input type="hidden" name="_csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
```

### Password Security
Passwords are hashed using bcrypt with cost factor of 12:

```php
$hash = Security::hashPassword($password);
$verified = Security::verifyPassword($password, $hash);
```

### Input Sanitization
All user input is sanitized to prevent XSS attacks:

```php
$safe_input = Security::sanitizeInput($_POST['input']);
```

### SQL Injection Prevention
All database queries use prepared statements:

```php
$db->query('SELECT * FROM users WHERE email = :email');
$db->bind(':email', $email);
```

### Session Security
Sessions have automatic timeout and secure headers are sent:

```php
define('SESSION_TIMEOUT', 3600); // 1 hour
```

### File Upload Security
Uploaded files are validated for type and size:

```php
$errors = Security::validateFileUpload($file);
```

## Creating Controllers

Controllers extend the base Controller class and have access to models and routing:

```php
class YourController extends Controller {
    public function action() {
        // Get model
        $Model = $this->model('ModelName');
        
        // Load view
        $this->view('viewname', ['data' => $data]);
        
        // Redirect
        $this->redirect('/page');
        
        // JSON response
        $this->json(['status' => 'success']);
    }
}
```

## Creating Models

Models handle database operations:

```php
class YourModel {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getData() {
        $this->db->query('SELECT * FROM table');
        return $this->db->resultSet();
    }
}
```

## Middleware

Protect routes with middleware:

```php
// Require login
Middleware::requireLogin();

// Require logout
Middleware::requireLogout();

// Verify CSRF token
Middleware::verifyCSRFToken();
```

## Routing

Define routes in `public/index.php`:

```php
$router->get('/path', 'ControllerName@methodName');
$router->post('/path', 'ControllerName@methodName');
```

## Default Routes

- `GET /` - Home page
- `GET /register` - Registration form
- `POST /register` - Handle registration
- `GET /login` - Login form
- `POST /login` - Handle login
- `GET /logout` - Logout user
- `GET /dashboard` - User dashboard (requires login)
- `GET /profile` - User profile (requires login)
- `POST /profile/update` - Update profile (requires login)

## Error Handling

Errors are logged to `storage/logs/error.log` when not in debug mode.

## Best Practices

1. Always use prepared statements for database queries
2. Sanitize all user input
3. Use CSRF tokens in all forms
4. Hash passwords with bcrypt
5. Keep sensitive configuration in `config/config.php`
6. Use the Security class for validation
7. Check user permissions before allowing actions
8. Log important events and errors

## Troubleshooting

**Database connection error:**
- Check database credentials in config.php
- Ensure MySQL server is running
- Verify database exists

**404 errors:**
- Check .htaccess configuration for Apache
- Verify URL routing in index.php
- Ensure web server base path is correct

**Session issues:**
- Verify PHP session settings
- Check storage/logs and storage/uploads permissions
- Ensure session storage path is writable

## License

This project is open source and available under the MIT License.

## Support

For issues and questions, please refer to the documentation or modify as needed for your use case.
