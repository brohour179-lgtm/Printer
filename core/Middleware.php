<?php
/**
 * Middleware Class
 * Handles cross-cutting concerns like authentication
 */

class Middleware {
    
    /**
     * Protect route - require login
     */
    public static function requireLogin() {
        if (!Security::isLoggedIn()) {
            if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Login required.']]);
                exit();
            }
            header('Location: ' . APP_URL . '/login');
            exit();
        }

        $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
        if ($lastActivity > 0 && (time() - $lastActivity) > SESSION_TIMEOUT) {
            Security::clearSession();
            $_SESSION['errors'] = ['Your session expired. Please log in again.'];
            header('Location: ' . APP_URL . '/login');
            exit();
        }

        $_SESSION['last_activity'] = time();
    }

    /**
     * Protect route - require logout
     */
    public static function requireLogout() {
        if (Security::isLoggedIn()) {
            header('Location: ' . APP_URL . '/dashboard');
            exit();
        }
    }

    public static function requireRole($roles) {
        self::requireLogin();
        if (!in_array(Security::getUserRole(), (array) $roles, true)) {
            http_response_code(403);
            echo '403 - Access denied';
            exit();
        }
    }

    public static function requireSuperAdmin() {
        self::requireRole(['Super Admin']);
    }

    public static function requireOperator() {
        self::requireRole(['Super Admin', 'Administrator', 'Operator']);
    }

    public static function rateLimit($key, $maxAttempts, $windowSeconds) {
        $now = time();
        $client = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $bucket = hash('sha256', $key . '|' . $client);
        $count = self::rateLimitCount($bucket, $now, $windowSeconds);

        if ($count >= $maxAttempts) {
            self::auditSecurityEvent('security.rate_limit_blocked', $key . ' blocked for ' . $client);
            $retryAfter = $windowSeconds;
            header('Retry-After: ' . $retryAfter);
            http_response_code(429);
            if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Too many requests. Please wait and try again.']]);
            } else {
                echo 'Too many requests. Please wait and try again.';
            }
            exit();
        }
    }

    private static function rateLimitCount($bucket, $now, $windowSeconds) {
        if (RATE_LIMIT_DRIVER === 'redis' && class_exists('Redis')) {
            try {
                $redis = new Redis();
                $redis->connect(REDIS_HOST, REDIS_PORT, 1.0);
                if (REDIS_PASSWORD !== '') {
                    $redis->auth(REDIS_PASSWORD);
                }
                if (REDIS_DATABASE > 0) {
                    $redis->select(REDIS_DATABASE);
                }
                $key = 'rate_limit:' . $bucket;
                $count = (int) $redis->incr($key);
                if ($count === 1) {
                    $redis->expire($key, $windowSeconds);
                }
                return $count;
            } catch (Throwable $e) {
                error_log('Redis rate limiter failed: ' . $e->getMessage());
            }
        }

        $dir = __DIR__ . '/../storage/rate_limits';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $dir . '/' . $bucket . '.json';
        $attempts = [];
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            $attempts = is_array($decoded) ? $decoded : [];
        }

        $attempts = array_values(array_filter($attempts, function ($timestamp) use ($now, $windowSeconds) {
            return is_int($timestamp) && $timestamp > ($now - $windowSeconds);
        }));

        $attempts[] = $now;
        file_put_contents($file, json_encode($attempts), LOCK_EX);
        return count($attempts);
    }

    private static function auditSecurityEvent($action, $details) {
        error_log($action . ': ' . $details);
        if (!class_exists('Database')) {
            return;
        }

        try {
            $db = new Database();
            $db->connect();
            $db->query('INSERT INTO user_activity_logs (user_id, action, details, ip_address, user_agent, created_at)
                        VALUES (:user_id, :action, :details, :ip_address, :user_agent, NOW())');
            $db->bind(':user_id', Security::getUserId());
            $db->bind(':action', substr((string) $action, 0, 100));
            $db->bind(':details', (string) $details);
            $db->bind(':ip_address', $_SERVER['REMOTE_ADDR'] ?? '');
            $db->bind(':user_agent', substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255));
            $db->execute();
        } catch (Throwable $e) {
            error_log('Could not write security audit event: ' . $e->getMessage());
        }
    }

    /**
     * Verify CSRF token from POST request
     */
    public static function verifyCSRFToken() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST[CSRF_TOKEN_NAME] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
            if (!Security::verifyCSRFToken($token)) {
                http_response_code(403);
                die('Forbidden');
            }
        }
    }

    /**
     * Check request method
     */
    public static function checkMethod($allowedMethods) {
        $method = $_SERVER['REQUEST_METHOD'];
        if (!in_array($method, $allowedMethods)) {
            http_response_code(405);
            die('Method not allowed');
        }
    }

    /**
     * Add security headers
     */
    public static function addSecurityHeaders() {
        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }
}
