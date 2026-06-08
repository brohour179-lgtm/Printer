<?php
/**
 * Security Class
 * Handles authentication, CSRF protection, input validation, etc.
 */

class Security {
    
    /**
     * Hash password securely
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token) {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            return false;
        }
        return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /**
     * Sanitize input (XSS prevention)
     */
    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        
        return $data;
    }

    /**
     * Validate email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Validate URL
     */
    public static function validateURL($url) {
        return filter_var($url, FILTER_VALIDATE_URL);
    }

    public static function validateHttpUrl($url) {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');

        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if (in_array($host, ['localhost', 'localhost.localdomain'], true)) {
            return false;
        }

        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            if ($ip === '0.0.0.0' || strpos($ip, '127.') === 0 || strpos($ip, '169.254.') === 0 || $ip === '::1') {
                return false;
            }
        }

        return true;
    }

    public static function encryptUrlValue($value) {
        $plain = (string) $value;
        $iv = random_bytes(16);
        $key = hash('sha256', APP_KEY, true);
        $cipher = openssl_encrypt($plain, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        if ($cipher === false) {
            return '';
        }

        $mac = hash_hmac('sha256', $iv . $cipher, $key, true);
        return self::base64UrlEncode($iv . $mac . $cipher);
    }

    public static function decryptUrlValue($token) {
        $payload = self::base64UrlDecode((string) $token);
        if ($payload === false || strlen($payload) <= 48) {
            return null;
        }

        $iv = substr($payload, 0, 16);
        $mac = substr($payload, 16, 32);
        $cipher = substr($payload, 48);
        $key = hash('sha256', APP_KEY, true);
        $expectedMac = hash_hmac('sha256', $iv . $cipher, $key, true);

        if (!hash_equals($expectedMac, $mac)) {
            return null;
        }

        $plain = openssl_decrypt($cipher, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return $plain === false ? null : $plain;
    }

    public static function encryptedQuery($name, $value) {
        return urlencode($name . '_token') . '=' . urlencode(self::encryptUrlValue($value));
    }

    public static function encryptUrlPayload($payload) {
        return self::encryptUrlValue(json_encode($payload));
    }

    public static function decryptUrlPayload($token) {
        $plain = self::decryptUrlValue($token);
        if ($plain === null) {
            return [];
        }

        $payload = json_decode($plain, true);
        return is_array($payload) ? $payload : [];
    }

    public static function encryptedPayloadQuery($name, $payload) {
        return urlencode($name . '_token') . '=' . urlencode(self::encryptUrlPayload($payload));
    }

    public static function routeToken($value) {
        return rawurlencode(self::encryptUrlValue($value));
    }

    public static function routeValue($value) {
        $decoded = rawurldecode((string) $value);
        $plain = self::decryptUrlValue($decoded);
        return $plain === null ? $decoded : $plain;
    }

    public static function routeInt($value) {
        return (int) self::routeValue($value);
    }

    public static function secureUrl($path, $query = []) {
        $payload = [
            'path' => self::normalizeInternalPath($path),
            'query' => is_array($query) ? $query : [],
        ];

        return APP_URL . '/n/' . self::routeToken(json_encode($payload));
    }

    public static function decryptSecureUrlToken($token) {
        $plain = self::routeValue($token);
        $payload = json_decode($plain, true);
        if (!is_array($payload)) {
            return null;
        }

        $path = self::normalizeInternalPath($payload['path'] ?? '');
        if ($path === '/' || strpos($path, '//') === 0) {
            return null;
        }

        return [
            'path' => $path,
            'query' => is_array($payload['query'] ?? null) ? $payload['query'] : [],
        ];
    }

    public static function currentInternalPath() {
        if (!empty($_SERVER['DECRYPTED_ROUTE_PATH'])) {
            return $_SERVER['DECRYPTED_ROUTE_PATH'];
        }

        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }

    private static function normalizeInternalPath($path) {
        $path = '/' . ltrim((string) $path, '/');
        return strtok($path, '?') ?: '/';
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current user ID
     */
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function getUserRole() {
        return $_SESSION['user_data']['role'] ?? 'User';
    }

    public static function isSuperAdmin() {
        return self::getUserRole() === 'Super Admin';
    }

    /**
     * Set session user
     */
    public static function setUserSession($userId, $userData = []) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_data'] = $userData;
        $_SESSION['last_activity'] = time();
    }

    /**
     * Clear session
     */
    public static function clearSession() {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Validate file upload
     */
    public static function validateFileUpload($file) {
        $errors = [];

        if ($file['size'] > MAX_UPLOAD_SIZE) {
            $errors[] = "File size exceeds limit";
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_UPLOAD_TYPES)) {
            $errors[] = "File type not allowed";
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed_mimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
        ];

        if (!in_array($mime, $allowed_mimes)) {
            $errors[] = "Invalid file MIME type";
        }

        return $errors;
    }

    /**
     * Generate random token
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }

    /**
     * Escape HTML for safe output
     */
    public static function escapeHTML($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data) {
        $data = strtr($data, '-_', '+/');
        $pad = strlen($data) % 4;
        if ($pad > 0) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return base64_decode($data, true);
    }
}
