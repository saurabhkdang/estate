<?php
/**
 * Role-Based Access Control Middleware
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

/**
 * Require user to be logged in
 * Redirects to login page if not authenticated
 * 
 * @return void
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Store the requested URL to redirect back after login
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        
        setFlashMessage('error', 'Please login to access this page');
        redirect('../auth/login.php');
    }
    
    // Check for session timeout
    checkSessionTimeout();
}

/**
 * Require user to have specific role(s)
 * Redirects to appropriate page if user doesn't have required role
 * 
 * @param string|array $allowedRoles Single role or array of allowed roles
 * @return void
 */
function requireRole($allowedRoles) {
    // First ensure user is logged in
    requireLogin();
    
    // Convert single role to array for consistent handling
    if (!is_array($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }
    
    $userRole = getUserRole();
    
    // Check if user has one of the allowed roles
    if (!in_array($userRole, $allowedRoles)) {
        logError('Authorization', 'Unauthorized access attempt', [
            'user_id' => $_SESSION['user_id'] ?? null,
            'user_role' => $userRole,
            'required_roles' => $allowedRoles,
            'requested_url' => $_SERVER['REQUEST_URI']
        ]);
        
        setFlashMessage('error', 'You do not have permission to access this page');
        
        // Redirect to appropriate dashboard based on user's actual role
        redirect("../{$userRole}/dashboard.php");
    }
}

/**
 * Require admin role
 * Convenience function for admin-only pages
 * 
 * @return void
 */
function requireAdmin() {
    requireRole('admin');
}

/**
 * Require agent role
 * Convenience function for agent-only pages
 * 
 * @return void
 */
function requireAgent() {
    requireRole('agent');
}

/**
 * Require customer role
 * Convenience function for customer-only pages
 * 
 * @return void
 */
function requireCustomer() {
    requireRole('customer');
}

/**
 * Require agent or admin role
 * Convenience function for pages accessible by both agents and admins
 * 
 * @return void
 */
function requireAgentOrAdmin() {
    requireRole(['agent', 'admin']);
}

/**
 * Check if current user can access resource
 * Returns true/false without redirecting
 * 
 * @param string|array $allowedRoles Allowed roles
 * @return bool True if user has access, false otherwise
 */
function canAccess($allowedRoles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (!is_array($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }
    
    $userRole = getUserRole();
    return in_array($userRole, $allowedRoles);
}

/**
 * Check if current user owns a resource
 * 
 * @param int $resourceOwnerId Owner ID of the resource
 * @return bool True if user owns resource or is admin, false otherwise
 */
function canModifyResource($resourceOwnerId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $currentUser = getCurrentUser();
    
    // Admins can modify any resource
    if ($currentUser['role'] === 'admin') {
        return true;
    }
    
    // Check if user owns the resource
    return $currentUser['id'] == $resourceOwnerId;
}

/**
 * Check for session timeout
 * Destroys session if inactive for too long
 * 
 * @return void
 */
function checkSessionTimeout() {
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
        return;
    }
    
    $inactiveTime = time() - $_SESSION['last_activity'];
    
    // Check if session has timed out (30 minutes = 1800 seconds)
    if ($inactiveTime > SESSION_TIMEOUT) {
        logError('Session', 'Session timeout', [
            'user_id' => $_SESSION['user_id'] ?? null,
            'inactive_time' => $inactiveTime
        ]);
        
        destroySession();
        setFlashMessage('error', 'Your session has expired. Please login again.');
        redirect('../auth/login.php');
    }
    
    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
}

/**
 * Prevent access for logged in users
 * Useful for login/register pages
 * 
 * @return void
 */
function preventAuthenticatedAccess() {
    if (isLoggedIn()) {
        $role = getUserRole();
        redirect("../{$role}/dashboard.php");
    }
}

/**
 * Get redirect URL after login
 * Returns stored URL or default dashboard URL
 * 
 * @return string Redirect URL
 */
function getRedirectAfterLogin() {
    if (isset($_SESSION['redirect_after_login'])) {
        $url = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        return $url;
    }
    
    $role = getUserRole();
    return "../{$role}/dashboard.php";
}

/**
 * Verify CSRF token for state-changing operations
 * Returns 403 error if token is invalid
 * 
 * @param string $token Token to verify
 * @return void
 */
function requireValidCSRFToken($token = null) {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    }
    
    if (!validateCSRFToken($token)) {
        logError('Security', 'Invalid CSRF token', [
            'user_id' => $_SESSION['user_id'] ?? null,
            'url' => $_SERVER['REQUEST_URI']
        ]);
        
        http_response_code(403);
        die('Invalid security token. Please refresh the page and try again.');
    }
}

/**
 * Rate limiting for sensitive operations
 * Prevents brute force attacks
 * 
 * @param string $action Action identifier (e.g., 'login', 'register')
 * @param int $maxAttempts Maximum attempts allowed
 * @param int $timeWindow Time window in seconds
 * @return bool True if allowed, false if rate limit exceeded
 */
function checkRateLimit($action, $maxAttempts = 5, $timeWindow = 300) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = "rate_limit_{$action}_{$ip}";
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = [
            'attempts' => 1,
            'first_attempt' => time()
        ];
        return true;
    }
    
    $data = $_SESSION[$key];
    $timePassed = time() - $data['first_attempt'];
    
    // Reset if time window has passed
    if ($timePassed > $timeWindow) {
        $_SESSION[$key] = [
            'attempts' => 1,
            'first_attempt' => time()
        ];
        return true;
    }
    
    // Check if limit exceeded
    if ($data['attempts'] >= $maxAttempts) {
        logError('Security', 'Rate limit exceeded', [
            'action' => $action,
            'ip' => $ip,
            'attempts' => $data['attempts']
        ]);
        return false;
    }
    
    // Increment attempts
    $_SESSION[$key]['attempts']++;
    return true;
}

/**
 * Block access if rate limit exceeded
 * 
 * @param string $action Action identifier
 * @param int $maxAttempts Maximum attempts allowed
 * @param int $timeWindow Time window in seconds
 * @return void
 */
function requireRateLimit($action, $maxAttempts = 5, $timeWindow = 300) {
    if (!checkRateLimit($action, $maxAttempts, $timeWindow)) {
        http_response_code(429);
        die('Too many attempts. Please try again later.');
    }
}

/**
 * Log user activity
 * 
 * @param string $action Action performed
 * @param array $details Additional details
 * @return void
 */
function logUserActivity($action, $details = []) {
    if (!isLoggedIn()) {
        return;
    }
    
    $user = getCurrentUser();
    
    logError('Activity', $action, array_merge([
        'user_id' => $user['id'],
        'user_role' => $user['role'],
        'url' => $_SERVER['REQUEST_URI']
    ], $details));
}

