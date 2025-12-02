<?php
/**
 * User Login Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getUserRole();
    redirect("../{$role}/dashboard.php");
}

$errors = [];
$email = '';
$rememberMe = false;

// Check for remember me cookie
if (isset($_COOKIE['remember_email'])) {
    $email = $_COOKIE['remember_email'];
    $rememberMe = true;
}

// Handle form submission
if (isPostRequest()) {
    // Validate CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrfToken)) {
        $errors['csrf'] = 'Invalid security token. Please try again.';
    } else {
        // Get form data
        $email = sanitizeEmail($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $rememberMe = isset($_POST['remember_me']);
        
        // Validate required fields
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!validateEmail($email)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        }
        
        // If no validation errors, attempt authentication
        if (empty($errors)) {
            try {
                $conn = getDBConnection();
                
                // Query user by email
                $sql = "SELECT id, name, email, password, role, is_active FROM users WHERE email = ?";
                $stmt = $conn->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception('Database error occurred');
                }
                
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    // Check if account is active
                    if (!$user['is_active']) {
                        $errors['general'] = 'Your account has been deactivated. Please contact support.';
                    } 
                    // Verify password
                    elseif (verifyPassword($password, $user['password'])) {
                        // Password is correct, create session
                        createUserSession($user);
                        
                        // Handle remember me
                        if ($rememberMe) {
                            // Set cookie for 30 days
                            setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/', '', true, true);
                        } else {
                            // Clear remember me cookie if unchecked
                            if (isset($_COOKIE['remember_email'])) {
                                setcookie('remember_email', '', time() - 3600, '/', '', true, true);
                            }
                        }
                        
                        // Log successful login
                        logError('Auth', 'User logged in successfully', ['user_id' => $user['id'], 'email' => $email]);
                        
                        // Check for redirect parameter
                        $redirectUrl = $_GET['redirect'] ?? '';
                        if (!empty($redirectUrl)) {
                            // Sanitize and validate redirect URL
                            $redirectUrl = filter_var($redirectUrl, FILTER_SANITIZE_URL);
                            // Only allow internal redirects
                            if (strpos($redirectUrl, '/') === 0 || strpos($redirectUrl, 'http') === false) {
                                redirect($redirectUrl);
                            }
                        }
                        
                        // Default redirect based on role
                        $role = $user['role'];
                        redirect("../{$role}/dashboard.php");
                    } else {
                        // Invalid password
                        $errors['general'] = 'Invalid email or password';
                        logError('Auth', 'Failed login attempt - invalid password', ['email' => $email]);
                    }
                } else {
                    // User not found
                    $errors['general'] = 'Invalid email or password';
                    logError('Auth', 'Failed login attempt - user not found', ['email' => $email]);
                }
                
                $stmt->close();
            } catch (Exception $e) {
                logError('Login', $e->getMessage(), ['email' => $email]);
                $errors['general'] = 'Login failed. Please try again later.';
            }
        }
    }
}

// Get flash message if any
$flashMessage = getFlashMessage();

// Get page title
$pageTitle = 'Login - Property Bazzar';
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
                    Sign in to your account
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Don't have an account?
                    <a href="register.php" class="font-medium text-blue-600 hover:text-blue-500">
                        Register here
                    </a>
                </p>
            </div>
            
            <?php if ($flashMessage): ?>
                <div class="bg-<?php echo $flashMessage['type'] === 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $flashMessage['type'] === 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $flashMessage['type'] === 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded">
                    <?php echo e($flashMessage['message']); ?>
                </div>
            <?php endif; ?>
            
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
            
            <form class="mt-8 space-y-6" method="POST" action="login.php" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                
                <div class="rounded-md shadow-sm space-y-4">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required 
                            autocomplete="email"
                            value="<?php echo e($email); ?>"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter your email">
                        <?php if (!empty($errors['email'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['email']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            required 
                            autocomplete="current-password"
                            class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                            placeholder="Enter your password">
                        <?php if (!empty($errors['password'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($errors['password']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            id="remember_me" 
                            name="remember_me" 
                            type="checkbox"
                            <?php echo $rememberMe ? 'checked' : ''; ?>
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-gray-900">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                            Forgot password?
                        </a>
                    </div>
                </div>

                <div>
                    <button 
                        type="submit"
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Sign in
                    </button>
                </div>
            </form>
            
            <div class="text-center">
                <a href="../home.php" class="text-sm text-gray-600 hover:text-gray-900">
                    ← Back to home
                </a>
            </div>
        </div>
    </div>

    <script src="../assets/js/validation.js"></script>
</body>
</html>
