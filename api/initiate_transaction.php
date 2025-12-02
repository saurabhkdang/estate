<?php
/**
 * Transaction Initiation API Endpoint
 * Handles property purchase/rental with atomic locking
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
$buyerId = $currentUser['id'];

// Get and validate input parameters
$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;
$agentId = isset($_POST['agent_id']) ? intval($_POST['agent_id']) : 0;
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$rentalStartDate = isset($_POST['rental_start_date']) ? sanitizeString($_POST['rental_start_date']) : null;
$rentalEndDate = isset($_POST['rental_end_date']) ? sanitizeString($_POST['rental_end_date']) : null;

// Validate required fields
$errors = [];
if ($propertyId <= 0) {
    $errors['property_id'] = 'Invalid property ID';
}
if ($agentId <= 0) {
    $errors['agent_id'] = 'Invalid agent ID';
}
if ($price <= 0) {
    $errors['price'] = 'Invalid price';
}

if (!empty($errors)) {
    jsonResponse(false, 'Validation failed', null, $errors);
}

try {
    $conn = getDBConnection();
    
    // Start database transaction
    $conn->begin_transaction();
    
    // Lock the property row and get current status using SELECT FOR UPDATE
    $lockSql = "SELECT id, status, purpose, owner_id, verification_status 
                FROM properties 
                WHERE id = ? 
                FOR UPDATE";
    
    $lockStmt = $conn->prepare($lockSql);
    if (!$lockStmt) {
        throw new Exception('Failed to prepare lock statement');
    }
    
    $lockStmt->bind_param('i', $propertyId);
    $lockStmt->execute();
    $result = $lockStmt->get_result();
    
    if ($result->num_rows === 0) {
        $lockStmt->close();
        $conn->rollback();
        jsonResponse(false, 'Property not found', null, ['property' => 'The selected property does not exist']);
    }
    
    $property = $result->fetch_assoc();
    $lockStmt->close();
    
    // Check if property is verified
    if ($property['verification_status'] !== 'approved') {
        $conn->rollback();
        jsonResponse(false, 'Property not available', null, ['property' => 'This property is not yet approved for transactions']);
    }
    
    // Check if property is available
    if ($property['status'] !== 'available') {
        $conn->rollback();
        $statusMessage = $property['status'] === 'sold' ? 'already sold' : 'already rented';
        jsonResponse(false, 'Property not available', null, ['property' => "This property is {$statusMessage}"]);
    }
    
    // Check if buyer is trying to buy their own property
    if ($property['owner_id'] == $buyerId) {
        $conn->rollback();
        jsonResponse(false, 'Invalid transaction', null, ['property' => 'You cannot purchase your own property']);
    }
    
    // Validate rental dates if property is for rent
    if ($property['purpose'] === 'rent') {
        if (empty($rentalStartDate) || empty($rentalEndDate)) {
            $conn->rollback();
            jsonResponse(false, 'Rental dates required', null, ['rental' => 'Start and end dates are required for rental properties']);
        }
        
        // Validate date format and logic
        $startTimestamp = strtotime($rentalStartDate);
        $endTimestamp = strtotime($rentalEndDate);
        
        if ($startTimestamp === false || $endTimestamp === false) {
            $conn->rollback();
            jsonResponse(false, 'Invalid date format', null, ['rental' => 'Please provide valid dates']);
        }
        
        if ($endTimestamp <= $startTimestamp) {
            $conn->rollback();
            jsonResponse(false, 'Invalid rental period', null, ['rental' => 'End date must be after start date']);
        }
        
        if ($startTimestamp < strtotime('today')) {
            $conn->rollback();
            jsonResponse(false, 'Invalid start date', null, ['rental' => 'Start date cannot be in the past']);
        }
    }
    
    // Insert transaction record with status 'pending'
    $insertSql = "INSERT INTO transactions (buyer_id, property_id, agent_id, price, status, rental_start_date, rental_end_date, created_at) 
                  VALUES (?, ?, ?, ?, 'pending', ?, ?, NOW())";
    
    $insertStmt = $conn->prepare($insertSql);
    if (!$insertStmt) {
        throw new Exception('Failed to prepare insert statement');
    }
    
    $insertStmt->bind_param('iiidss', $buyerId, $propertyId, $agentId, $price, $rentalStartDate, $rentalEndDate);
    
    if (!$insertStmt->execute()) {
        $insertStmt->close();
        throw new Exception('Failed to create transaction record');
    }
    
    $transactionId = $insertStmt->insert_id;
    $insertStmt->close();
    
    // Update property status based on purpose
    $newStatus = ($property['purpose'] === 'rent') ? 'rented' : 'sold';
    
    $updateSql = "UPDATE properties SET status = ?, updated_at = NOW() WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    
    if (!$updateStmt) {
        throw new Exception('Failed to prepare update statement');
    }
    
    $updateStmt->bind_param('si', $newStatus, $propertyId);
    
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        throw new Exception('Failed to update property status');
    }
    
    $updateStmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Log successful transaction
    logError('Transaction', 'Transaction initiated successfully', [
        'transaction_id' => $transactionId,
        'buyer_id' => $buyerId,
        'property_id' => $propertyId,
        'agent_id' => $agentId,
        'price' => $price,
        'new_status' => $newStatus
    ]);
    
    jsonResponse(true, 'Transaction initiated successfully', [
        'transaction_id' => $transactionId,
        'status' => 'pending',
        'property_status' => $newStatus
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on any error
    if (isset($conn) && $conn->ping()) {
        $conn->rollback();
    }
    
    logError('Transaction', 'Transaction initiation failed: ' . $e->getMessage(), [
        'buyer_id' => $buyerId,
        'property_id' => $propertyId,
        'agent_id' => $agentId
    ]);
    
    jsonResponse(false, 'Transaction failed. Please try again.', null, ['system' => 'An error occurred while processing your request']);
}

