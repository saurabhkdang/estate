<?php
/**
 * Update User Role API
 * Allows admin to change user roles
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
$newRole = $_POST['role'] ?? '';

// Validate user ID
if ($userId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid user ID'
    ]);
    exit;
}

// Validate role
$validRoles = ['admin', 'agent', 'customer'];
if (!in_array($newRole, $validRoles)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid role specified'
    ]);
    exit;
}

// Prevent admin from changing their own role
$currentUser = getCurrentUser();
if ($userId == $currentUser['id']) {
    echo json_encode([
        'success' => false,
        'message' => 'You cannot change your own role'
    ]);
    exit;
}

$conn = getDBConnection();

// Check if user exists
$checkSql = "SELECT id, name, email, role FROM users WHERE id = ?";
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

// Check if role is already the same
if ($targetUser['role'] === $newRole) {
    echo json_encode([
        'success' => false,
        'message' => 'User already has this role'
    ]);
    exit;
}

// Update user role
$updateSql = "UPDATE users SET role = ? WHERE id = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param('si', $newRole, $userId);

if ($updateStmt->execute()) {
    $updateStmt->close();
    
    // Log the activity
    logError('UserManagement', 'Role updated', [
        'admin_id' => $currentUser['id'],
        'admin_name' => $currentUser['name'],
        'target_user_id' => $userId,
        'target_user_name' => $targetUser['name'],
        'old_role' => $targetUser['role'],
        'new_role' => $newRole
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => "User role successfully updated to {$newRole}"
    ]);
} else {
    $updateStmt->close();
    
    logError('UserManagement', 'Failed to update role', [
        'admin_id' => $currentUser['id'],
        'target_user_id' => $userId,
        'error' => $conn->error
    ]);
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update user role. Please try again.'
    ]);
}
