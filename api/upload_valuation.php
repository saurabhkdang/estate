<?php
/**
 * Valuation Report Upload API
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
$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;

if ($propertyId <= 0) {
    jsonResponse(false, 'Invalid property selection');
}

// Validate file upload
if (!isset($_FILES['report_file']) || $_FILES['report_file']['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(false, 'No file uploaded or upload error occurred');
}

$file = $_FILES['report_file'];

// Allowed MIME types
$allowedTypes = [
    'application/pdf',
    'image/jpeg',
    'image/jpg',
    'image/png'
];

// Validate file using finfo
$validation = validateFileUpload($file, $allowedTypes, MAX_PDF_SIZE);

if (!$validation['valid']) {
    jsonResponse(false, $validation['error']);
}

try {
    $conn = getDBConnection();
    
    // Verify that the property belongs to the agent
    $sql = "SELECT id, title FROM properties WHERE id = ? AND owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $propertyId, $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $property = $result->fetch_assoc();
    $stmt->close();
    
    if (!$property) {
        jsonResponse(false, 'Property not found or you do not have permission to add valuation for this property');
    }
    
    // Check if valuation already exists for this property
    $sql = "SELECT id FROM valuations WHERE property_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $propertyId);
    $stmt->execute();
    $result = $stmt->get_result();
    $existingValuation = $result->fetch_assoc();
    $stmt->close();
    
    if ($existingValuation) {
        jsonResponse(false, 'A valuation report already exists for this property. Please delete the existing one first.');
    }
    
    // Generate unique filename
    $uniqueFilename = generateUniqueFilename($file['name']);
    $uploadPath = VALUATION_PATH . $uniqueFilename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        logError('Valuation', 'Failed to move uploaded file', [
            'property_id' => $propertyId,
            'agent_id' => $agentId
        ]);
        jsonResponse(false, 'Failed to save file. Please try again.');
    }
    
    // Store relative path for database
    $relativePath = 'assets/images/uploads/valuations/' . $uniqueFilename;
    
    // Insert valuation record
    $sql = "INSERT INTO valuations (property_id, agent_id, report, created_at) 
            VALUES (?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iis', $propertyId, $agentId, $relativePath);
    
    if (!$stmt->execute()) {
        // Delete uploaded file if database insert fails
        unlink($uploadPath);
        logError('Valuation', 'Failed to insert valuation record', [
            'property_id' => $propertyId,
            'agent_id' => $agentId,
            'error' => $stmt->error
        ]);
        $stmt->close();
        jsonResponse(false, 'Failed to save valuation report. Please try again.');
    }
    
    $valuationId = $stmt->insert_id;
    $stmt->close();
    
    // Log success
    logError('Valuation', 'Valuation report uploaded successfully', [
        'valuation_id' => $valuationId,
        'property_id' => $propertyId,
        'agent_id' => $agentId
    ]);
    
    jsonResponse(true, 'Valuation report uploaded successfully', [
        'valuation_id' => $valuationId,
        'property_title' => $property['title']
    ]);
    
} catch (Exception $e) {
    logError('Valuation', 'Exception during valuation upload', [
        'message' => $e->getMessage(),
        'property_id' => $propertyId,
        'agent_id' => $agentId
    ]);
    jsonResponse(false, 'An error occurred. Please try again later.');
}
