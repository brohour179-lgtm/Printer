<?php

class AdminController extends Controller {
    private function users() {
        return $this->model('User');
    }

    private function logs() {
        return $this->model('ActivityLog');
    }

    public function usersIndex() {
        Middleware::requireSuperAdmin();

        $User = $this->users();
        $this->view('admin/users', [
            'title' => 'User Management',
            'users' => $User->all(),
            'roles' => $User->roles(),
            'csrf_token' => Security::generateCSRFToken(),
        ]);
    }

    public function storeUser() {
        Middleware::requireSuperAdmin();
        Middleware::verifyCSRFToken();

        $User = $this->users();
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => trim($_POST['role'] ?? 'User'),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
        ];

        $errors = $User->validateAdminCreate($data);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/admin/users');
        }

        if ($User->create($data['email'], $data['password'], $data['name'], $data['role'])) {
            $_SESSION['success'] = 'User created successfully.';
            $this->logs()->record('user.created', 'Created user ' . $data['email'] . ' as ' . $data['role']);
        } else {
            $_SESSION['errors'] = ['User could not be created.'];
        }

        $this->redirect('/admin/users');
    }

    public function updateUser($id) {
        Middleware::requireSuperAdmin();
        Middleware::verifyCSRFToken();

        $id = Security::routeInt($id);
        $User = $this->users();
        $target = $User->getById($id);
        if (!$target) {
            $_SESSION['errors'] = ['User not found.'];
            $this->redirect('/admin/users');
        }

        $role = $User->normalizeRole($_POST['role'] ?? 'User');
        if ($id === (int) Security::getUserId() && $role !== 'Super Admin') {
            $_SESSION['errors'] = ['You cannot remove your own Super Admin permission.'];
            $this->redirect('/admin/users');
        }

        if ($User->update($id, ['role' => $role])) {
            $_SESSION['success'] = 'User permission updated.';
            $this->logs()->record('user.role_updated', 'Changed ' . $target['email'] . ' role to ' . $role);
        } else {
            $_SESSION['errors'] = ['User permission could not be updated.'];
        }

        $this->redirect('/admin/users');
    }

    public function logsIndex() {
        Middleware::requireSuperAdmin();

        $state = $this->encryptedState();
        $searchTerm = Security::sanitizeInput($state['q'] ?? ($_GET['q'] ?? ''));
        $result = $this->logs()->paginated($searchTerm, $state['page'] ?? ($_GET['page'] ?? 1), 14);

        $this->view('admin/logs', [
            'title' => 'Activity Logs',
            'logs' => $result['items'],
            'totalLogs' => $result['total'],
            'currentPage' => $result['page'],
            'totalPages' => $result['pages'],
            'perPage' => $result['perPage'],
            'searchTerm' => $searchTerm,
        ]);
    }

    public function filterLogs() {
        Middleware::requireSuperAdmin();
        Middleware::verifyCSRFToken();

        $state = [];
        $q = trim($_POST['q'] ?? '');
        if ($q !== '') {
            $state['q'] = $q;
        }

        $query = empty($state) ? '' : '?' . Security::encryptedPayloadQuery('state', $state);
        $this->redirect('/admin/logs' . $query);
    }

    private function encryptedState() {
        return !empty($_GET['state_token']) ? Security::decryptUrlPayload($_GET['state_token']) : [];
    }
}
