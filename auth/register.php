<?php
/**
 * User Registration Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getUserRole();
    redirect("../{$role}/dashboard.php");
}

$errors = [];
$formData = [];

// Handle form submission
if (isPostRequest()) {
    // Validate CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrfToken)) {
        $errors['csrf'] = 'Invalid security token. Please try again.';
    } else {
        // Get form data
        $formData = [
            'name' => getPost('name', ''),
            'email' => getPost('email', ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'role' => getPost('role', ''),
            'contact' => getPost('contact', ''),
            'address' => getPost('address', '')
        ];
        
        // Validate required fields
        $requiredFields = [
            'name' => $formData['name'],
            'email' => $formData['email'],
            'password' => $formData['password'],
            'role' => $formData['role']
        ];
        
        $errors = validateRequiredFields($requiredFields);
        
        // Validate email format
        if (empty($errors['email']) && !validateEmail($formData['email'])) {
            $errors['email'] = 'Invalid email format';
        }
        
        // Validate password complexity
        if (empty($errors['password']) && !validatePassword($formData['password'])) {
            $errors['password'] = 'Password must be at least 8 characters with uppercase, lowercase, and number';
        }
        
        // Validate password confirmation
        if (empty($errors['password']) && $formData['password'] !== $formData['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        // Validate role
        $validRoles = ['admin', 'agent', 'customer'];
        if (empty($errors['role']) && !in_array($formData['role'], $validRoles)) {
            $errors['role'] = 'Invalid role selected';
        }
        
        // Validate contact if provided
        if (!empty($formData['contact']) && !validatePhone($formData['contact'])) {
            $errors['contact'] = 'Invalid phone number format';
        }
        
        // If no errors, proceed with registration
        if (empty($errors)) {
            try {
                $conn = getDBConnection();
                
                // Check if email already exists
                $checkSql = "SELECT id FROM users WHERE email = ?";
                $checkStmt = $conn->prepare($checkSql);
                $checkStmt->bind_param('s', $formData['email']);
                $checkStmt->execute();
                $checkStmt->store_result();
                
                if ($checkStmt->num_rows > 0) {
                    $errors['email'] = 'Email already registered';
                    $checkStmt->close();
                } else {
                    $checkStmt->close();
                    
                    // Hash password
                    $hashedPassword = hashPassword($formData['password']);
                    
                    // Insert new user
                    $insertSql = "INSERT INTO users (name, email, password, role, contact, address) VALUES (?, ?, ?, ?, ?, ?)";
                    $insertStmt = $conn->prepare($insertSql);
                    
                    if (!$insertStmt) {
                        throw new Exception('Database error occurred');
                    }
                    
                    $insertStmt->bind_param(
                        'ssssss',
                        $formData['name'],
                        $formData['email'],
                        $hashedPassword,
                        $formData['role'],
                        $formData['contact'],
                        $formData['address']
                    );
                    
                    if ($insertStmt->execute()) {
                        $insertStmt->close();
                        setFlashMessage('success', 'Registration successful! Please login.');
                        redirect('login.php');
                    } else {
                        throw new Exception('Registration failed');
                    }
                }
            } catch (Exception $e) {
                logError('Registration', $e->getMessage(), $formData);
                $errors['general'] = 'Registration failed. Please try again later.';
            }
        }
    }
}

// Get page title
$pageTitle = 'Register - Property Bazzar';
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
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Create your account
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="login.php" class="font-medium text-blue-600 hover:text-blue-500">
                        Sign in
                    </a>
                </p>
            </div>
            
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
            
            <form class="mt-8 space-y-6" method="POST" action="register.php" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                
                <div class="rounded-md shadow-sm space-y-4">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                        <input 
                            id="name" 
                            name="name" 
                            type="text" 
                            required 
                            maxlength="255"
                            value="<?php echo e($formData['name'] ?? ''); ?>"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter your full name">
                        <?php if (!empty($errors['name'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['name']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required 
                            maxlength="255"
                            value="<?php echo e($formData['email'] ?? ''); ?>"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter your email">
                        <?php if (!empty($errors['email'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['email']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            required 
                            minlength="8"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter password">
                        <p class="mt-1 text-xs text-gray-500">Min 8 characters with uppercase, lowercase, and number</p>
                        <?php if (!empty($errors['password'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['password']); ?></p>
                        <?php endif; ?>
                        <div id="passwordStrength" class="mt-2 h-2 bg-gray-200 rounded"></div>
                    </div>
                    
                    <!-- Confirm Password -->
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password *</label>
                        <input 
                            id="confirm_password" 
                            name="confirm_password" 
                            type="password" 
                            required 
                            minlength="8"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Confirm password">
                        <?php if (!empty($errors['confirm_password'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['confirm_password']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Register As *</label>
                        <select 
                            id="role" 
                            name="role" 
                            required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Select role</option>
                            <option value="customer" <?php echo ($formData['role'] ?? '') === 'customer' ? 'selected' : ''; ?>>Customer</option>
                            <option value="agent" <?php echo ($formData['role'] ?? '') === 'agent' ? 'selected' : ''; ?>>Agent</option>
                            <option value="admin" <?php echo ($formData['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                        <?php if (!empty($errors['role'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['role']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Contact -->
                    <div>
                        <label for="contact" class="block text-sm font-medium text-gray-700">Contact Number</label>
                        <input 
                            id="contact" 
                            name="contact" 
                            type="tel" 
                            maxlength="20"
                            value="<?php echo e($formData['contact'] ?? ''); ?>"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter contact number">
                        <?php if (!empty($errors['contact'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['contact']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea 
                            id="address" 
                            name="address" 
                            rows="3"
                            maxlength="500"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter your address"><?php echo e($formData['address'] ?? ''); ?></textarea>
                        <?php if (!empty($errors['address'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['address']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <button 
                        type="submit"
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/validation.js"></script>
</body>
</html>
