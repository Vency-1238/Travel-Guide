<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration early so we can use it for CORS
require_once __DIR__ . '/../src/config.php';

// CORS: delegate Access-Control-Allow-Origin to the web server to avoid duplicate headers
// Only set allowed methods and headers here
header('Access-Control-Allow-Methods: ' . CORS_ALLOWED_METHODS);
header('Access-Control-Allow-Headers: ' . CORS_ALLOWED_HEADERS);

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        $relative_class = $class;
    } else {
        $relative_class = substr($class, $len);
    }
    
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Note: config already loaded above for CORS

// Import Core classes
use Core\Request;
use Core\Response;
use Core\Router;

// Import Controllers
use Controllers\AuthController;
use Controllers\PackageController;
use Controllers\BookingController;
use Controllers\AdminController;

try {
    // Initialize Request and Router
    $request = new Request();
    $router = new Router($request);
    
    // ============================================
    // Public Routes (No Authentication Required)
    // ============================================
    
    // Auth Routes
    $router->post('/api/auth/register', [AuthController::class, 'register']);
    $router->post('/api/auth/login', [AuthController::class, 'login']);
    $router->get('/api/auth/me', [AuthController::class, 'me']);
    
    // Package Routes (Public)
    $router->get('/api/packages', [PackageController::class, 'index']);
    $router->get('/api/packages/featured', [PackageController::class, 'featured']);
    $router->get('/api/packages/{id}', [PackageController::class, 'show']);
    
    // ============================================
    // Protected Routes (Authentication Required)
    // ============================================
    
    // Booking Routes (User)
    $router->post('/api/bookings', [BookingController::class, 'create']);
    $router->get('/api/bookings/my-bookings', [BookingController::class, 'myBookings']);
    $router->get('/api/bookings/{id}', [BookingController::class, 'show']);
    
    // ============================================
    // Admin Routes (Admin Authentication Required)
    // ============================================
    
    // Admin Dashboard Stats
    $router->get('/api/admin/stats', [AdminController::class, 'stats']);
    
    // Admin Package Management
    $router->post('/api/admin/packages', [AdminController::class, 'createPackage']);
    $router->put('/api/admin/packages/{id}', [AdminController::class, 'updatePackage']);
    $router->delete('/api/admin/packages/{id}', [AdminController::class, 'deletePackage']);
    
    // Admin Booking Management
    $router->get('/api/admin/bookings', [AdminController::class, 'getAllBookings']);
    $router->put('/api/admin/bookings/{id}/status', [AdminController::class, 'updateBookingStatus']);
    
    // Dispatch the router
    $router->dispatch();
    
} catch (Exception $e) {
    Response::serverError($e->getMessage());
}
