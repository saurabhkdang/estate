<?php
/**
 * Query Submission API
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

// Only accept POST requests
if (!isPostRequest()) {
    setFlashMessage('error', 'Invalid request method');
    redirect('../customer/contact.php');
}

// Verify CSRF token
requireValidCSRFToken();

// Get current user
$user = getCurrentUser();

// Get and validate input
$message = trim($_POST['message'] ?? '');

// Validation
$errors = [];

if (empty($message)) {
    $errors['message'] = 'Message is required';
}

if (strlen($message) > 1000) {
    $errors['message'] = 'Message must not exceed 1000 characters';
}

// If validation fails, redirect back with errors
if (!empty($errors)) {
    setFlashMessage('error', 'Please correct the errors and try again');
    redirect('../customer/contact.php');
}

try {
    // Get database connection
    $conn = getDBConnection();
    
    // Prepare SQL statement to insert query
    $sql = "INSERT INTO queries (user_id, message, status, created_at) VALUES (?, ?, 'open', NOW())";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    // Bind parameters
    $stmt->bind_param('is', $user['id'], $message);
    
    // Execute statement
    if (!$stmt->execute()) {
        throw new Exception('Failed to submit query: ' . $stmt->error);
    }
    
    $queryId = $stmt->insert_id;
    $stmt->close();
    
    // Log activity
    logUserActivity('Query submitted', [
        'query_id' => $queryId,
        'message_length' => strlen($message)
    ]);
    
    // Set success message
    setFlashMessage('success', 'Your query has been submitted successfully. We will respond as soon as possible.');
    
    // Redirect to queries page
    redirect('../customer/my_queries.php');
    
} catch (Exception $e) {
    logError('Query Submission', $e->getMessage(), [
        'user_id' => $user['id']
    ]);
    
    setFlashMessage('error', 'Failed to submit query. Please try again later.');
    redirect('../customer/contact.php');
}
