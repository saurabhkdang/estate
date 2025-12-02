<?php
/**
 * Delete Valuation Report API
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';
require_once __DIR__ . '/../includes/functions.php';

// Require agent role
requireAgent();

// Only accept POST requests
if (!isPostRequest()) {
    jsonResponse(false, 'Invalid request method');
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    jsonResponse(false, 'Invalid CSRF token');
}

$user = getCurrentUser();
$agentId = $user['user_id'];

// Validate required fields
$valuationId = isset($_POST['valuation_id']) ? intval($_POST['valuation_id']) : 0;

if ($valuationId <= 0) {
    jsonResponse(false, 'Invalid valuation ID');
}

try {
    $conn = getDBConnection();
    
    // Get valuation details and verify ownership
    $sql = "SELECT v.*, p.title as property_title 
            FROM valuations v 
            JOIN properties p ON v.property_id = p.id 
            WHERE v.id = ? AND v.agent_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $valuationId, $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $valuation = $result->fetch_assoc();
    $stmt->close();
    
    if (!$valuation) {
        jsonResponse(false, 'Valuation not found or you do not have permission to delete it');
    }
    
    // Delete the file from filesystem
    $filePath = __DIR__ . '/../' . $valuation['report'];
    if (file_exists($filePath)) {
        if (!unlink($filePath)) {
            logError('Valuation', 'Failed to delete valuation file', [
                'valuation_id' => $valuationId,
                'file_path' => $filePath
            ]);
            // Continue with database deletion even if file deletion fails
        }
    }
    
    // Delete valuation record from database
    $sql = "DELETE FROM valuations WHERE id = ? AND agent_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $valuationId, $agentId);
    
    if (!$stmt->execute()) {
        logError('Valuation', 'Failed to delete valuation record', [
            'valuation_id' => $valuationId,
            'agent_id' => $agentId,
            'error' => $stmt->error
        ]);
        $stmt->close();
        jsonResponse(false, 'Failed to delete valuation report. Please try again.');
    }
    
    $stmt->close();
    
    // Log success
    logError('Valuation', 'Valuation report deleted successfully', [
        'valuation_id' => $valuationId,
        'property_title' => $valuation['property_title'],
        'agent_id' => $agentId
    ]);
    
    jsonResponse(true, 'Valuation report deleted successfully');
    
} catch (Exception $e) {
    logError('Valuation', 'Exception during valuation deletion', [
        'message' => $e->getMessage(),
        'valuation_id' => $valuationId,
        'agent_id' => $agentId
    ]);
    jsonResponse(false, 'An error occurred. Please try again later.');
}
