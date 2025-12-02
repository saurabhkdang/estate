<?php
/**
 * Update Property API Endpoint
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

// Only accept POST requests
if (!isPostRequest()) {
    setFlashMessage('error', 'Invalid request method');
    redirect('../agent/my_listings.php');
}

// Verify CSRF token
requireValidCSRFToken();

// Get current user
$currentUser = getCurrentUser();
$ownerId = $currentUser['id'];

// Get property ID
$propertyId = getPost('property_id');

if (!$propertyId || !is_numeric($propertyId)) {
    setFlashMessage('error', 'Invalid property ID');
    redirect('../agent/my_listings.php');
}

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
$existingImages = getPost('existing_images', '');
$imagesToDelete = getPost('images_to_delete', '');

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
    redirect('../agent/edit_property.php?id=' . $propertyId);
}

// Verify property ownership and status
try {
    $conn = getDBConnection();
    
    $sql = "SELECT status, owner_id, images FROM properties WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement');
    }
    
    $stmt->bind_param('i', $propertyId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        closeDBConnection($conn);
        setFlashMessage('error', 'Property not found');
        redirect('../agent/my_listings.php');
    }
    
    $property = $result->fetch_assoc();
    $stmt->close();
    
    // Verify ownership
    if ($property['owner_id'] != $ownerId) {
        closeDBConnection($conn);
        logError('Authorization', 'Unauthorized property edit attempt', [
            'property_id' => $propertyId,
            'owner_id' => $property['owner_id'],
            'attempted_by' => $ownerId
        ]);
        
        setFlashMessage('error', 'You do not have permission to edit this property');
        redirect('../agent/my_listings.php');
    }
    
    // Check if property can be edited (not sold or rented)
    if (in_array($property['status'], ['sold', 'rented'])) {
        closeDBConnection($conn);
        setFlashMessage('error', 'Cannot edit properties with status "' . $property['status'] . '"');
        redirect('../agent/my_listings.php');
    }
    
} catch (Exception $e) {
    logError('Database', 'Failed to verify property for update', [
        'error' => $e->getMessage(),
        'property_id' => $propertyId
    ]);
    
    setFlashMessage('error', 'Failed to update property. Please try again.');
    redirect('../agent/edit_property.php?id=' . $propertyId);
}

// Process image deletions
$remainingImages = [];
if (!empty($existingImages)) {
    $existingImagesArray = explode(',', $existingImages);
    $imagesToDeleteArray = !empty($imagesToDelete) ? explode(',', $imagesToDelete) : [];
    
    foreach ($existingImagesArray as $imagePath) {
        if (!in_array($imagePath, $imagesToDeleteArray)) {
            $remainingImages[] = $imagePath;
        } else {
            // Delete the file from filesystem
            $fullPath = __DIR__ . '/../' . $imagePath;
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}

// Handle new image uploads
$uploadedImages = [];
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
$maxFileSize = MAX_FILE_SIZE;

if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    $fileCount = count($_FILES['images']['name']);
    $totalImageCount = count($remainingImages) + $fileCount;
    
    // Limit to 5 images total
    if ($totalImageCount > 5) {
        setFlashMessage('error', 'You can have a maximum of 5 images total');
        redirect('../agent/edit_property.php?id=' . $propertyId);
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
            redirect('../agent/edit_property.php?id=' . $propertyId);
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
            redirect('../agent/edit_property.php?id=' . $propertyId);
        }
    }
}

// Combine remaining and new images
$finalImages = array_merge($remainingImages, $uploadedImages);
$imagesString = !empty($finalImages) ? implode(',', $finalImages) : '';

// Update property in database
try {
    $sql = "UPDATE properties 
            SET title = ?, type = ?, purpose = ?, location = ?, price = ?, area = ?, description = ?, images = ?
            WHERE id = ? AND owner_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param(
        'ssssdsssii',
        $title,
        $type,
        $purpose,
        $location,
        $price,
        $area,
        $description,
        $imagesString,
        $propertyId,
        $ownerId
    );
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            logUserActivity('Property Updated', [
                'property_id' => $propertyId,
                'title' => $title,
                'type' => $type,
                'purpose' => $purpose
            ]);
            
            $stmt->close();
            closeDBConnection($conn);
            
            setFlashMessage('success', 'Property updated successfully!');
            redirect('../agent/my_listings.php');
        } else {
            // No changes made
            $stmt->close();
            closeDBConnection($conn);
            
            setFlashMessage('info', 'No changes were made to the property');
            redirect('../agent/my_listings.php');
        }
    } else {
        throw new Exception('Failed to execute statement: ' . $stmt->error);
    }
    
} catch (Exception $e) {
    // Clean up newly uploaded images on database error
    foreach ($uploadedImages as $uploadedImage) {
        $fullPath = __DIR__ . '/../' . $uploadedImage;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
    
    logError('Database', 'Failed to update property', [
        'error' => $e->getMessage(),
        'property_id' => $propertyId,
        'owner_id' => $ownerId
    ]);
    
    closeDBConnection($conn);
    
    setFlashMessage('error', 'Failed to update property. Please try again.');
    redirect('../agent/edit_property.php?id=' . $propertyId);
}
