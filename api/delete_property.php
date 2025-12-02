<?php
/**
 * Delete Property API Endpoint
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

// Only accept GET requests (with CSRF token)
if (!isGetRequest()) {
    setFlashMessage('error', 'Invalid request method');
    redirect('../agent/my_listings.php');
}

// Verify CSRF token
$csrfToken = getGet('csrf_token', '');
if (!validateCSRFToken($csrfToken)) {
    logError('Security', 'Invalid CSRF token on delete', [
        'user_id' => $_SESSION['user_id'] ?? null
    ]);
    http_response_code(403);
    die('Invalid security token. Please refresh the page and try again.');
}

// Get current user
$currentUser = getCurrentUser();
$ownerId = $currentUser['id'];

// Get property ID
$propertyId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($propertyId <= 0) {
    setFlashMessage('error', 'Invalid property ID');
    redirect('../agent/my_listings.php');
}

// Verify ownership and check property status
try {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM properties WHERE id = ? AND owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $propertyId, $ownerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $property = $result->fetch_assoc();
    $stmt->close();
    
    if (!$property) {
        closeDBConnection($conn);
        setFlashMessage('error', 'Property not found or you do not have permission to delete it');
        redirect('../agent/my_listings.php');
    }
    
    // Check if property can be deleted
    if ($property['status'] === 'sold' || $property['status'] === 'rented') {
        closeDBConnection($conn);
        setFlashMessage('error', 'Cannot delete properties with status "' . $property['status'] . '". Properties that are sold or rented cannot be deleted.');
        redirect('../agent/my_listings.php');
    }
    
    // Delete property from database
    $deleteSql = "DELETE FROM properties WHERE id = ? AND owner_id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param('ii', $propertyId, $ownerId);
    
    if ($deleteStmt->execute()) {
        // Delete associated images from filesystem
        if (!empty($property['images'])) {
            $images = explode(',', $property['images']);
            foreach ($images as $image) {
                if (!empty($image)) {
                    $fullPath = __DIR__ . '/../' . $image;
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }
        
        logUserActivity('Property Deleted', [
            'property_id' => $propertyId,
            'title' => $property['title'],
            'type' => $property['type']
        ]);
        
        $deleteStmt->close();
        closeDBConnection($conn);
        
        setFlashMessage('success', 'Property deleted successfully!');
        redirect('../agent/my_listings.php');
    } else {
        throw new Exception('Failed to delete property: ' . $deleteStmt->error);
    }
    
} catch (Exception $e) {
    if (isset($conn)) {
        closeDBConnection($conn);
    }
    
    logError('Database', 'Failed to delete property', [
        'error' => $e->getMessage(),
        'property_id' => $propertyId,
        'owner_id' => $ownerId
    ]);
    
    setFlashMessage('error', 'Failed to delete property. Please try again.');
    redirect('../agent/my_listings.php');
}
