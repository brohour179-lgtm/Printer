<?php
/**
 * Base Controller Class
 * All controllers should extend this class
 */

class Controller {
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Load a view file
     */
    protected function view($viewName, $data = []) {
        $viewPath = __DIR__ . '/../app/views/' . $viewName . '.php';
        
        if (!file_exists($viewPath)) {
            error_log('View file not found: ' . $viewName);
            http_response_code(500);
            die('Service temporarily unavailable.');
        }

        // Extract data variables
        extract($data);

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        include __DIR__ . '/../app/views/layout.php';
    }

    /**
     * Redirect to another page
     */
    protected function redirect($path) {
        header('Location: ' . APP_URL . $path);
        exit();
    }

    /**
     * JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    /**
     * Get model
     */
    protected function model($modelName) {
        $modelPath = __DIR__ . '/../app/models/' . $modelName . '.php';
        
        if (!file_exists($modelPath)) {
            error_log('Model file not found: ' . $modelName);
            http_response_code(500);
            die('Service temporarily unavailable.');
        }

        require_once $modelPath;
        $this->db->connect();
        return new $modelName($this->db);
    }
}
