<?php
/**
 * Database Configuration and Connection Management
 * Property Bazzar Platform
 */

// Database configuration constants
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'property_bazzar');

// Application constants
define('UPLOAD_PATH', __DIR__ . '/../assets/images/uploads/');
define('VALUATION_PATH', __DIR__ . '/../assets/images/uploads/valuations/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB for images
define('MAX_PDF_SIZE', 10 * 1024 * 1024); // 10MB for PDFs
define('ITEMS_PER_PAGE', 12);
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// Timezone configuration
date_default_timezone_set('UTC');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

/**
 * Get database connection using MySQLi
 * 
 * @return mysqli Database connection object
 * @throws Exception if connection fails
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        // Create connection
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            logError('Database', 'Connection failed: ' . $conn->connect_error);
            throw new Exception('Database connection failed. Please try again later.');
        }
        
        // Set charset to utf8mb4 for full Unicode support
        if (!$conn->set_charset('utf8mb4')) {
            logError('Database', 'Error setting charset: ' . $conn->error);
            throw new Exception('Database configuration error.');
        }
    }
    
    return $conn;
}

/**
 * Close database connection
 * 
 * @param mysqli $conn Database connection to close
 * @return void
 */
function closeDBConnection($conn) {
    if ($conn && $conn instanceof mysqli) {
        $conn->close();
    }
}

/**
 * Execute a prepared statement with error handling
 * 
 * @param mysqli $conn Database connection
 * @param string $sql SQL query with placeholders
 * @param string $types Parameter types (e.g., 'ssi' for string, string, int)
 * @param array $params Parameters to bind
 * @return mysqli_stmt|false Prepared statement or false on failure
 */
function executePreparedStatement($conn, $sql, $types = '', $params = []) {
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        logError('Database', 'Prepare failed: ' . $conn->error, ['sql' => $sql]);
        return false;
    }
    
    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        logError('Database', 'Execute failed: ' . $stmt->error, ['sql' => $sql]);
        $stmt->close();
        return false;
    }
    
    return $stmt;
}

/**
 * Log error to file
 * 
 * @param string $context Error context (e.g., 'Database', 'Auth')
 * @param string $message Error message
 * @param array $data Additional data to log
 * @return void
 */
function logError($context, $message, $data = []) {
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'context' => $context,
        'message' => $message,
        'data' => $data,
        'user_id' => $_SESSION['user_id'] ?? null,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    error_log(json_encode($logEntry) . PHP_EOL, 3, $logDir . '/app.log');
}

/**
 * Create upload directories if they don't exist
 */
function ensureUploadDirectories() {
    $directories = [
        UPLOAD_PATH,
        UPLOAD_PATH . 'profiles/',
        VALUATION_PATH
    ];
    
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

// Ensure upload directories exist
ensureUploadDirectories();
