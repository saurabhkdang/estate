<?php
/**
 * Revert Single Rental Property API
 * Updates a specific property status from 'rented' to 'available'
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Set JSON response header
header('Content-Type: application/json');

// Require admin role
requireRole(['admin']);

// Only allow POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method', null, ['method' => 'Only POST requests allowed']);
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    jsonResponse(false, 'Invalid security token', null, ['csrf' => 'Security token validation failed']);
}

// Get property ID
$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;

if ($propertyId <= 0) {
    jsonResponse(false, 'Invalid property ID', null, ['property_id' => 'Property ID is required']);
}

try {
    $conn = getDBConnection();
    
    // Check if property exists and is rented
    $checkSql = "SELECT id, status, purpose FROM properties WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param('i', $propertyId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        $checkStmt->close();
        jsonResponse(false, 'Property not found', null, ['property' => 'The specified property does not exist']);
    }
    
    $property = $result->fetch_assoc();
    $checkStmt->close();
    
    if ($property['status'] !== 'rented') {
        jsonResponse(false, 'Property is not rented', null, ['property' => 'This property is not currently rented']);
    }
    
    if ($property['purpose'] !== 'rent') {
        jsonResponse(false, 'Invalid property type', null, ['property' => 'This property is not a rental property']);
    }
    
    // Update property status to available
    $updateSql = "UPDATE properties SET status = 'available', updated_at = NOW() WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    
    if (!$updateStmt) {
        throw new Exception('Failed to prepare update statement');
    }
    
    $updateStmt->bind_param('i', $propertyId);
    
    if (!$updateStmt->execute()) {
        $updateStmt->close();
        throw new Exception('Failed to update property status');
    }
    
    $updateStmt->close();
    
    // Log the action
    logError('Rental', 'Property manually reverted to available by admin', [
        'property_id' => $propertyId,
        'admin_id' => $_SESSION['user_id']
    ]);
    
    jsonResponse(true, 'Property reverted to available status successfully', [
        'property_id' => $propertyId,
        'new_status' => 'available'
    ]);
    
} catch (Exception $e) {
    logError('Rental', 'Failed to revert rental property: ' . $e->getMessage(), [
        'property_id' => $propertyId
    ]);
    
    jsonResponse(false, 'Failed to revert property. Please try again.', null, ['system' => 'An error occurred while processing your request']);
}

