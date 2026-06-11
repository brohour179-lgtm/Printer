<?php

class AllowedIpController extends Controller {
    private function ipModel() {
        require_once __DIR__ . '/../models/AllowedIp.php';
        return new AllowedIp();
    }

    public function index() {
        Middleware::requireLogin();

        $this->view('allowed-ip/index', [
            'title' => 'Allowed IP Manager',
            'ips' => $this->ipModel()->all(),
            'currentIp' => $this->getClientIp(),
        ]);
    }

    public function store() {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $ip = trim($_POST['ip_address'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $_SESSION['errors'] = ['Invalid IP address.'];
            $this->redirect('/allowed-ip');
        }

        if ($this->ipModel()->create($ip, $description)) {
            $_SESSION['success'] = 'Allowed IP added successfully.';
        } else {
            $_SESSION['errors'] = ['Could not add IP. Maybe it already exists.'];
        }

        $this->redirect('/allowed-ip');
    }

    public function toggle($id) {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $ipId = Security::routeInt($id);

        if ($this->ipModel()->toggle($ipId)) {
            $_SESSION['success'] = 'IP status updated.';
        } else {
            $_SESSION['errors'] = ['Could not update IP status.'];
        }

        $this->redirect('/allowed-ip');
    }

    public function destroy($id) {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $ipId = Security::routeInt($id);

        if ($this->ipModel()->delete($ipId)) {
            $_SESSION['success'] = 'Allowed IP deleted.';
        } else {
            $_SESSION['errors'] = ['Could not delete IP.'];
        }

        $this->redirect('/allowed-ip');
    }

    private function getClientIp() {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return trim($_SERVER['HTTP_CF_CONNECTING_IP']);
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }

        return $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    }
}