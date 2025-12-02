<?php
/**
 * Contact/Query Submission Form
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

$user = getCurrentUser();
$pageTitle = 'Submit Query - Property Bazzar';

// Get flash message if any
$flashMessage = getFlashMessage();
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
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">Submit Query</h1>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="text-blue-600 hover:text-blue-800">Dashboard</a>
                    <span class="text-gray-700">Welcome, <?php echo e($user['name']); ?></span>
                    <a href="../auth/logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Flash Message -->
                <?php if ($flashMessage): ?>
                <div class="mb-4 p-4 rounded-lg <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo e($flashMessage['message']); ?>
                </div>
                <?php endif; ?>

                <!-- Query Submission Form -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h2 class="text-xl font-semibold mb-4">Contact Us</h2>
                        <p class="text-gray-600 mb-6">Have a question or need assistance? Send us a message and we'll get back to you as soon as possible.</p>
                        
                        <form id="queryForm" action="../api/submit_query.php" method="POST" class="space-y-4">
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                            
                            <!-- Message Field -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Your Message <span class="text-red-500">*</span>
                                </label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="6" 
                                    maxlength="1000"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter your message here (max 1000 characters)..."
                                ></textarea>
                                <div class="mt-1 flex justify-between items-center">
                                    <span id="charCount" class="text-sm text-gray-500">0 / 1000 characters</span>
                                    <span id="messageError" class="text-sm text-red-600"></span>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex items-center justify-between">
                                <a href="my_queries.php" class="text-blue-600 hover:text-blue-800">View My Queries</a>
                                <button 
                                    type="submit" 
                                    id="submitBtn"
                                    class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Submit Query
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Text -->
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-blue-900 mb-2">Need Help?</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Our team typically responds within 24-48 hours</li>
                        <li>• For urgent matters, please call our support line</li>
                        <li>• You can track your queries in the "My Queries" section</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <!-- Client-side Validation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('queryForm');
            const messageField = document.getElementById('message');
            const charCount = document.getElementById('charCount');
            const messageError = document.getElementById('messageError');
            const submitBtn = document.getElementById('submitBtn');

            // Character counter
            messageField.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length} / 1000 characters`;
                
                if (length > 1000) {
                    charCount.classList.add('text-red-600');
                    charCount.classList.remove('text-gray-500');
                } else {
                    charCount.classList.remove('text-red-600');
                    charCount.classList.add('text-gray-500');
                }
            });

            // Form validation
            form.addEventListener('submit', function(e) {
                messageError.textContent = '';
                
                const message = messageField.value.trim();
                
                // Validate message
                if (message.length === 0) {
                    e.preventDefault();
                    messageError.textContent = 'Message is required';
                    messageField.focus();
                    return false;
                }
                
                if (message.length > 1000) {
                    e.preventDefault();
                    messageError.textContent = 'Message must not exceed 1000 characters';
                    messageField.focus();
                    return false;
                }
                
                // Disable submit button to prevent double submission
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            });
        });
    </script>
</body>
</html>
