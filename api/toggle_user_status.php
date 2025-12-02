<?php
/**
 * Toggle User Status API
 * Allows admin to activate/deactivate user accounts
 */

require_once __DIR__ . '/../auth/middleware.php';

// Set JSON header
header('Content-Type: application/json');

// Require admin role
try {
    requireAdmin();
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit;
}

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid security token'
    ]);
    exit;
}

// Get and validate input
$userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$activate = isset($_POST['activate']) ? ($_POST['activate'] === '1' || $_POST['activate'] === 'true') : false;

// Validate user ID
if ($userId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid user ID'
    ]);
    exit;
}

// Prevent admin from deactivating their own account
$currentUser = getCurrentUser();
if ($userId == $currentUser['id']) {
    echo json_encode([
        'success' => false,
        'message' => 'You cannot deactivate your own account'
    ]);
    exit;
}

$conn = getDBConnection();

// Check if user exists
$checkSql = "SELECT id, name, email, is_active FROM users WHERE id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('i', $userId);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows === 0) {
    $checkStmt->close();
    echo json_encode([
        'success' => false,
        'message' => 'User not found'
    ]);
    exit;
}

$targetUser = $result->fetch_assoc();
$checkStmt->close();

// Check if status is already the same
$currentStatus = (bool)$targetUser['is_active'];
if ($currentStatus === $activate) {
    $statusText = $activate ? 'active' : 'inactive';
    echo json_encode([
        'success' => false,
        'message' => "User is already {$statusText}"
    ]);
    exit;
}

// Update user status
$newStatus = $activate ? 1 : 0;
$updateSql = "UPDATE users SET is_active = ? WHERE id = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param('ii', $newStatus, $userId);

if ($updateStmt->execute()) {
    $updateStmt->close();
    
    // Log the activity
    $action = $activate ? 'activated' : 'deactivated';
    logError('UserManagement', "User {$action}", [
        'admin_id' => $currentUser['id'],
        'admin_name' => $currentUser['name'],
        'target_user_id' => $userId,
        'target_user_name' => $targetUser['name'],
        'target_user_email' => $targetUser['email'],
        'new_status' => $activate ? 'active' : 'inactive'
    ]);
    
    $message = $activate ? 
        "User account has been activated successfully" : 
        "User account has been deactivated successfully";
    
    echo json_encode([
        'success' => true,
        'message' => $message
    ]);
} else {
    $updateStmt->close();
    
    logError('UserManagement', 'Failed to update user status', [
        'admin_id' => $currentUser['id'],
        'target_user_id' => $userId,
        'error' => $conn->error
    ]);
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update user status. Please try again.'
    ]);
}
