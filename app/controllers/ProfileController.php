<?php
/**
 * Profile Controller
 */

class ProfileController extends Controller {
    
    public function show() {
        Middleware::requireLogin();
        
        $userId = Security::getUserId();
        $User = $this->model('User');
        $user = $User->getById($userId);

        $this->view('profile/show', [
            'title' => 'Profile',
            'user' => $user,
            'csrf_token' => Security::generateCSRFToken()
        ]);
    }

    public function update() {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $userId = Security::getUserId();
        $name = Security::sanitizeInput($_POST['name'] ?? '');
        $email = Security::sanitizeInput($_POST['email'] ?? '');

        if (empty($name) || empty($email)) {
            $_SESSION['errors'] = ['All fields are required'];
            $this->redirect($this->safeReturnPath());
        }

        $User = $this->model('User');
        if ($User->update($userId, ['name' => $name, 'email' => $email])) {
            $_SESSION['success'] = 'Profile updated successfully';
            $_SESSION['user_data']['name'] = $name;
            $_SESSION['user_data']['email'] = $email;
            $this->model('ActivityLog')->record('profile.updated', 'Updated profile information');
        } else {
            $_SESSION['errors'] = ['Failed to update profile'];
        }

        $this->redirect($this->safeReturnPath());
    }

    private function safeReturnPath() {
        $returnUrl = trim($_POST['return_url'] ?? '/profile');
        $path = parse_url($returnUrl, PHP_URL_PATH) ?: '/profile';
        $basePath = parse_url(APP_URL, PHP_URL_PATH) ?: '';

        if ($basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        return $path[0] === '/' ? $path : '/profile';
    }
}
