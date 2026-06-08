Printer Management Security Protection Notes
===========================================

Last checked: 2026-05-28

Important truth
---------------
No PHP application can promise 100% protection from all hacking or all DDoS attacks.
This project now has application-level protections against common bypass, brute-force,
CSRF, upload, and abuse problems. Large DDoS protection must also be handled by the
web server, firewall, hosting provider, or a service such as Cloudflare.


Database source of truth
------------------------
Branches and printers are read from the MySQL database, not from hardcoded arrays.

Current database-backed model methods:
- app/models/Branch.php -> all(), find(), create(), update(), delete()
- app/models/Printer.php -> all(), find(), findById(), create(), update(), delete()

The old hardcoded BRANCHES and PRINTERS arrays were removed from config/config.php
because they were not used by the application anymore. Keeping old demo data in config
can confuse maintenance and make people think the app is not using the database.


Protections already added
-------------------------
1. Login/session protection
   - Passwords use bcrypt hashing.
   - Session ID regenerates after login.
   - Session timeout is enforced by SESSION_TIMEOUT.
   - Logged-in users are redirected to /dashboard instead of looping through /.
   - AJAX requests without login return 401 JSON instead of login HTML.
   - After repeated failed logins, the login form shows a math challenge.

2. CSRF protection
   - POST forms use CSRF tokens.
   - AJAX monitor/status requests send CSRF tokens.
   - Logout is POST-only and CSRF protected.

3. Rate limiting
   - Global request throttling is enabled in public/index.php.
   - Login brute-force throttling is enabled in AuthController.
   - Monitor ping endpoints are throttled in MonitorController.
   - Production can use Redis by setting RATE_LIMIT_DRIVER=redis.
   - If Redis is unavailable, file fallback is stored in storage/rate_limits.
   - Redis settings: REDIS_HOST, REDIS_PORT, REDIS_PASSWORD, REDIS_DATABASE.

4. Role protection
   - Printer and branch create/update/delete/import actions require:
     Super Admin, Administrator, or Operator.
   - Normal User accounts cannot perform those write actions.
   - Admin user management requires Super Admin.

5. Header protection
   - X-Content-Type-Options: nosniff
   - X-Frame-Options: SAMEORIGIN
   - Referrer-Policy: strict-origin-when-cross-origin
   - Permissions-Policy disables camera, microphone, geolocation, and payment.
   - Cross-Origin-Opener-Policy: same-origin
   - X-Powered-By is removed to avoid leaking PHP version.
   - HSTS is sent when HTTPS is used.

6. Upload/import protection
   - Attachment upload checks MIME type.
   - Attachment filenames are random.
   - Attachment storage path is constrained under storage/.
   - CSV import checks size, extension, and MIME type.

7. SSRF/network abuse reduction
   - Monitor URL validation allows only http/https.
   - localhost and link-local monitor URLs are rejected.
   - Printer status refresh endpoints require login, CSRF, and rate limits.
   - Monitor ping usage and rate-limit blocks are written to activity logs.

8. Error leak reduction
   - Database/model/view internal errors are logged but no longer shown directly
     to browser users.
   - Router missing controller/method errors return a generic 404.


Server-level DDoS checklist
---------------------------
For serious DDoS protection, also do these outside the PHP app:

1. Put the site behind Cloudflare or another WAF/CDN.
2. Enable WAF managed rules and bot fight/challenge mode.
3. Rate-limit /login and POST endpoints at the web server or CDN.
4. Disable PHP version exposure in php.ini:
   expose_php = Off
5. Keep APP_DEBUG=false in production.
6. Set a strong APP_KEY in .env. Do not use:
   change-this-local-app-key
7. Use HTTPS in production.
8. Restrict database user permissions to only the app database.
9. Keep PHP, MySQL, Apache/Nginx, and dependencies updated.
10. Back up the database regularly.


Files changed for protection
----------------------------
- config/config.php
- core/Middleware.php
- core/Security.php
- core/Controller.php
- core/Database.php
- public/index.php
- app/controllers/AuthController.php
- app/controllers/MonitorController.php
- app/controllers/PrinterController.php
- app/controllers/BranchController.php
- app/models/Printer.php
- app/models/PrinterAttachment.php
- public/js/main.js


What still cannot be guaranteed
-------------------------------
- A very large DDoS attack can overload the network before PHP sees the request.
- Stolen admin passwords can still be abused unless you add another account-protection layer.
- Server misconfiguration can bypass app protections.
- Unknown PHP/WAMP/Apache/MySQL vulnerabilities require software updates.

Recommended next improvements
-----------------------------
1. Run the security hardening migration:
   php database/migrations/migrate-security-hardening.php
2. Run the smoke tests after security changes:
   php scripts/security-smoke-tests.php
3. For production Redis rate limiting, set in .env:
   RATE_LIMIT_DRIVER=redis
   REDIS_HOST=127.0.0.1
   REDIS_PORT=6379
4. Add a real WAF/CDN rule set for large DDoS protection.
5. Add email/Slack alerts when security.login_abuse or security.rate_limit_blocked appears repeatedly.
