<?php
/**
 * Query Response API
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

// Only accept POST requests
if (!isPostRequest()) {
    setFlashMessage('error', 'Invalid request method');
    redirect('../admin/manage_queries.php');
}

// Verify CSRF token
requireValidCSRFToken();

// Get current user
$user = getCurrentUser();

// Get and validate input
$queryId = isset($_POST['query_id']) ? intval($_POST['query_id']) : 0;
$response = trim($_POST['response'] ?? '');

// Validation
$errors = [];

if ($queryId <= 0) {
    $errors['query_id'] = 'Invalid query ID';
}

if (empty($response)) {
    $errors['response'] = 'Response is required';
}

// If validation fails, redirect back with errors
if (!empty($errors)) {
    setFlashMessage('error', 'Please provide a valid response');
    redirect('../admin/manage_queries.php');
}

try {
    // Get database connection
    $conn = getDBConnection();
    
    // First, verify the query exists and is open
    $checkSql = "SELECT id, status, user_id FROM queries WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    
    if (!$checkStmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $checkStmt->bind_param('i', $queryId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $query = $result->fetch_assoc();
    $checkStmt->close();
    
    if (!$query) {
        throw new Exception('Query not found');
    }
    
    if ($query['status'] === 'answered') {
        setFlashMessage('error', 'This query has already been answered');
        redirect('../admin/manage_queries.php');
    }
    
    // Update query with response
    $updateSql = "UPDATE queries 
                  SET response = ?, 
                      status = 'answered', 
                      answered_at = NOW() 
                  WHERE id = ?";
    
    $updateStmt = $conn->prepare($updateSql);
    
    if (!$updateStmt) {
        throw new Exception('Failed to prepare update statement: ' . $conn->error);
    }
    
    $updateStmt->bind_param('si', $response, $queryId);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update query: ' . $updateStmt->error);
    }
    
    $updateStmt->close();
    
    // Log activity
    logUserActivity('Query responded', [
        'query_id' => $queryId,
        'customer_id' => $query['user_id'],
        'response_length' => strlen($response)
    ]);
    
    // Set success message
    setFlashMessage('success', 'Response submitted successfully. The customer will be notified.');
    
    // Redirect back to manage queries page
    redirect('../admin/manage_queries.php?status=answered');
    
} catch (Exception $e) {
    logError('Query Response', $e->getMessage(), [
        'admin_id' => $user['id'],
        'query_id' => $queryId
    ]);
    
    setFlashMessage('error', 'Failed to submit response. Please try again later.');
    redirect('../admin/manage_queries.php');
}
