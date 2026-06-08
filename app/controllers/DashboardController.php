<?php
/**
 * Dashboard Controller
 */

class DashboardController extends Controller {
    
    public function index() {
        Middleware::requireLogin();
        
        $userId = Security::getUserId();
        $User = $this->model('User');
        $user = $User->getById($userId);
        require_once __DIR__ . '/../models/Printer.php';
        require_once __DIR__ . '/../models/PrintJob.php';
        $printerModel = new Printer();
        $printers = $printerModel->all();

        $this->view('dashboard', [
            'title' => 'Dashboard',
            'user' => $user,
            'printers' => $printers,
            'printerCounts' => $printerModel->statusCounts(),
            'printSummary' => (new PrintJob())->summary(),
        ]);
    }
}
