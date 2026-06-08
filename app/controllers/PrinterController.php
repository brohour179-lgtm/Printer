<?php
/**
 * Printer Controller
 */

class PrinterController extends Controller {
    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    private function branchModel() {
        require_once __DIR__ . '/../models/Branch.php';
        return new Branch();
    }

    private function attachmentModel() {
        require_once __DIR__ . '/../models/PrinterAttachment.php';
        return new PrinterAttachment();
    }

    public function index() {
        Middleware::requireLogin();
        $state = $this->encryptedState();
        $searchTerm = Security::sanitizeInput($state['q'] ?? ($_GET['q'] ?? ''));
        $result = $this->paginatePrinters($this->searchPrinters($this->printerModel()->all(), $searchTerm), $state['page'] ?? null);

        $this->view('printer/index', [
            'title' => 'Printers',
            'printerType' => 'All',
            'branchName' => BRANCH_NAME,
            'description' => 'All HO and branch printers in one list.',
            'printers' => $result['items'],
            'totalPrinters' => $result['total'],
            'onlinePrinters' => $result['online'],
            'issuePrinters' => $result['issue'],
            'activePrintPrinters' => $result['activePrint'],
            'currentPage' => $result['page'],
            'totalPages' => $result['pages'],
            'perPage' => $result['perPage'],
            'branches' => $this->branchModel()->all(),
            'selectedBranch' => null,
            'searchTerm' => $searchTerm,
            'allPrinters' => $this->printerModel()->all(),
        ]);
    }

    public function ho() {
        Middleware::requireLogin();
        $state = $this->encryptedState();
        $searchTerm = Security::sanitizeInput($state['q'] ?? ($_GET['q'] ?? ''));
        $printers = $this->filterPrinters($this->printerModel()->all(), 'HO');
        $result = $this->paginatePrinters($this->searchPrinters($printers, $searchTerm), $state['page'] ?? null);

        $this->view('printer/index', [
            'title' => 'HO Printer',
            'printerType' => 'HO',
            'branchName' => BRANCH_NAME,
            'description' => 'Print jobs routed to the head office printer queue.',
            'printers' => $result['items'],
            'totalPrinters' => $result['total'],
            'onlinePrinters' => $result['online'],
            'issuePrinters' => $result['issue'],
            'activePrintPrinters' => $result['activePrint'],
            'currentPage' => $result['page'],
            'totalPages' => $result['pages'],
            'perPage' => $result['perPage'],
            'branches' => $this->branchModel()->all(),
            'selectedBranch' => null,
            'searchTerm' => $searchTerm,
            'allPrinters' => $this->printerModel()->all(),
        ]);
    }

    public function branch() {
        Middleware::requireLogin();

        $state = $this->encryptedState();
        $selectedBranch = Security::sanitizeInput($state['branch'] ?? $this->encryptedQueryValue('branch'));
        $searchTerm = Security::sanitizeInput($state['q'] ?? ($_GET['q'] ?? ''));
        $branchName = $selectedBranch ? $this->getBranchName($selectedBranch) : 'All Branches';
        $allPrinters = $this->printerModel()->all();
        $printers = $selectedBranch ? $this->filterBranchPrinters($allPrinters, $selectedBranch) : $this->filterPrinters($allPrinters, 'Branch');
        $result = $this->paginatePrinters($this->searchPrinters($printers, $searchTerm), $state['page'] ?? null);

        $this->view('printer/index', [
            'title' => $branchName . ' Printers',
            'printerType' => 'Branch',
            'branchName' => $branchName,
            'description' => 'Print jobs routed to the selected branch printer queue.',
            'printers' => $result['items'],
            'totalPrinters' => $result['total'],
            'onlinePrinters' => $result['online'],
            'issuePrinters' => $result['issue'],
            'activePrintPrinters' => $result['activePrint'],
            'currentPage' => $result['page'],
            'totalPages' => $result['pages'],
            'perPage' => $result['perPage'],
            'branches' => $this->branchModel()->all(),
            'selectedBranch' => $selectedBranch,
            'searchTerm' => $searchTerm,
            'allPrinters' => $allPrinters,
        ]);
    }

