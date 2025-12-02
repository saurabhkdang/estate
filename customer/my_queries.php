<?php
/**
 * Customer Query History
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

$user = getCurrentUser();
$pageTitle = 'My Queries - Property Bazzar';

// Get flash message if any
$flashMessage = getFlashMessage();

try {
    // Get database connection
    $conn = getDBConnection();
    
    // Fetch all queries for the current user
    $sql = "SELECT id, message, response, status, created_at, answered_at 
            FROM queries 
            WHERE user_id = ? 
            ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $queries = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
} catch (Exception $e) {
    logError('Query History', $e->getMessage(), [
        'user_id' => $user['id']
    ]);
    $queries = [];
    $flashMessage = ['type' => 'error', 'message' => 'Failed to load queries. Please try again later.'];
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
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">My Queries</h1>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="text-blue-600 hover:text-blue-800">Dashboard</a>
                    <span class="text-gray-700">Welcome, <?php echo e($user['name']); ?></span>
                    <a href="../auth/logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Flash Message -->
                <?php if ($flashMessage): ?>
                <div class="mb-4 p-4 rounded-lg <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo e($flashMessage['message']); ?>
                </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-900">Your Query History</h2>
                    <a href="contact.php" class="px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Submit New Query
                    </a>
                </div>

                <!-- Queries List -->
                <?php if (empty($queries)): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-12 sm:px-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No queries yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by submitting your first query.</p>
                        <div class="mt-6">
                            <a href="contact.php" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                Submit Query
                            </a>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($queries as $query): ?>
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <!-- Query Header -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo $query['status'] === 'answered' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800'; ?>">
                                            <?php echo e(ucfirst($query['status'])); ?>
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            Submitted on <?php echo e(formatDate($query['created_at'], 'M d, Y h:i A')); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Query Message -->
                            <div class="mb-4">
                                <h3 class="text-sm font-medium text-gray-700 mb-2">Your Message:</h3>
                                <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($query['message']); ?></p>
                            </div>

                            <!-- Response (if answered) -->
                            <?php if ($query['status'] === 'answered' && !empty($query['response'])): ?>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-sm font-medium text-gray-700">Response:</h3>
                                    <span class="text-xs text-gray-500">
                                        Answered on <?php echo e(formatDate($query['answered_at'], 'M d, Y h:i A')); ?>
                                    </span>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-md p-4">
                                    <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($query['response']); ?></p>
                                </div>
                            </div>
                            <?php elseif ($query['status'] === 'open'): ?>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <p class="text-sm text-gray-500 italic">Waiting for response from our team...</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
