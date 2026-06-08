<?php

class QueueController extends Controller {
    private function jobModel() {
        require_once __DIR__ . '/../models/PrintJob.php';
        return new PrintJob();
    }

    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    public function index() {
        Middleware::requireLogin();

        $filters = $this->filters();

        $this->view('queue/index', [
            'title' => 'Print Queue',
            'jobs' => $this->jobModel()->all($filters),
            'printers' => $this->printerModel()->all(),
            'filters' => $filters,
        ]);
    }

    public function filter() {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $filters = [
            'date_from' => trim($_POST['date_from'] ?? ''),
            'date_to' => trim($_POST['date_to'] ?? ''),
            'printer_id' => $this->decryptPostedValue('printer_id'),
            'status' => $this->decryptPostedValue('status'),
        ];

        $filters = array_filter($filters, function ($value) {
            return $value !== '';
        });

        $query = empty($filters) ? '' : '?' . Security::encryptedPayloadQuery('state', $filters);
        $this->redirect('/queue' . $query);
    }

    public function action($id) {
        Middleware::requireLogin();
        if (!Security::verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['errors'] = ['Invalid form token. Please try again.'];
            $this->redirect('/queue');
        }

        $action = $_POST['queue_action'] ?? '';
        $map = [
            'pause' => 'Paused',
            'resume' => 'Processing',
            'cancel' => 'Canceled',
            'reprint' => 'Reprinted',
        ];

        $jobId = Security::routeInt($id);
        if (!isset($map[$action]) || !$this->jobModel()->updateStatus($jobId, $map[$action])) {
            $_SESSION['errors'] = ['Queue action could not be completed.'];
        } else {
            $_SESSION['success'] = 'Queue action completed.';
            $this->model('ActivityLog')->record('queue.' . $action, 'Changed print job #' . $jobId . ' to ' . $map[$action]);
        }

        $this->redirect('/queue');
    }

    private function filters() {
        $state = !empty($_GET['state_token']) ? Security::decryptUrlPayload($_GET['state_token']) : [];
        return [
            'status' => Security::sanitizeInput($state['status'] ?? ($_GET['status'] ?? '')),
            'printer_id' => Security::sanitizeInput($state['printer_id'] ?? ($_GET['printer_id'] ?? '')),
            'date_from' => Security::sanitizeInput($state['date_from'] ?? ($_GET['date_from'] ?? '')),
            'date_to' => Security::sanitizeInput($state['date_to'] ?? ($_GET['date_to'] ?? '')),
        ];
    }

    private function decryptPostedValue($name) {
        $token = $_POST[$name] ?? '';
        $value = $token === '' ? '' : Security::decryptUrlValue($token);
        return $value === null ? '' : Security::sanitizeInput($value);
    }
}
