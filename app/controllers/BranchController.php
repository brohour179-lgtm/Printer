<?php
/**
 * Branch Controller
 */

class BranchController extends Controller {
    private function branchModel() {
        require_once __DIR__ . '/../models/Branch.php';
        return new Branch();
    }

    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    public function index() {
        Middleware::requireLogin();

        $branches = $this->branchModel()->all();
        $printerModel = $this->printerModel();

        $this->view('branch/index', [
            'title' => 'Branches',
            'branches' => $branches,
            'printerCounts' => $this->printerCounts($branches, $printerModel),
            'blankBranch' => $this->blankBranch(),
        ]);
    }

    public function store() {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $model = $this->branchModel();
        $branch = $model->normalizeBranch($this->branchFromPost());
        $errors = $model->validateBranch($branch);

        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $errors], 422);
            }
            $_SESSION['errors'] = $errors;
            $this->redirect('/branches');
        }

        $result = $model->create($branch);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Branch added successfully.';
            $this->model('ActivityLog')->record('branch.created', 'Created branch ' . $branch['code']);
            if ($this->isAjaxRequest()) {
                $this->json(['success' => true, 'redirect' => APP_URL . '/branches']);
            }
        } else {
            $_SESSION['errors'] = [$result['error'] ?? 'Branch could not be added. Please check the code and try again.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 422);
            }
        }
        $this->redirect('/branches');
    }

    public function update($code) {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $originalCode = strtoupper(trim($_POST['original_code'] ?? Security::routeValue($code)));
        $model = $this->branchModel();
        $branch = $model->normalizeBranch($this->branchFromPost());
        $errors = $model->validateBranch($branch, $originalCode);

        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $errors], 422);
            }
            $_SESSION['errors'] = $errors;
            $this->redirect('/branches');
        }

        $result = $model->update($originalCode, $branch);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Branch updated successfully.';
            $this->model('ActivityLog')->record('branch.updated', 'Updated branch ' . $originalCode . ' to ' . $branch['code']);
            if ($this->isAjaxRequest()) {
                $this->json(['success' => true, 'redirect' => APP_URL . '/branches']);
            }
        } else {
            $_SESSION['errors'] = [$result['error'] ?? 'Branch could not be updated. It may no longer exist.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 422);
            }
        }
        $this->redirect('/branches');
    }

    public function delete($code) {
        Middleware::requireLogin();
        Middleware::requireOperator();
        $this->verifyPostToken();

        $code = strtoupper(trim(Security::routeValue($code)));
        if ($this->printerModel()->countByBranch($code) > 0) {
            $_SESSION['errors'] = ['This branch is related to printers. Move or delete those printers first.'];
            $this->redirect('/branches');
        }

        $result = $this->branchModel()->delete($code);
        if ($result['success'] ?? false) {
            $_SESSION['success'] = 'Branch deleted successfully.';
            $this->model('ActivityLog')->record('branch.deleted', 'Deleted branch ' . $code);
        } else {
            $_SESSION['errors'] = [$result['error'] ?? 'Branch not found.'];
        }

        $this->redirect('/branches');
    }

    private function printerCounts($branches, $printerModel) {
        $counts = [];
        foreach ($branches as $branch) {
            $counts[$branch['code']] = $printerModel->countByBranch($branch['code']);
        }

        return $counts;
    }

    private function branchFromPost() {
        return [
            'code' => $_POST['code'] ?? '',
            'name' => $_POST['name'] ?? '',
            'location' => $_POST['location'] ?? '',
            'remark' => $_POST['remark'] ?? '',
        ];
    }

    private function blankBranch() {
        return [
            'code' => '',
            'name' => '',
            'location' => '',
            'remark' => '',
        ];
    }

    private function verifyPostToken() {
        if (!Security::verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['errors'] = ['Invalid form token. Please try again.'];
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'errors' => $_SESSION['errors']], 419);
            }
            $this->redirect('/branches');
        }
    }

    private function isAjaxRequest() {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }
}
