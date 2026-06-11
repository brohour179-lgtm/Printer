<?php
/**
 * Bootstrap and Routes
 */

// Keep local sessions inside the project so WAMP temp permissions do not break pages.
$sessionPath = __DIR__ . '/../storage/sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0755, true);
}
session_save_path($sessionPath);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/config.php';



// Include core classes
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Middleware.php';

// Add security headers
Middleware::addSecurityHeaders();
Middleware::rateLimit('global:' . ($_SERVER['REQUEST_METHOD'] ?? 'GET'), 240, 60);

// Initialize router
$router = new Router();

// Define routes
$router->get('/', 'AuthController@login');
$router->get('/register', 'AuthController@registerDisabled');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@handleLogin');
$router->post('/logout', 'AuthController@logout');
$router->get('/dashboard', 'DashboardController@index');
$router->get('/monitor', 'MonitorController@index');
$router->post('/printer/ping/{id}', 'MonitorController@ping');
$router->post('/printer/ping-all', 'MonitorController@pingAll');
$router->post('/printer/ping-selected', 'MonitorController@pingSelected');
$router->get('/printer/preview/{id}', 'MonitorController@preview');
$router->get('/queue', 'QueueController@index');
$router->post('/queue/filter', 'QueueController@filter');
$router->post('/queue/job/{id}', 'QueueController@action');
$router->get('/reports', 'ReportController@index');
$router->post('/reports/filter', 'ReportController@filter');
$router->get('/reports/export', 'ReportController@export');
$router->get('/branches', 'BranchController@index');
$router->post('/branch/new', 'BranchController@store');
$router->post('/branch/edit/{code}', 'BranchController@update');
$router->post('/branch/delete/{code}', 'BranchController@delete');
$router->get('/printers', 'PrinterController@index');
$router->post('/printers/filter', 'PrinterController@filterAll');
$router->get('/printer/export', 'PrinterController@export');
$router->get('/printer/new', 'PrinterController@create');
$router->post('/printer/new', 'PrinterController@store');
$router->get('/printer/edit/{code}', 'PrinterController@edit');
$router->post('/printer/edit/{code}', 'PrinterController@update');
$router->get('/printer/attachment/{id}', 'PrinterController@attachment');
$router->post('/printer/delete/{code}', 'PrinterController@delete');
$router->get('/printer/import', 'PrinterController@import');
$router->post('/printer/import', 'PrinterController@handleImport');
$router->get('/printer/ho', 'PrinterController@ho');
$router->post('/printer/ho/filter', 'PrinterController@filterHo');
$router->get('/printer/branch', 'PrinterController@branch');
$router->post('/printer/branch/filter', 'PrinterController@filterBranch');
$router->get('/profile', 'ProfileController@show');
$router->post('/profile/update', 'ProfileController@update');
$router->get('/admin/users', 'AdminController@usersIndex');
$router->post('/admin/users', 'AdminController@storeUser');
$router->post('/admin/users/{id}/role', 'AdminController@updateUser');
$router->get('/admin/logs', 'AdminController@logsIndex');
$router->post('/admin/logs/filter', 'AdminController@filterLogs');
$router->get('/allowed-ip', 'AllowedIpController@index');
$router->post('/allowed-ip/store', 'AllowedIpController@store');
$router->post('/allowed-ip/toggle/{id}', 'AllowedIpController@toggle');
$router->post('/allowed-ip/delete/{id}', 'AllowedIpController@destroy');
// Dispatch request
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
