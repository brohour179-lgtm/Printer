<?php
/**
 * Authentication Controller
 * Handles user registration and login with security
 */

class AuthController extends Controller {
    public function registerDisabled() {
        $_SESSION['errors'] = ['Public registration is disabled. Please contact a Super Admin.'];
        $this->redirect('/login');
    }

    /**
     * Show registration form
     */
    public function register() {
        Middleware::requireLogout();
        
        $this->view('auth/register', [
            'title' => 'Register',
            'csrf_token' => Security::generateCSRFToken()
        ]);
    }

    /**
     * Handle registration
     */
    public function handleRegister() {
        Middleware::requireLogout();
        Middleware::verifyCSRFToken();
        
        // Get and sanitize input
        $email = Security::sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        $name = Security::sanitizeInput($_POST['name'] ?? '');

        // Validate inputs
        $errors = [];

        if (empty($email) || !Security::validateEmail($email)) {
            $errors[] = 'Invalid email address';
        }

        if (empty($password) || strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }

        if ($password !== $password_confirm) {
            $errors[] = 'Passwords do not match';
        }

        if (empty($name)) {
            $errors[] = 'Name is required';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/register');
        }

        // Check if email already exists
        $User = $this->model('User');
        if ($User->emailExists($email)) {
            $_SESSION['errors'] = ['Email already registered'];
            $this->redirect('/register');
        }

        // Create user
        if ($User->create($email, $password, $name)) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            $this->model('ActivityLog')->record('auth.register', 'Registered new user ' . $email);
            $this->redirect('/login');
        } else {
            $_SESSION['errors'] = ['Registration failed. Please try again.'];
            $this->redirect('/register');
        }
    }

    /**
     * Show login form
     */
    public function login() {
        Middleware::requireLogout();
        $captcha = $this->loginChallenge();
        
        $this->view('auth/login', [
            'title' => 'Login',
            'csrf_token' => Security::generateCSRFToken(),
            'captcha_required' => $captcha['required'],
            'captcha_question' => $captcha['question'],
        ]);
    }

    /**
     * Handle login
     */
    public function handleLogin() {
        Middleware::requireLogout();
        Middleware::rateLimit('login', 8, 300);
        Middleware::verifyCSRFToken();

        $email = Security::sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email !== '') {
            Middleware::rateLimit('login-email:' . strtolower($email), 12, 900);
        }

        if (!$this->verifyLoginChallenge()) {
            $this->recordFailedLogin($email, 'captcha_failed');
            $_SESSION['errors'] = ['Security challenge answer is incorrect.'];
            $this->redirect('/login');
        }

        if (empty($email) || empty($password)) {
            $this->recordFailedLogin($email, 'missing_credentials');
            $_SESSION['errors'] = ['Email and password are required'];
            $this->redirect('/login');
        }

        $User = $this->model('User');
        $user = $User->getByEmail($email);

        if (!$user || !Security::verifyPassword($password, $user['password'])) {
            $this->recordFailedLogin($email, 'bad_credentials');
            $_SESSION['errors'] = ['Invalid email or password'];
            $this->redirect('/login');
        }

        $_SESSION['login_failures'] = 0;
        unset($_SESSION['login_challenge']);

        $this->completeLogin($user);
    }

    private function completeLogin($user) {
        $this->model('ActivityLog')->record('auth.login', 'User logged in', (int) $user['id']);
        Security::setUserSession($user['id'], [
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role'] ?? 'User'
        ]);

        $_SESSION['success'] = 'Login successful!';
        $this->redirect('/dashboard');
    }

    /**
     * Logout user
     */
    public function logout() {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();
        $this->model('ActivityLog')->record('auth.logout', 'User logged out');
        Security::clearSession();
        $this->redirect('/login');
    }

    private function loginChallenge() {
        $required = (int) ($_SESSION['login_failures'] ?? 0) >= LOGIN_CHALLENGE_AFTER_FAILURES;
        if (!$required) {
            unset($_SESSION['login_challenge']);
            return ['required' => false, 'question' => ''];
        }

        if (empty($_SESSION['login_challenge'])) {
            $a = random_int(2, 9);
            $b = random_int(2, 9);
            $_SESSION['login_challenge'] = [
                'question' => $a . ' + ' . $b . ' = ?',
                'answer' => (string) ($a + $b),
            ];
        }

        return ['required' => true, 'question' => $_SESSION['login_challenge']['question']];
    }

    private function verifyLoginChallenge() {
        $challenge = $this->loginChallenge();
        if (!$challenge['required']) {
            return true;
        }

        return hash_equals((string) ($_SESSION['login_challenge']['answer'] ?? ''), trim((string) ($_POST['login_challenge_answer'] ?? '')));
    }

    private function recordFailedLogin($email, $reason) {
        $_SESSION['login_failures'] = (int) ($_SESSION['login_failures'] ?? 0) + 1;
        unset($_SESSION['login_challenge']);
        $failures = (int) $_SESSION['login_failures'];
        $this->model('ActivityLog')->record('auth.login_failed', 'Failed login for ' . $email . ' (' . $reason . ', session failures: ' . $failures . ')');
        if ($failures >= LOGIN_CHALLENGE_AFTER_FAILURES) {
            $this->model('ActivityLog')->record('security.login_abuse', 'Repeated failed login attempts for ' . $email . ' from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        }
    }
}
