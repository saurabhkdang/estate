<?php
/**
 * Agent Profile Management
 * Property Bazzar Platform
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../auth/middleware.php';
require_once __DIR__ . '/../config/config.php';
requireAgent();

$user = getCurrentUser();
$pageTitle = 'My Profile - Property Bazzar';

// Get database connection
try {
    $conn = getDBConnection();
    $agentId = $user['id'];

    // Fetch current profile data
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die('Database error: ' . $conn->error);
    }
    $stmt->bind_param('i', $agentId);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$profile) {
        die('Profile not found');
    }
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $office_address = trim($_POST['office_address'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $experience_years = intval($_POST['experience_years'] ?? 0);
    $license_number = trim($_POST['license_number'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $linkedin = trim($_POST['linkedin'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    // Check if email is already taken by another user
    if ($email !== $profile['email']) {
        $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $email, $agentId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Email is already taken';
        }
        $stmt->close();
    }
    
    // Handle profile picture upload
    $profilePicture = $profile['profile_picture'] ?? null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_picture'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            $errors[] = 'Profile picture must be a JPEG, PNG, or WebP image';
        } elseif ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = 'Profile picture must be less than 5MB';
        } else {
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $agentId . '_' . time() . '.' . $extension;
            $uploadPath = UPLOAD_PATH . 'profiles/';
            
            // Create profiles directory if it doesn't exist
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $destination = $uploadPath . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                // Delete old profile picture if exists
                if ($profilePicture && $profilePicture !== $filename && file_exists($uploadPath . $profilePicture)) {
                    @unlink($uploadPath . $profilePicture);
                }
                $profilePicture = $filename;
            } else {
                $errors[] = 'Failed to upload profile picture. Please check directory permissions.';
            }
        }
    }
    
    if (empty($errors)) {
        // Check if profile fields exist in database
        $checkSql = "SHOW COLUMNS FROM users LIKE 'profile_picture'";
        $checkResult = $conn->query($checkSql);
        
        if ($checkResult && $checkResult->num_rows > 0) {
            // New profile fields exist, use full update
            $sql = "UPDATE users SET 
                    name = ?, 
                    email = ?, 
                    contact = ?, 
                    phone = ?,
                    whatsapp = ?,
                    address = ?, 
                    office_address = ?,
                    bio = ?, 
                    specialization = ?, 
                    experience_years = ?, 
                    license_number = ?,
                    profile_picture = ?,
                    website = ?,
                    linkedin = ?,
                    facebook = ?,
                    twitter = ?
                    WHERE id = ?";
            
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'Database error: ' . $conn->error;
            } else {
                $stmt->bind_param('sssssssssisssssi', 
                    $name, $email, $contact, $phone, $whatsapp, $address, $office_address,
                    $bio, $specialization, $experience_years, $license_number, 
                    $profilePicture, $website, $linkedin, $facebook, $twitter, $agentId
                );
                
                if ($stmt->execute()) {
                    $_SESSION['name'] = $name;
                    $_SESSION['email'] = $email;
                    setFlashMessage('success', 'Profile updated successfully');
                    header('Location: profile.php');
                    exit();
                } else {
                    $errors[] = 'Failed to update profile: ' . $stmt->error;
                    logError('Profile Update', 'Failed to update profile', ['error' => $stmt->error, 'user_id' => $agentId]);
                }
                $stmt->close();
            }
        } else {
            // Profile fields don't exist, use basic update
            $sql = "UPDATE users SET name = ?, email = ?, contact = ?, address = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'Database error: ' . $conn->error;
            } else {
                $stmt->bind_param('ssssi', $name, $email, $contact, $address, $agentId);
                
                if ($stmt->execute()) {
                    $_SESSION['name'] = $name;
                    $_SESSION['email'] = $email;
                    $errors[] = 'Profile updated, but extended fields are not available. Please run the database migration.';
                } else {
                    $errors[] = 'Failed to update profile: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
    }
    
    // Refresh profile data
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $agentId);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php 
                $flashMessage = getFlashMessage();
                if ($flashMessage): 
                    $bgColor = $flashMessage['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
                ?>
                    <div class="<?php echo $bgColor; ?> px-4 py-3 rounded mb-4 border">
                        <?php echo e($flashMessage['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white shadow rounded-lg">
                    <form method="POST" enctype="multipart/form-data" class="p-6">
                        <!-- Profile Picture Section -->
                        <div class="mb-8 text-center">
                            <div class="mb-4">
                                <?php if (!empty($profile['profile_picture'])): ?>
                                    <img src="../assets/images/uploads/profiles/<?php echo e($profile['profile_picture']); ?>" 
                                         alt="Profile Picture" 
                                         class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-blue-500">
                                <?php else: ?>
                                    <div class="w-32 h-32 rounded-full mx-auto bg-gray-300 flex items-center justify-center border-4 border-gray-400">
                                        <svg class="w-16 h-16 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <label class="cursor-pointer inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                <span>Change Profile Picture</span>
                                <input type="file" name="profile_picture" accept="image/*" class="hidden">
                            </label>
                            <p class="text-sm text-gray-500 mt-2">JPG, PNG or WebP. Max 5MB</p>
                        </div>

                        <!-- Basic Information -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Basic Information</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                    <input type="text" name="name" value="<?php echo e($profile['name']); ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                    <input type="email" name="email" value="<?php echo e($profile['email']); ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                    <input type="text" name="contact" value="<?php echo e($profile['contact'] ?? ''); ?>"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                    <input type="text" name="phone" value="<?php echo e($profile['phone'] ?? ''); ?>"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp</label>
                                    <input type="text" name="whatsapp" value="<?php echo e($profile['whatsapp'] ?? ''); ?>"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">License Number</label>
                                    <input type="text" name="license_number" value="<?php echo e($profile['license_number'] ?? ''); ?>"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Professional Information</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Specialization</label>
                                    <input type="text" name="specialization" value="<?php echo e($profile['specialization'] ?? ''); ?>"
                                           placeholder="e.g., Residential, Commercial, Luxury Properties"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Years of Experience</label>
                                    <input type="number" name="experience_years" value="<?php echo e($profile['experience_years'] ?? ''); ?>" min="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                                <textarea name="bio" rows="4" 
                                          placeholder="Tell clients about yourself, your experience, and what makes you unique..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo e($profile['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Address Information</h2>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Personal Address</label>
                                    <textarea name="address" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo e($profile['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Office Address</label>
                                    <textarea name="office_address" rows="2"
                                              placeholder="Your office or business address (visible to clients)"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo e($profile['office_address'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media & Website -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold mb-4 text-gray-800">Online Presence</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                                    <input type="url" name="website" value="<?php echo e($profile['website'] ?? ''); ?>"
                                           placeholder="https://yourwebsite.com"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">LinkedIn</label>
                                    <input type="url" name="linkedin" value="<?php echo e($profile['linkedin'] ?? ''); ?>"
                                           placeholder="https://linkedin.com/in/yourprofile"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                                    <input type="url" name="facebook" value="<?php echo e($profile['facebook'] ?? ''); ?>"
                                           placeholder="https://facebook.com/yourprofile"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
                                    <input type="url" name="twitter" value="<?php echo e($profile['twitter'] ?? ''); ?>"
                                           placeholder="https://twitter.com/yourhandle"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4">
                            <a href="dashboard.php" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
