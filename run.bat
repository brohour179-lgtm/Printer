@echo off
cls
echo Starting PHP Development Server...
echo.

REM Start PHP built-in server on port 8000
REM The public folder is the document root
php -S localhost:8000 -t public

pause
    