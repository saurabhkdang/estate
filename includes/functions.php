<?php
/**
 * Shared Utility Functions
 * Property Bazzar Platform
 */

// Include configuration files
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';

/**
 * Sanitize string input
 * 
 * @param string $input Input to sanitize
 * @return string Sanitized string
 */
function sanitizeString($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize email input
 * 
 * @param string $email Email to sanitize
 * @return string Sanitized email
 */
function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

/**
 * Validate email format
 * 
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (basic validation)
 * 
 * @param string $phone Phone number to validate
 * @return bool True if valid, false otherwise
 */
function validatePhone($phone) {
    // Remove spaces and dashes
    $phone = preg_replace('/[\s\-]/', '', $phone);
    // Check if it contains only digits and is between 10-15 characters
    return preg_match('/^\d{10,15}$/', $phone);
}

/**
 * Validate price (positive decimal number)
 * 
 * @param mixed $price Price to validate
 * @return bool True if valid, false otherwise
 */
function validatePrice($price) {
    return is_numeric($price) && $price > 0;
}

/**
 * Validate password complexity
 * Minimum 8 characters, at least one uppercase, one lowercase, and one number
 * 
 * @param string $password Password to validate
 * @return bool True if valid, false otherwise
 */
function validatePassword($password) {
    if (strlen($password) < 8) {
        return false;
    }
    
    // Check for at least one uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    // Check for at least one lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    
    // Check for at least one number
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    
    return true;
}

/**
 * Validate text input with maximum length
 * 
 * @param string $text Text to validate
 * @param int $maxLength Maximum allowed length
 * @param int $minLength Minimum allowed length (default 0)
 * @return bool True if valid, false otherwise
 */
function validateTextLength($text, $maxLength, $minLength = 0) {
    $length = strlen($text);
    return $length >= $minLength && $length <= $maxLength;
}

/**
 * Validate integer input
 * 
 * @param mixed $value Value to validate
 * @param int $min Minimum value (optional)
 * @param int $max Maximum value (optional)
 * @return bool True if valid, false otherwise
 */
function validateInteger($value, $min = null, $max = null) {
    if (!is_numeric($value) || (int)$value != $value) {
        return false;
    }
    
    $intValue = (int)$value;
    
    if ($min !== null && $intValue < $min) {
        return false;
    }
    
    if ($max !== null && $intValue > $max) {
        return false;
    }
    
    return true;
}

/**
 * Validate URL format
 * 
 * @param string $url URL to validate
 * @return bool True if valid, false otherwise
 */
function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Sanitize integer input
 * 
 * @param mixed $input Input to sanitize
 * @return int Sanitized integer
 */
function sanitizeInt($input) {
    return (int)filter_var($input, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitize float input
 * 
 * @param mixed $input Input to sanitize
 * @return float Sanitized float
 */
function sanitizeFloat($input) {
    return (float)filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
}

/**
 * Sanitize URL input
 * 
 * @param string $url URL to sanitize
 * @return string Sanitized URL
 */
function sanitizeUrl($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

/**
 * Get password strength score
 * 
 * @param string $password Password to check
 * @return array ['score' => int, 'strength' => string, 'feedback' => array]
 */
function getPasswordStrength($password) {
    $score = 0;
    $feedback = [];
    
    // Length checks
    if (strlen($password) >= 8) {
        $score++;
    } else {
        $feedback[] = 'Password should be at least 8 characters';
    }
    
    if (strlen($password) >= 12) {
        $score++;
    }
    
    // Character type checks
    if (preg_match('/[a-z]/', $password)) {
        $score++;
    } else {
        $feedback[] = 'Add lowercase letters';
    }
    
    if (preg_match('/[A-Z]/', $password)) {
        $score++;
    } else {
        $feedback[] = 'Add uppercase letters';
    }
    
    if (preg_match('/[0-9]/', $password)) {
        $score++;
    } else {
        $feedback[] = 'Add numbers';
    }
    
    if (preg_match('/[^a-zA-Z0-9]/', $password)) {
        $score++;
    }
    
    // Determine strength level
    if ($score <= 2) {
        $strength = 'weak';
    } elseif ($score <= 4) {
        $strength = 'medium';
    } else {
        $strength = 'strong';
    }
    
    return [
        'score' => $score,
        'strength' => $strength,
        'feedback' => $feedback
    ];
}

/**
 * Hash password securely
 * 
 * @param string $password Password to hash
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password against hash
 * 
 * @param string $password Plain text password
 * @param string $hash Hashed password
 * @return bool True if password matches, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Validate file upload
 * 
 * @param array $file File from $_FILES
 * @param array $allowedTypes Allowed MIME types
 * @param int $maxSize Maximum file size in bytes
 * @return array ['valid' => bool, 'error' => string|null]
 */
function validateFileUpload($file, $allowedTypes, $maxSize) {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['valid' => false, 'error' => 'No file uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'File upload error'];
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $maxSizeMB = $maxSize / (1024 * 1024);
        return ['valid' => false, 'error' => "File size exceeds {$maxSizeMB}MB limit"];
    }
    
    // Check MIME type using finfo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['valid' => false, 'error' => 'Invalid file type'];
    }
    
    return ['valid' => true, 'error' => null];
}

/**
 * Generate unique filename for uploads
 * 
 * @param string $originalName Original filename
 * @return string Unique filename
 */
function generateUniqueFilename($originalName) {
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $uniqueName = uniqid() . '_' . bin2hex(random_bytes(8));
    return $uniqueName . '.' . $extension;
}

/**
 * Redirect to a URL
 * 
 * @param string $url URL to redirect to
 * @return void
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Set flash message in session
 * 
 * @param string $type Message type (success, error, warning, info)
 * @param string $message Message text
 * @return void
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message from session
 * 
 * @return array|null Flash message or null
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Return JSON response
 * 
 * @param bool $success Success status
 * @param string $message Response message
 * @param mixed $data Additional data
 * @param array $errors Error details
 * @return void
 */
function jsonResponse($success, $message, $data = null, $errors = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'errors' => $errors
    ]);
    exit();
}

/**
 * Escape output for HTML display
 * 
 * @param string $string String to escape
 * @return string Escaped string
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format price for display
 * 
 * @param float $price Price to format
 * @param string $currency Currency symbol
 * @return string Formatted price
 */
function formatPrice($price, $currency = '₹') {
    return $currency . number_format($price, 2);
}

/**
 * Format date for display
 * 
 * @param string $date Date string
 * @param string $format Date format
 * @return string Formatted date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}

/**
 * Truncate text to specified length
 * 
 * @param string $text Text to truncate
 * @param int $length Maximum length
 * @param string $suffix Suffix to append
 * @return string Truncated text
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Check if request is POST
 * 
 * @return bool True if POST request, false otherwise
 */
function isPostRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request is GET
 * 
 * @return bool True if GET request, false otherwise
 */
function isGetRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Get POST data with sanitization
 * 
 * @param string $key POST key
 * @param mixed $default Default value if key not found
 * @return mixed Sanitized POST data
 */
function getPost($key, $default = null) {
    return isset($_POST[$key]) ? sanitizeString($_POST[$key]) : $default;
}

/**
 * Get GET data with sanitization
 * 
 * @param string $key GET key
 * @param mixed $default Default value if key not found
 * @return mixed Sanitized GET data
 */
function getGet($key, $default = null) {
    return isset($_GET[$key]) ? sanitizeString($_GET[$key]) : $default;
}

/**
 * Validate required fields
 * 
 * @param array $fields Fields to validate (key => value)
 * @return array Empty array if valid, array of errors otherwise
 */
function validateRequiredFields($fields) {
    $errors = [];
    
    foreach ($fields as $key => $value) {
        if (empty($value)) {
            $errors[$key] = ucfirst(str_replace('_', ' ', $key)) . ' is required';
        }
    }
    
    return $errors;
}

/**
 * Generate pagination HTML
 * 
 * @param int $currentPage Current page number
 * @param int $totalPages Total number of pages
 * @param string $baseUrl Base URL for pagination links
 * @return string Pagination HTML
 */
function generatePagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $prevPage = $currentPage - 1;
        $html .= "<a href='{$baseUrl}?page={$prevPage}' class='page-link'>Previous</a>";
    }
    
    // Page numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i === $currentPage) ? 'active' : '';
        $html .= "<a href='{$baseUrl}?page={$i}' class='page-link {$active}'>{$i}</a>";
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $nextPage = $currentPage + 1;
        $html .= "<a href='{$baseUrl}?page={$nextPage}' class='page-link'>Next</a>";
    }
    
    $html .= '</div>';
    
    return $html;
}
