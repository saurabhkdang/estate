<?php
/**
 * Change Password Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require user to be logged in
requireLogin();

$errors = [];
$success = false;

// Handle form submission
if (isPostRequest()) {
    // Validate CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrfToken)) {
        $errors['csrf'] = 'Invalid security token. Please try again.';
    } else {
        // Get form data
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate required fields
        if (empty($currentPassword)) {
            $errors['current_password'] = 'Current password is required';
        }
        
        if (empty($newPassword)) {
            $errors['new_password'] = 'New password is required';
        } elseif (!validatePassword($newPassword)) {
            $errors['new_password'] = 'Password must be at least 8 characters with uppercase, lowercase, and number';
        }
        
        if (empty($confirmPassword)) {
            $errors['confirm_password'] = 'Please confirm your new password';
        } elseif ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        // Check if new password is same as current
        if (!empty($newPassword) && $newPassword === $currentPassword) {
            $errors['new_password'] = 'New password must be different from current password';
        }
        
        // If no validation errors, proceed with password change
        if (empty($errors)) {
            try {
                $conn = getDBConnection();
                $user = getCurrentUser();
                $userId = $user['id'];
                
                // Verify current password
                $sql = "SELECT password FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception('Database error occurred');
                }
                
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $userData = $result->fetch_assoc();
                    $stmt->close();
                    
                    // Verify current password
                    if (!verifyPassword($currentPassword, $userData['password'])) {
                        $errors['current_password'] = 'Current password is incorrect';
                    } else {
                        // Hash new password
                        $hashedPassword = hashPassword($newPassword);
                        
                        // Update password
                        $updateSql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
                        $updateStmt = $conn->prepare($updateSql);
                        
                        if (!$updateStmt) {
                            throw new Exception('Database error occurred');
                        }
                        
                        $updateStmt->bind_param('si', $hashedPassword, $userId);
                        
                        if ($updateStmt->execute()) {
                            $updateStmt->close();
                            
                            // Log password change
                            logUserActivity('Password changed', ['user_id' => $userId]);
                            
                            $success = true;
                            setFlashMessage('success', 'Password changed successfully!');
                            
                            // Regenerate session for security
                            regenerateSessionAfterLogin();
                        } else {
                            throw new Exception('Failed to update password');
                        }
                    }
                } else {
                    throw new Exception('User not found');
                }
            } catch (Exception $e) {
                logError('Password Change', $e->getMessage(), ['user_id' => $userId ?? null]);
                $errors['general'] = 'Failed to change password. Please try again later.';
            }
        }
    }
}

// Get current user for display
$currentUser = getCurrentUser();
$userRole = $currentUser['role'];

// Get page title
$pageTitle = 'Change Password - Property Bazzar';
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
    
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Change Password
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Update your account password
                </p>
            </div>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    Password changed successfully! You can now use your new password to login.
                </div>
                <div class="text-center">
                    <a href="../<?php echo e($userRole); ?>/dashboard.php" class="text-blue-600 hover:text-blue-500">
                        Return to Dashboard
                    </a>
                </div>
            <?php else: ?>
                <?php if (!empty($errors['general'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?php echo e($errors['general']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors['csrf'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?php echo e($errors['csrf']); ?>
                    </div>
                <?php endif; ?>
                
                <form class="mt-8 space-y-6" method="POST" action="change_password.php" id="changePasswordForm">
                    <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                    
                    <div class="rounded-md shadow-sm space-y-4">
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password *</label>
                            <input 
                                id="current_password" 
                                name="current_password" 
                                type="password" 
                                required 
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Enter current password">
                            <?php if (!empty($errors['current_password'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($errors['current_password']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700">New Password *</label>
                            <input 
                                id="new_password" 
                                name="new_password" 
                                type="password" 
                                required 
                                minlength="8"
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Enter new password">
                            <p class="mt-1 text-xs text-gray-500">Min 8 characters with uppercase, lowercase, and number</p>
                            <?php if (!empty($errors['new_password'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($errors['new_password']); ?></p>
                            <?php endif; ?>
                            <div id="passwordStrength" class="mt-2 h-2 bg-gray-200 rounded"></div>
                        </div>
                        
                        <!-- Confirm New Password -->
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm New Password *</label>
                            <input 
                                id="confirm_password" 
                                name="confirm_password" 
                                type="password" 
                                required 
                                minlength="8"
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Confirm new password">
                            <?php if (!empty($errors['confirm_password'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($errors['confirm_password']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <button 
                            type="submit"
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Change Password
                        </button>
                    </div>
                </form>
                
                <div class="text-center">
                    <a href="../<?php echo e($userRole); ?>/dashboard.php" class="text-sm text-gray-600 hover:text-gray-900">
                        ← Back to Dashboard
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Password strength indicator for new password
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('new_password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const passwordStrength = document.getElementById('passwordStrength');
            
            if (passwordInput && passwordStrength) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    
                    if (password.length >= 8) strength++;
                    if (password.length >= 12) strength++;
                    if (/[a-z]/.test(password)) strength++;
                    if (/[A-Z]/.test(password)) strength++;
                    if (/[0-9]/.test(password)) strength++;
                    if (/[^a-zA-Z0-9]/.test(password)) strength++;
                    
                    let color = '';
                    let width = '0%';
                    
                    if (strength <= 2) {
                        color = 'bg-red-500';
                        width = '33%';
                    } else if (strength <= 4) {
                        color = 'bg-yellow-500';
                        width = '66%';
                    } else {
                        color = 'bg-green-500';
                        width = '100%';
                    }
                    
                    passwordStrength.className = `mt-2 h-2 rounded transition-all ${color}`;
                    passwordStrength.style.width = width;
                });
            }
            
            // Password confirmation validation
            if (confirmPasswordInput && passwordInput) {
                confirmPasswordInput.addEventListener('input', function() {
                    if (this.value !== passwordInput.value) {
                        this.setCustomValidity('Passwords do not match');
                    } else {
                        this.setCustomValidity('');
                    }
                });
                
                passwordInput.addEventListener('input', function() {
                    if (confirmPasswordInput.value && confirmPasswordInput.value !== this.value) {
                        confirmPasswordInput.setCustomValidity('Passwords do not match');
                    } else {
                        confirmPasswordInput.setCustomValidity('');
                    }
                });
            }
        });
    </script>
</body>
</html>
