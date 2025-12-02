<?php
/**
 * Create Property API Endpoint
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

// Only accept POST requests
if (!isPostRequest()) {
    setFlashMessage('error', 'Invalid request method');
    redirect('../agent/add_property.php');
}

// Verify CSRF token
requireValidCSRFToken();

// Get current user
$currentUser = getCurrentUser();
$ownerId = $currentUser['id'];

// Initialize errors array
$errors = [];

// Validate and sanitize input
$title = getPost('title');
$type = getPost('type');
$purpose = getPost('purpose');
$location = getPost('location');
$price = getPost('price');
$area = getPost('area', '');
$description = getPost('description');

// Validate required fields
if (empty($title)) {
    $errors['title'] = 'Title is required';
}

if (empty($type) || !in_array($type, ['land', 'flat', 'villa', 'commercial', 'pg', 'plot'])) {
    $errors['type'] = 'Valid property type is required';
}

if (empty($purpose) || !in_array($purpose, ['buy', 'sell', 'rent'])) {
    $errors['purpose'] = 'Valid purpose is required';
}

if (empty($location)) {
    $errors['location'] = 'Location is required';
}

if (empty($price) || !validatePrice($price)) {
    $errors['price'] = 'Valid price is required';
}

if (empty($description)) {
    $errors['description'] = 'Description is required';
}

// If validation errors exist, redirect back with errors
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    setFlashMessage('error', 'Please correct the errors in the form');
    redirect('../agent/add_property.php');
}

// Handle image uploads
$uploadedImages = [];
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
$maxFileSize = MAX_FILE_SIZE;

if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    $fileCount = count($_FILES['images']['name']);
    
    // Limit to 5 images
    if ($fileCount > 5) {
        setFlashMessage('error', 'You can upload a maximum of 5 images');
        redirect('../agent/add_property.php');
    }
    
    // Process each uploaded file
    for ($i = 0; $i < $fileCount; $i++) {
        // Create file array for validation
        $file = [
            'name' => $_FILES['images']['name'][$i],
            'type' => $_FILES['images']['type'][$i],
            'tmp_name' => $_FILES['images']['tmp_name'][$i],
            'error' => $_FILES['images']['error'][$i],
            'size' => $_FILES['images']['size'][$i]
        ];
        
        // Validate file
        $validation = validateFileUpload($file, $allowedTypes, $maxFileSize);
        
        if (!$validation['valid']) {
            setFlashMessage('error', 'Image ' . ($i + 1) . ': ' . $validation['error']);
            redirect('../agent/add_property.php');
        }
        
        // Generate unique filename
        $uniqueFilename = generateUniqueFilename($file['name']);
        $uploadPath = UPLOAD_PATH . $uniqueFilename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImages[] = 'assets/images/uploads/' . $uniqueFilename;
        } else {
            // Clean up previously uploaded images on failure
            foreach ($uploadedImages as $uploadedImage) {
                $fullPath = __DIR__ . '/../' . $uploadedImage;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
            
            logError('Upload', 'Failed to move uploaded file', ['file' => $file['name']]);
            setFlashMessage('error', 'Failed to upload images. Please try again.');
            redirect('../agent/add_property.php');
        }
    }
}

// Convert images array to comma-separated string
$imagesString = !empty($uploadedImages) ? implode(',', $uploadedImages) : '';

// Insert property into database
try {
    $conn = getDBConnection();
    
    $sql = "INSERT INTO properties (title, type, purpose, location, price, area, description, images, status, verification_status, owner_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available', 'pending', ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param(
        'ssssdsssi',
        $title,
        $type,
        $purpose,
        $location,
        $price,
        $area,
        $description,
        $imagesString,
        $ownerId
    );
    
    if ($stmt->execute()) {
        $propertyId = $stmt->insert_id;
        
        logUserActivity('Property Created', [
            'property_id' => $propertyId,
            'title' => $title,
            'type' => $type,
            'purpose' => $purpose
        ]);
        
        $stmt->close();
        closeDBConnection($conn);
        
        setFlashMessage('success', 'Property added successfully! It will be visible to customers after admin approval.');
        redirect('../agent/my_listings.php');
    } else {
        throw new Exception('Failed to execute statement: ' . $stmt->error);
    }
    
} catch (Exception $e) {
    // Clean up uploaded images on database error
    foreach ($uploadedImages as $uploadedImage) {
        $fullPath = __DIR__ . '/../' . $uploadedImage;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
    
    logError('Database', 'Failed to create property', [
        'error' => $e->getMessage(),
        'owner_id' => $ownerId
    ]);
    
    setFlashMessage('error', 'Failed to add property. Please try again.');
    redirect('../agent/add_property.php');
}
