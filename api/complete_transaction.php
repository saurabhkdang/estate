<?php
/**
 * Complete Transaction API Endpoint
 * Updates transaction status from pending to completed
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

// Set JSON response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    jsonResponse(false, 'Authentication required', null, ['auth' => 'Please login to continue']);
}

// Only allow POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method', null, ['method' => 'Only POST requests allowed']);
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    jsonResponse(false, 'Invalid security token', null, ['csrf' => 'Security token validation failed']);
}

// Get current user
$currentUser = getCurrentUser();
$userId = $currentUser['id'];

// Get and validate transaction ID
$transactionId = isset($_POST['transaction_id']) ? intval($_POST['transaction_id']) : 0;

if ($transactionId <= 0) {
    jsonResponse(false, 'Invalid transaction ID', null, ['transaction_id' => 'Transaction ID is required']);
}

try {
    $conn = getDBConnection();
    
    // Get transaction details and verify ownership
    $checkSql = "SELECT id, buyer_id, status FROM transactions WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    
    if (!$checkStmt) {
        throw new Exception('Failed to prepare check statement');
    }
    
    $checkStmt->bind_param('i', $transactionId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        $checkStmt->close();
        jsonResponse(false, 'Transaction not found', null, ['transaction' => 'The specified transaction does not exist']);
    }
    
    $transaction = $result->fetch_assoc();
    $checkStmt->close();
    
    // Verify user is the buyer or admin
    if ($transaction['buyer_id'] != $userId && $currentUser['role'] !== 'admin') {
        jsonResponse(false, 'Unauthorized access', null, ['auth' => 'You are not authorized to complete this transaction']);
    }
    
    // Check if transaction is already completed
    if ($transaction['status'] === 'completed') {
        jsonResponse(false, 'Transaction already completed', null, ['transaction' => 'This transaction has already been completed']);
    }
    
    // Check if transaction is cancelled
    if ($transaction['status'] === 'cancelled') {
        jsonResponse(false, 'Transaction cancelled', null, ['transaction' => 'This transaction has been cancelled and cannot be completed']);
    }
    
    // Update transaction status to completed
    $updateSql = "UPDATE transactions 
                  SET status = 'completed', completed_at = NOW() 
                  WHERE id = ? AND status = 'pending'";
    
    $updateStmt = $conn->prepare($updateSql);
    
    if (!$updateStmt) {
        throw new Exception('Failed to prepare update statement');
    }
    
    $updateStmt->bind_param('i', $transactionId);
    
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        throw new Exception('Failed to update transaction status');
    }
    
    $affectedRows = $updateStmt->affected_rows;
    $updateStmt->close();
    
    if ($affectedRows === 0) {
        jsonResponse(false, 'Transaction could not be completed', null, ['transaction' => 'Transaction status may have changed']);
    }
    
    // Log successful completion
    logError('Transaction', 'Transaction completed successfully', [
        'transaction_id' => $transactionId,
        'buyer_id' => $userId
    ]);
    
    jsonResponse(true, 'Transaction completed successfully', [
        'transaction_id' => $transactionId,
        'status' => 'completed'
    ]);
    
} catch (Exception $e) {
    logError('Transaction', 'Transaction completion failed: ' . $e->getMessage(), [
        'transaction_id' => $transactionId,
        'user_id' => $userId
    ]);
    
    jsonResponse(false, 'Failed to complete transaction. Please try again.', null, ['system' => 'An error occurred while processing your request']);
}

