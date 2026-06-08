# Quick Start Guide

## Installation

1. **Database Setup**
   - Create a new MySQL database: `mvc_project`
   - Run the SQL from `DATABASE_SCHEMA.md`

2. **Update Configuration**
   - Edit `config/config.php` with your database credentials

3. **Set Permissions**
   ```bash
   chmod 755 storage/logs
   chmod 755 storage/uploads
   ```

4. **Configure Web Server**
   - Point document root to `public` directory
   - Enable mod_rewrite (Apache)
   - See `.htaccess` configuration

## First Run

1. Access the application at: `local app URL`
2. Click "Get Started" and register a new account
3. Login with your credentials
4. View your dashboard and profile

## Key Files

| File | Purpose |
|------|---------|
| `public/index.php` | Application entry point |
| `config/config.php` | Database & app configuration |
| `core/Database.php` | Database connection |
| `core/Security.php` | Security utilities |
| `core/Router.php` | URL routing |
| `app/controllers/` | Application logic |
| `app/models/` | Data models |
| `app/views/` | HTML templates |
| `.htaccess` | Apache rewrite rules |

## Common Tasks

### Create a New Controller

1. Create file: `app/controllers/MyController.php`
2. Extend Controller class
3. Add route in `public/index.php`

Example:
```php
class MyController extends Controller {
    public function action() {
        $this->view('myview', ['data' => $data]);
    }
}
```

### Create a New Model

1. Create file: `app/models/MyModel.php`
2. Add database methods
3. Use in controller: `$Model = $this->model('MyModel');`

### Add a Database Table

1. Create table in MySQL
2. Create corresponding model
3. Create controller methods
4. Create views

### Add Security to Routes

```php
// Require login
Middleware::requireLogin();

// Verify CSRF token
Middleware::verifyCSRFToken();
```

## Troubleshooting

**I'm getting 404 errors**
- Check `.htaccess` is in `public` folder
- Verify Apache mod_rewrite is enabled
- Check `APP_URL` in config.php

**Database connection fails**
- Verify MySQL is running
- Check credentials in config.php
- Ensure database exists

**File uploads not working**
- Check `storage/uploads` permissions
- Verify file type is in `ALLOWED_UPLOAD_TYPES`
- Check `MAX_UPLOAD_SIZE` setting

**Sessions not persisting**
- Verify PHP session settings
- Check `storage` folder exists
- Ensure `session.save_path` is writable

## Next Steps

1. Read the full README.md for detailed documentation
2. Review SECURITY.md for security best practices
3. Customize the CSS in `public/css/style.css`
4. Add your own controllers and models
5. Deploy to production following security guidelines