    public function export() {
        Middleware::requireLogin();

        $state = $this->encryptedState();
        $searchTerm = Security::sanitizeInput($state['q'] ?? ($_GET['q'] ?? ''));
        $type = Security::sanitizeInput($state['type'] ?? ($_GET['type'] ?? ''));
        $selectedBranch = Security::sanitizeInput($state['branch'] ?? $this->encryptedQueryValue('branch'));
        $printers = $this->printerModel()->all();

        if ($type === 'HO') {
            $printers = $this->filterPrinters($printers, 'HO');
        } elseif ($type === 'Branch') {
            $printers = $selectedBranch ? $this->filterBranchPrinters($printers, $selectedBranch) : $this->filterPrinters($printers, 'Branch');
        }

        $printers = $this->searchPrinters($printers, $searchTerm);
        $fileName = 'printers-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['code', 'name', 'type', 'branch_code', 'branch_name', 'location', 'ip', 'status', 'print_active', 'model', 'driver_info', 'monitor_url', 'toner_level', 'current_paper_count', 'web_portal_ok', 'last_ping_at']);

        foreach ($printers as $printer) {
            fputcsv($output, [
                $printer['code'],
                $printer['name'],
                $printer['type'],
                $printer['branch_code'],
                $printer['branch_name'],
                $printer['location'],
                $printer['ip'],
                $printer['status'],
                !empty($printer['is_print_active']) ? 'Active' : 'Inactive',
                $printer['model'] ?? '',
                $printer['driver_info'] ?? '',
                $printer['monitor_url'] ?? '',
                $printer['toner_level'] ?? '',
                $printer['current_paper_count'] ?? '',
                !empty($printer['is_web_portal_ok']) ? 'Yes' : 'No',
                $printer['last_ping_at'] ?? '',
            ]);
        }

        fclose($output);
        exit();
    }

    public function create() {
        Middleware::requireLogin();
        Middleware::requireOperator();

        $this->view('printer/form', [
            'title' => 'Add Printer',
            'mode' => 'create',
            'printer' => $this->blankPrinter(),
            'branches' => $this->branchModel()->all(),
            'attachments' => [],
            'errors' => [],
        ]);
    }

