<?php
/**
 * Loan Status Update API Endpoint
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

// Only accept POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method', null, null);
}

// Verify CSRF token
requireValidCSRFToken();

try {
    // Get and validate input
    $loanId = getPost('loan_id');
    $status = getPost('status');
    
    // Validation
    $errors = [];
    
    // Validate loan ID
    if (empty($loanId) || !is_numeric($loanId)) {
        $errors['loan_id'] = 'Invalid loan ID';
    }
    
    // Validate status
    $validStatuses = ['approved', 'rejected'];
    if (empty($status)) {
        $errors['status'] = 'Status is required';
    } elseif (!in_array($status, $validStatuses)) {
        $errors['status'] = 'Invalid status. Must be approved or rejected';
    }
    
    // Return errors if validation fails
    if (!empty($errors)) {
        jsonResponse(false, 'Validation failed', null, $errors);
    }
    
    // Get database connection
    $conn = getDBConnection();
    
    // First, check if loan exists and get current status
    $checkSql = "SELECT id, user_id, loan_type, amount, status FROM loans WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    
    if (!$checkStmt) {
        logError('Loan', 'Failed to prepare check statement', ['error' => $conn->error]);
        jsonResponse(false, 'Failed to process request. Please try again.', null, null);
    }
    
    $checkStmt->bind_param('i', $loanId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $loan = $result->fetch_assoc();
    $checkStmt->close();
    
    if (!$loan) {
        jsonResponse(false, 'Loan application not found', null, null);
    }
    
    // Check if loan is already processed
    if ($loan['status'] !== 'pending') {
        jsonResponse(false, "This loan application has already been {$loan['status']}", null, null);
    }
    
    // Update loan status
    $updateSql = "UPDATE loans SET status = ?, updated_at = NOW() WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    
    if (!$updateStmt) {
        logError('Loan', 'Failed to prepare update statement', ['error' => $conn->error]);
        jsonResponse(false, 'Failed to update loan status. Please try again.', null, null);
    }
    
    $updateStmt->bind_param('si', $status, $loanId);
    
    if (!$updateStmt->execute()) {
        logError('Loan', 'Failed to update loan status', [
            'error' => $updateStmt->error,
            'loan_id' => $loanId,
            'status' => $status
        ]);
        $updateStmt->close();
        jsonResponse(false, 'Failed to update loan status. Please try again.', null, null);
    }
    
    $updateStmt->close();
    
    // Get admin user info for logging
    $admin = getCurrentUser();
    
    // Log activity
    logUserActivity('Loan status updated', [
        'loan_id' => $loanId,
        'new_status' => $status,
        'previous_status' => $loan['status'],
        'admin_id' => $admin['id'],
        'applicant_user_id' => $loan['user_id']
    ]);
    
    // In a real application, you would send a notification to the customer here
    // For example: sendLoanStatusNotification($loan['user_id'], $loanId, $status);
    
    // Prepare success message
    $statusText = ucfirst($status);
    $message = "Loan application #LAP{$loanId} has been {$status} successfully.";
    
    // Return success response
    jsonResponse(true, $message, [
        'loan_id' => $loanId,
        'status' => $status,
        'updated_at' => date('Y-m-d H:i:s')
    ], null);
    
} catch (Exception $e) {
    logError('Loan', 'Exception during loan status update', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    jsonResponse(false, 'An error occurred while processing your request. Please try again.', null, null);
}

/**
 * Send notification to customer about loan decision
 * This is a placeholder function - implement actual notification logic
 * 
 * @param int $userId User ID
 * @param int $loanId Loan ID
 * @param string $status New status
 * @return void
 */
function sendLoanStatusNotification($userId, $loanId, $status) {
    // TODO: Implement notification logic
    // This could be:
    // - Email notification
    // - SMS notification
    // - In-app notification
    // - Push notification
    
    logError('Notification', 'Loan status notification sent', [
        'user_id' => $userId,
        'loan_id' => $loanId,
        'status' => $status
    ]);
}
