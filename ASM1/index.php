<?php
/**
 * ASM1 Admin Panel - Front Controller / Router
 */

// Base URL: adjust if needed
define('BASE_URL', '/web108/ASM1');

// Start session (only once)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload config
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';

// Load controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CustomerController.php';

// --- Router ---
$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? '';

// Public routes (no auth needed)
if ($page === 'login') {
    $auth = new AuthController();
    if ($action === 'do_login') {
        $auth->login();
    } else {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }
        $auth->login();
    }
    exit;
}

if ($page === 'logout') {
    $auth = new AuthController();
    $auth->logout();
    exit;
}

// Protected routes
checkLogin();

switch ($page) {
    // ---- Dashboard ----
    case 'dashboard':
    default:
        require_once __DIR__ . '/views/dashboard.php';
        break;

    // ---- Products ----
    case 'products':
        $ctrl = new ProductController();
        switch ($action) {
            case 'product_form':
                $ctrl->form();
                break;
            case 'product_save':
                $ctrl->save();
                break;
            case 'product_delete':
                $ctrl->delete();
                break;
            default:
                $ctrl->index();
        }
        break;

    // ---- Customers ----
    case 'customers':
        $ctrl = new CustomerController();
        switch ($action) {
            case 'customer_form':
                $ctrl->form();
                break;
            case 'customer_save':
                $ctrl->save();
                break;
            case 'customer_delete':
                $ctrl->delete();
                break;
            default:
                $ctrl->index();
        }
        break;
}