    public function store() {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $model = $this->printerModel();
        $printer = $model->normalizePrinter($this->printerFromPost());
        $errors = $model->validatePrinter($printer);

        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $errors], 422);
            }
            $this->view('printer/form', [
                'title' => 'Add Printer',
                'mode' => 'create',
                'printer' => $printer,
                'branches' => $this->branchModel()->all(),
                'attachments' => [],
                'errors' => $errors,
            ]);
            return;
        }

        $result = $model->create($printer);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Printer added successfully.';
            $this->model('ActivityLog')->record('printer.created', 'Created printer ' . $printer['code']);
            $redirectUrl = $this->returnUrl('/printers');
            if ($this->isAjaxRequest()) {
                $this->json(['success' => true, 'redirect' => $redirectUrl]);
            }
        } else {
            $_SESSION['errors'] = $result['errors'] ?? ['Printer could not be added. Please check the code and try again.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 422);
            }
        }
        $this->redirectToReturnUrl('/printers');
    }

    public function filterAll() {
        $this->redirectEncryptedPrinterState('/printers');
    }

    public function filterHo() {
        $this->redirectEncryptedPrinterState('/printer/ho');
    }

    public function filterBranch() {
        $branch = $this->decryptPostedValue('branch');
        $state = [];
        if ($branch !== '') {
            $state['branch'] = $branch;
        }
        $q = trim($_POST['q'] ?? '');
        if ($q !== '') {
            $state['q'] = $q;
        }
        $query = empty($state) ? '' : '?' . Security::encryptedPayloadQuery('state', $state);
        $this->redirect('/printer/branch' . $query);
    }

    public function edit($code) {
        Middleware::requireLogin();
        Middleware::requireOperator();

        $code = Security::routeValue($code);
        $printer = $this->printerModel()->find($code);
        if (!$printer) {
            $_SESSION['errors'] = ['Printer not found.'];
            $this->redirect('/printers');
        }

        $this->view('printer/form', [
            'title' => 'Edit Printer',
            'mode' => 'edit',
            'printer' => $printer,
            'originalCode' => $printer['code'],
            'branches' => $this->branchModel()->all(),
            'attachments' => $this->attachmentModel()->getByPrinterId($printer['id']),
            'errors' => [],
        ]);
    }

    public function update($code) {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $originalCode = trim($_POST['original_code'] ?? Security::routeValue($code));
        $model = $this->printerModel();
        $existingPrinter = $model->find($originalCode);
        if (!$existingPrinter) {
            $_SESSION['errors'] = ['Printer not found.'];
            $this->redirect('/printers');
        }

        $attachmentResult = $this->handleAttachmentAction($existingPrinter);
        if ($attachmentResult !== null) {
            if ($attachmentResult['success'] ?? false) {
                $_SESSION['success'] = $attachmentResult['message'];
            } else {
                $_SESSION['errors'] = $attachmentResult['errors'] ?? [$attachmentResult['error'] ?? 'Attachment action failed.'];
            }
            $this->redirect('/printer/edit/' . urlencode($originalCode));
        }

        $printer = $model->normalizePrinter($this->printerFromPost());
        $errors = $model->validatePrinter($printer, $originalCode);

        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $errors], 422);
            }
            $this->view('printer/form', [
                'title' => 'Edit Printer',
                'mode' => 'edit',
                'printer' => $printer,
                'originalCode' => $originalCode,
                'branches' => $this->branchModel()->all(),
                'attachments' => $this->attachmentModel()->getByPrinterId($existingPrinter['id']),
                'errors' => $errors,
            ]);
            return;
        }

        $result = $model->update($originalCode, $printer);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Printer updated successfully.';
            $this->model('ActivityLog')->record('printer.updated', 'Updated printer ' . $originalCode);
            $redirectUrl = $this->returnUrl('/printers');
            if ($this->isAjaxRequest()) {
                $this->json(['success' => true, 'redirect' => $redirectUrl]);
            }
        } else {
            $_SESSION['errors'] = $result['errors'] ?? [$result['error'] ?? 'Printer could not be updated. It may no longer exist.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 422);
            }
        }
        $this->redirectToReturnUrl('/printers');
    }

    public function delete($code) {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $code = Security::routeValue($code);
        $result = $this->printerModel()->delete($code);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Printer deleted successfully.';
            $this->model('ActivityLog')->record('printer.deleted', 'Deleted printer ' . $code);
        } else {
            $_SESSION['errors'] = ['Printer not found.'];
        }

        $this->redirectToReturnUrl('/printers');
    }

    public function attachment($id) {
        Middleware::requireLogin();

        $attachment = $this->attachmentModel()->getById(Security::routeInt($id));
        if (!$attachment) {
            http_response_code(404);
            echo 'Attachment not found';
            return;
        }

        $storageRoot = realpath(__DIR__ . '/../../storage');
        $filePath = $storageRoot ? realpath($storageRoot . '/' . $attachment['file_path']) : false;
        if (!$storageRoot || !$filePath || strpos($filePath, $storageRoot) !== 0 || !is_file($filePath)) {
            http_response_code(404);
            echo 'Attachment file not found';
            return;
        }

        header('Content-Type: ' . ($attachment['file_type'] ?: 'application/octet-stream'));
        header('Content-Length: ' . filesize($filePath));
        $downloadName = str_replace(['"', "\r", "\n"], '', basename($attachment['original_filename']));
        header('Content-Disposition: inline; filename="' . $downloadName . '"');
        readfile($filePath);
        exit();
    }

    public function import() {
        Middleware::requireLogin();
        Middleware::requireOperator();

        $this->view('printer/import', [
            'title' => 'Import Printers',
            'errors' => [],
        ]);
    }

    public function handleImport() {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $errors = [];
        if (empty($_FILES['printer_csv']) || $_FILES['printer_csv']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Please choose a CSV file to import.';
        } else {
            if ($_FILES['printer_csv']['size'] > MAX_UPLOAD_SIZE) {
                $errors[] = 'CSV file exceeds the maximum upload size.';
            }
            $ext = strtolower(pathinfo($_FILES['printer_csv']['name'], PATHINFO_EXTENSION));
            if ($ext !== 'csv') {
                $errors[] = 'Only CSV files are supported.';
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = $finfo ? finfo_file($finfo, $_FILES['printer_csv']['tmp_name']) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $allowedCsvMimes = ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'];
            if (!in_array($mimeType, $allowedCsvMimes, true)) {
                $errors[] = 'Uploaded file does not look like a CSV file.';
            }
        }

        if (!empty($errors)) {
            $this->view('printer/import', [
                'title' => 'Import Printers',
                'errors' => $errors,
            ]);
            return;
        }

        $result = $this->printerModel()->importCsv($_FILES['printer_csv']['tmp_name']);
        if (!empty($result['errors'])) {
            $_SESSION['errors'] = $result['errors'];
        }
        $_SESSION['success'] = $result['imported'] . ' printer row' . ($result['imported'] === 1 ? '' : 's') . ' imported.';
        $this->model('ActivityLog')->record('printer.imported', 'Imported ' . (int) $result['imported'] . ' printer rows');
        $this->redirect('/printers');
    }

    private function filterPrinters($printers, $type) {
        return array_values(array_filter($printers, function ($printer) use ($type) {
            return $printer['type'] === $type;
        }));
    }

    private function filterBranchPrinters($printers, $branchCode) {
        return array_values(array_filter($printers, function ($printer) use ($branchCode) {
            return $printer['type'] === 'Branch' && $printer['branch_code'] === $branchCode;
        }));
    }

    private function getBranchName($branchCode) {
        foreach ($this->branchModel()->all() as $branch) {
            if ($branch['code'] === $branchCode) {
                return $branch['name'];
            }
        }

        return 'Unknown Branch';
    }

    private function searchPrinters($printers, $searchTerm) {
        if ($searchTerm === '') {
            return $printers;
        }

        $needle = strtolower($searchTerm);

        return array_values(array_filter($printers, function ($printer) use ($needle) {
            $haystack = strtolower(implode(' ', [
                $printer['code'],
                $printer['name'],
                $printer['type'],
                $printer['branch_code'],
                $printer['branch_name'],
                $printer['location'],
                $printer['ip'],
                $printer['status'],
                $printer['model'] ?? '',
                $printer['driver_info'] ?? '',
                $printer['monitor_url'] ?? '',
                $printer['snmp_community'] ?? '',
                !empty($printer['is_print_active']) ? 'print active active' : 'print inactive disabled',
            ]));

            return strpos($haystack, $needle) !== false;
        }));
    }

    private function paginatePrinters($printers, $requestedPage = null) {
        $perPage = 5;
        $total = count($printers);
        $online = count(array_filter($printers, function ($printer) {
            return $printer['status'] === 'Online';
        }));
        $activePrint = count(array_filter($printers, function ($printer) {
            return !empty($printer['is_print_active']);
        }));
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) ($requestedPage ?? $_GET['page'] ?? 1), $pages));
        $offset = ($page - 1) * $perPage;

        return [
            'items' => array_slice($printers, $offset, $perPage),
            'total' => $total,
            'online' => $online,
            'issue' => $total - $online,
            'activePrint' => $activePrint,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
        ];
    }

    private function printerFromPost() {
        $printer = [
            'code' => trim($_POST['code'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'type' => trim($_POST['type'] ?? ''),
            'branch_code' => trim($_POST['branch_code'] ?? ''),
            'location' => trim($_POST['location'] ?? ''),
            'ip' => trim($_POST['ip'] ?? ''),
            'status' => trim($_POST['status'] ?? ''),
            'model' => trim($_POST['model'] ?? ''),
            'driver_info' => trim($_POST['driver_info'] ?? ''),
            'monitor_url' => trim($_POST['monitor_url'] ?? ''),
            'snmp_community' => trim($_POST['snmp_community'] ?? ''),
            'toner_level' => trim($_POST['toner_level'] ?? ''),
            'current_paper_count' => trim($_POST['current_paper_count'] ?? ''),
        ];

        if (array_key_exists('is_print_active', $_POST)) {
            $printer['is_print_active'] = (int) ($_POST['is_print_active'] === '1');
        }

        return $printer;
    }

    private function blankPrinter() {
        return [
            'code' => '',
            'name' => '',
            'type' => 'Branch',
            'branch_code' => '',
            'branch_name' => '',
            'location' => '',
            'ip' => '',
            'status' => 'Online',
            'is_print_active' => 1,
            'model' => '',
            'driver_info' => '',
            'monitor_url' => '',
            'snmp_community' => 'public',
            'toner_level' => '',
            'current_paper_count' => '',
            'is_web_portal_ok' => 0,
            'last_ping_at' => null,
        ];
    }

    private function handleAttachmentAction($printer) {
        $action = $_POST['action'] ?? '';
        if ($action === '') {
            return null;
        }

        $attachments = $this->attachmentModel();

        if ($action === 'upload_attachment') {
            $description = Security::sanitizeInput($_POST['attachment_description'] ?? '');
            $result = $attachments->upload($printer['id'], $_FILES['new_attachment'] ?? null, $description);
            if ($result['success'] ?? false) {
                return ['success' => true, 'message' => 'Attachment uploaded successfully.'];
            }
            return ['success' => false, 'errors' => $result['errors'] ?? ['Attachment could not be uploaded.']];
        }

        $attachmentId = (int) ($_POST['attachment_id'] ?? 0);
        if ($attachmentId <= 0) {
            return ['success' => false, 'errors' => ['Attachment was not selected.']];
        }

        $attachment = $attachments->getById($attachmentId);
        if (!$attachment || (int) $attachment['printer_id'] !== (int) $printer['id']) {
            return ['success' => false, 'errors' => ['Attachment does not belong to this printer.']];
        }

        if ($action === 'set_primary_attachment') {
            $result = $attachments->setPrimary($attachmentId);
            return ($result['success'] ?? false)
                ? ['success' => true, 'message' => 'Primary attachment updated.']
                : ['success' => false, 'errors' => [$result['error'] ?? 'Could not update primary attachment.']];
        }

        if ($action === 'delete_attachment') {
            $result = $attachments->delete($attachmentId);
            return ($result['success'] ?? false)
                ? ['success' => true, 'message' => 'Attachment deleted successfully.']
                : ['success' => false, 'errors' => [$result['error'] ?? 'Could not delete attachment.']];
        }

        return ['success' => false, 'errors' => ['Unknown attachment action.']];
    }

    private function verifyPostToken() {
        if (!Security::verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['errors'] = ['Invalid form token. Please try again.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 419);
            }
            $this->redirect('/printers');
        }
    }

    private function isAjaxRequest() {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }

    private function redirectToReturnUrl($fallbackPath) {
        header('Location: ' . $this->returnUrl($fallbackPath));
        exit();
    }

    private function returnUrl($fallbackPath) {
        $fallback = APP_URL . $fallbackPath;
        $returnUrl = trim($_POST['return_url'] ?? '');
        if ($returnUrl === '') {
            return $fallback;
        }

        $app = parse_url(APP_URL);
        $parsed = parse_url($returnUrl);
        if ($parsed === false) {
            return $fallback;
        }

        if (!empty($parsed['host'])) {
            $sameHost = strtolower($parsed['host']) === strtolower($app['host'] ?? '');
            $sameScheme = empty($parsed['scheme']) || strtolower($parsed['scheme']) === strtolower($app['scheme'] ?? 'http');
            if (!$sameHost || !$sameScheme) {
                return $fallback;
            }
        }

        $path = $parsed['path'] ?? '';
        if ($path === '' || strpos($path, '//') === 0) {
            return $fallback;
        }

        $basePath = rtrim($app['path'] ?? '', '/');
        if ($basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        if ($path[0] !== '/') {
            return $fallback;
        }

        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
        return APP_URL . $path . $query;
    }

    private function encryptedQueryValue($name) {
        $token = $_GET[$name . '_token'] ?? '';
        if ($token !== '') {
            $value = Security::decryptUrlValue($token);
            return $value === null ? '' : Security::sanitizeInput($value);
        }

        return Security::sanitizeInput($_GET[$name] ?? '');
    }

    private function encryptedState() {
        return !empty($_GET['state_token']) ? Security::decryptUrlPayload($_GET['state_token']) : [];
    }

    private function decryptPostedValue($name) {
        $token = $_POST[$name] ?? '';
        $value = $token === '' ? '' : Security::decryptUrlValue($token);
        return $value === null ? '' : Security::sanitizeInput($value);
    }

    private function redirectEncryptedPrinterState($path) {
        Middleware::requireLogin();
        Middleware::verifyCSRFToken();

        $state = [];
        $q = trim($_POST['q'] ?? '');
        if ($q !== '') {
            $state['q'] = $q;
        }

        $query = empty($state) ? '' : '?' . Security::encryptedPayloadQuery('state', $state);
        $this->redirect($path . $query);
    }
}
