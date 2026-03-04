<?php
// config.php - Configuration file
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resort_manager');

// Application Configuration
define('APP_NAME', 'Resort Manager');
define('APP_URL', 'http://localhost/Resort-Manager');
define('APP_VERSION', '1.0.0');

// Session Configuration
define('SESSION_TIMEOUT', 3600);

// Paths
define('ROOT_PATH', __DIR__);
define('CONTROLLERS_PATH', ROOT_PATH . '/app/controllers');
define('MODELS_PATH', ROOT_PATH . '/app/models');
define('VIEWS_PATH', ROOT_PATH . '/app/views');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

session_start();

require_once ROOT_PATH . '/app/Database.php';
require_once ROOT_PATH . '/app/helpers/Helper.php';

spl_autoload_register(function($class) {
    $path = ROOT_PATH . '/app/' . str_replace('\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . APP_URL . '/unauthorized.php');
        exit;
    }
}
?>