<?php
/**
 * Property Verification API
 * Allows admin to approve or reject property listings
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Set JSON header
header('Content-Type: application/json');

// Require admin role
try {
    requireAdmin();
} catch (Exception $e) {
    jsonResponse(false, 'Unauthorized access. Admin privileges required.');
}

// Only accept POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method. POST required.');
}

// Verify CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    jsonResponse(false, 'Invalid security token. Please refresh the page and try again.');
}

// Get and validate input
$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;
$action = isset($_POST['action']) ? sanitizeString($_POST['action']) : '';

// Validate property ID
if ($propertyId <= 0) {
    jsonResponse(false, 'Invalid property ID.');
}

// Validate action
$validActions = ['approved', 'rejected'];
if (!in_array($action, $validActions)) {
    jsonResponse(false, 'Invalid action. Must be "approved" or "rejected".');
}

// Get database connection
$conn = getDBConnection();

// Start transaction for atomic operation
$conn->begin_transaction();

try {
    // Get property details including owner information
    $propertySql = "SELECT p.*, u.name as owner_name, u.email as owner_email 
                    FROM properties p 
                    JOIN users u ON p.owner_id = u.id 
                    WHERE p.id = ?";
    $propertyStmt = $conn->prepare($propertySql);
    $propertyStmt->bind_param('i', $propertyId);
    $propertyStmt->execute();
    $propertyResult = $propertyStmt->get_result();
    
    if ($propertyResult->num_rows === 0) {
        $propertyStmt->close();
        $conn->rollback();
        jsonResponse(false, 'Property not found.');
    }
    
    $property = $propertyResult->fetch_assoc();
    $propertyStmt->close();
    
    // Update verification status
    $updateSql = "UPDATE properties SET verification_status = ?, updated_at = NOW() WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('si', $action, $propertyId);
    
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        $conn->rollback();
        logError('PropertyVerification', 'Failed to update verification status', [
            'property_id' => $propertyId,
            'action' => $action,
            'error' => $updateStmt->error
        ]);
        jsonResponse(false, 'Failed to update property status. Please try again.');
    }
    
    $updateStmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Log the verification action
    logUserActivity('PropertyVerification', [
        'property_id' => $propertyId,
        'property_title' => $property['title'],
        'action' => $action,
        'owner_id' => $property['owner_id'],
        'owner_name' => $property['owner_name']
    ]);
    
    // Prepare notification message for property owner
    $notificationMessage = '';
    if ($action === 'approved') {
        $notificationMessage = "Your property '{$property['title']}' has been approved and is now visible to customers.";
    } else {
        $notificationMessage = "Your property '{$property['title']}' has been rejected. Please review and update the listing.";
    }
    
    // TODO: In a real application, send email or in-app notification to property owner
    // For now, we'll just log the notification
    logError('Notification', 'Property verification notification', [
        'recipient_email' => $property['owner_email'],
        'recipient_name' => $property['owner_name'],
        'message' => $notificationMessage,
        'property_id' => $propertyId,
        'verification_status' => $action
    ]);
    
    // Return success response
    $successMessage = $action === 'approved' 
        ? 'Property has been approved successfully.' 
        : 'Property has been rejected successfully.';
    
    jsonResponse(true, $successMessage, [
        'property_id' => $propertyId,
        'verification_status' => $action,
        'property_title' => $property['title']
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    logError('PropertyVerification', 'Exception during verification', [
        'property_id' => $propertyId,
        'action' => $action,
        'error' => $e->getMessage()
    ]);
    
    jsonResponse(false, 'An error occurred while processing your request. Please try again.');
}
