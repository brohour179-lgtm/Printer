<?php
/**
 * Router Class
 * Handles URL routing and controller/method dispatching
 */

class Router {
    private $routes = [];
    private $currentRoute;

    /**
     * Define a GET route
     */
    public function get($path, $controller) {
        $this->routes['GET'][$path] = $controller;
    }

    /**
     * Define a POST route
     */
    public function post($path, $controller) {
        $this->routes['POST'][$path] = $controller;
    }

    /**
     * Dispatch the request
     */
    public function dispatch($requestUri, $requestMethod = null) {
        $requestMethod = $requestMethod ?? $_SERVER['REQUEST_METHOD'];
        $path = parse_url($requestUri, PHP_URL_PATH);
        
        // Remove base path from installs like /Myproject/public.
        $basePath = parse_url(APP_URL, PHP_URL_PATH) ?: '';
        if ($basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        
        $path = $path ?: '/';

        if ($requestMethod === 'GET' && preg_match('#^/n/([^/]+)$#', $path, $secureMatch)) {
            $secureRoute = Security::decryptSecureUrlToken($secureMatch[1]);
            if ($secureRoute !== null) {
                $path = $secureRoute['path'];
                $_GET = array_merge($_GET, $secureRoute['query']);
                $_SERVER['DECRYPTED_ROUTE_PATH'] = $path;
            }
        }

        // Check if route exists
        if (isset($this->routes[$requestMethod][$path])) {
            $this->currentRoute = $this->routes[$requestMethod][$path];
            return $this->executeController($this->currentRoute);
        }

        // Try to match dynamic routes
        foreach ($this->routes[$requestMethod] ?? [] as $pattern => $controller) {
            if ($this->matchDynamicRoute($pattern, $path, $matches)) {
                $this->currentRoute = $controller;
                return $this->executeController($controller, $matches);
            }
        }

        // 404 - Not Found
        http_response_code(404);
        echo "404 - Page Not Found";
        return false;
    }

    /**
     * Match dynamic routes with parameters
     */
    private function matchDynamicRoute($pattern, $path, &$matches) {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';
        
        if (!preg_match($pattern, $path, $matches)) {
            return false;
        }

        $matches = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        return true;
    }

    /**
     * Execute controller method
     */
    private function executeController($controller, $params = []) {
        list($controllerName, $methodName) = explode('@', $controller);
        
        $controllerPath = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
        
        if (!file_exists($controllerPath)) {
            http_response_code(404);
            echo "404 - Page Not Found";
            return false;
        }

        require_once $controllerPath;
        
        $controllerClass = new $controllerName();
        
        if (!method_exists($controllerClass, $methodName)) {
            http_response_code(404);
            echo "404 - Page Not Found";
            return false;
        }

        call_user_func_array([$controllerClass, $methodName], $params);
        return true;
    }
}
