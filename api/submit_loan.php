<?php
/**
 * Loan Submission API Endpoint
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

// Only accept POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method', null, null);
}

// Verify CSRF token
requireValidCSRFToken();

try {
    // Get and validate input
    $loanType = getPost('loan_type');
    $amount = getPost('amount');
    $formLink = getPost('form_link', null);
    
    // Validation
    $errors = [];
    
    // Validate loan type
    $validLoanTypes = ['home', 'lap', 'other'];
    if (empty($loanType)) {
        $errors['loan_type'] = 'Loan type is required';
    } elseif (!in_array($loanType, $validLoanTypes)) {
        $errors['loan_type'] = 'Invalid loan type';
    }
    
    // Validate amount
    if (empty($amount)) {
        $errors['amount'] = 'Loan amount is required';
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $errors['amount'] = 'Loan amount must be a positive number';
    }
    
    // Validate form link if provided
    if (!empty($formLink) && !filter_var($formLink, FILTER_VALIDATE_URL)) {
        $errors['form_link'] = 'Invalid URL format';
    }
    
    // Return errors if validation fails
    if (!empty($errors)) {
        jsonResponse(false, 'Validation failed', null, $errors);
    }
    
    // Get current user
    $user = getCurrentUser();
    $userId = $user['id'];
    
    // Get database connection
    $conn = getDBConnection();
    
    // Insert loan application
    $sql = "INSERT INTO loans (user_id, loan_type, amount, form_link, status, created_at) 
            VALUES (?, ?, ?, ?, 'pending', NOW())";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        logError('Loan', 'Failed to prepare statement', ['error' => $conn->error]);
        jsonResponse(false, 'Failed to submit loan application. Please try again.', null, null);
    }
    
    $stmt->bind_param('isds', $userId, $loanType, $amount, $formLink);
    
    if (!$stmt->execute()) {
        logError('Loan', 'Failed to insert loan application', [
            'error' => $stmt->error,
            'user_id' => $userId
        ]);
        $stmt->close();
        jsonResponse(false, 'Failed to submit loan application. Please try again.', null, null);
    }
    
    // Get the inserted loan ID
    $loanId = $stmt->insert_id;
    $stmt->close();
    
    // Log activity
    logUserActivity('Loan application submitted', [
        'loan_id' => $loanId,
        'loan_type' => $loanType,
        'amount' => $amount
    ]);
    
    // Return success response with application reference number
    jsonResponse(true, "Loan application submitted successfully! Your application reference number is #LAP{$loanId}", [
        'loan_id' => $loanId,
        'reference_number' => "LAP{$loanId}"
    ], null);
    
} catch (Exception $e) {
    logError('Loan', 'Exception during loan submission', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    jsonResponse(false, 'An error occurred while processing your request. Please try again.', null, null);
}
