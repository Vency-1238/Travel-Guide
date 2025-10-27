<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'travel_guide_db');
define('DB_USER', 'root');
define('DB_PASS', 'Vency12*');
define('DB_CHARSET', 'utf8mb4');

// JWT Configuration
define('JWT_SECRET', 'your-secret-key-change-this-in-production-12345');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 86400); // 24 hours in seconds

// Application Configuration
define('APP_URL', 'http://localhost/travel-guide');
define('UPLOAD_DIR', __DIR__ . '/../public/assets/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);

// CORS Configuration
define('CORS_ALLOWED_ORIGINS', '*');
define('CORS_ALLOWED_METHODS', 'GET, POST, PUT, DELETE, OPTIONS');
define('CORS_ALLOWED_HEADERS', 'Content-Type, Authorization');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// PDO helper: returns a singleton PDO instance using the config above
function getPDO()
{
	static $pdo = null;

	if ($pdo !== null) {
		return $pdo;
	}

	$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
	$options = [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	];

	try {
		$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
		return $pdo;
	} catch (PDOException $e) {
		// For API responses we send a JSON error and stop. In production, replace with logging.
		if (php_sapi_name() === 'cli') {
			// CLI friendly error
			fwrite(STDERR, "Database connection failed: " . $e->getMessage() . PHP_EOL);
		} else {
			http_response_code(500);
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'error',
				'message' => 'Database connection failed: ' . $e->getMessage()
			]);
		}
		exit;
	}
}
