<?php
/**
 * User Logout Handler
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

// Ensure user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// For GET requests, show confirmation page
if (isGetRequest()) {
    $pageTitle = 'Logout - Property Bazzar';
    $user = getCurrentUser();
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
                <div class="bg-white shadow-md rounded-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Confirm Logout</h2>
                    <p class="text-gray-600 mb-6">
                        Are you sure you want to logout, <?php echo e($user['name']); ?>?
                    </p>
                    
                    <form method="POST" action="logout.php" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                        
                        <div class="flex space-x-4">
                            <button 
                                type="submit"
                                class="flex-1 py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Yes, Logout
                            </button>
                            
                            <a 
                                href="../<?php echo e($user['role']); ?>/dashboard.php"
                                class="flex-1 py-2 px-4 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 text-center">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Handle POST request (actual logout)
if (isPostRequest()) {
    // Validate CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!validateCSRFToken($csrfToken)) {
        logError('Security', 'Invalid CSRF token on logout', [
            'user_id' => $_SESSION['user_id'] ?? null
        ]);
        
        setFlashMessage('error', 'Invalid security token. Please try again.');
        redirect('login.php');
    }
    
    // Log the logout
    $userId = $_SESSION['user_id'] ?? null;
    $userEmail = $_SESSION['email'] ?? null;
    
    logError('Auth', 'User logged out', [
        'user_id' => $userId,
        'email' => $userEmail
    ]);
    
    // Clear remember me cookie if it exists
    if (isset($_COOKIE['remember_email'])) {
        setcookie('remember_email', '', time() - 3600, '/', '', true, true);
    }
    
    // Destroy session
    destroySession();
    
    // Set flash message
    setFlashMessage('success', 'You have been logged out successfully.');
    
    // Redirect to login page
    redirect('login.php');
}

// If neither GET nor POST, redirect to login
redirect('login.php');

