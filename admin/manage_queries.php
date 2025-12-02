<?php
/**
 * Admin Query Management Interface
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

$user = getCurrentUser();
$pageTitle = 'Manage Queries - Property Bazzar';

// Get flash message if any
$flashMessage = getFlashMessage();

// Get filter parameter (default to 'open')
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'open';
$validStatuses = ['open', 'answered', 'all'];
if (!in_array($statusFilter, $validStatuses)) {
    $statusFilter = 'open';
}

try {
    // Get database connection
    $conn = getDBConnection();
    
    // Build query based on filter
    if ($statusFilter === 'all') {
        $sql = "SELECT q.id, q.message, q.response, q.status, q.created_at, q.answered_at,
                       u.name as customer_name, u.email as customer_email
                FROM queries q
                INNER JOIN users u ON q.user_id = u.id
                ORDER BY 
                    CASE WHEN q.status = 'open' THEN 0 ELSE 1 END,
                    q.created_at DESC";
        $stmt = $conn->prepare($sql);
    } else {
        $sql = "SELECT q.id, q.message, q.response, q.status, q.created_at, q.answered_at,
                       u.name as customer_name, u.email as customer_email
                FROM queries q
                INNER JOIN users u ON q.user_id = u.id
                WHERE q.status = ?
                ORDER BY q.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $statusFilter);
    }
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $queries = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Get counts for each status
    $countSql = "SELECT 
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
                    SUM(CASE WHEN status = 'answered' THEN 1 ELSE 0 END) as answered_count,
                    COUNT(*) as total_count
                 FROM queries";
    $countResult = $conn->query($countSql);
    $counts = $countResult->fetch_assoc();
    
} catch (Exception $e) {
    logError('Query Management', $e->getMessage(), [
        'admin_id' => $user['id']
    ]);
    $queries = [];
    $counts = ['open_count' => 0, 'answered_count' => 0, 'total_count' => 0];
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
                <h1 class="text-3xl font-bold text-gray-900">Manage Queries</h1>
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

                <!-- Filter Tabs -->
                <div class="mb-6">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8">
                            <a href="?status=open" class="<?php echo $statusFilter === 'open' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                Open Queries
                                <span class="ml-2 py-0.5 px-2 rounded-full text-xs font-medium <?php echo $statusFilter === 'open' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-900'; ?>">
                                    <?php echo e($counts['open_count']); ?>
                                </span>
                            </a>
                            <a href="?status=answered" class="<?php echo $statusFilter === 'answered' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                Answered Queries
                                <span class="ml-2 py-0.5 px-2 rounded-full text-xs font-medium <?php echo $statusFilter === 'answered' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-900'; ?>">
                                    <?php echo e($counts['answered_count']); ?>
                                </span>
                            </a>
                            <a href="?status=all" class="<?php echo $statusFilter === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                All Queries
                                <span class="ml-2 py-0.5 px-2 rounded-full text-xs font-medium <?php echo $statusFilter === 'all' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-900'; ?>">
                                    <?php echo e($counts['total_count']); ?>
                                </span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Queries List -->
                <?php if (empty($queries)): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-12 sm:px-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No queries found</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <?php if ($statusFilter === 'open'): ?>
                                There are no open queries at the moment.
                            <?php elseif ($statusFilter === 'answered'): ?>
                                No queries have been answered yet.
                            <?php else: ?>
                                No queries have been submitted yet.
                            <?php endif; ?>
                        </p>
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
                                    <div class="flex items-center space-x-3 mb-2">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo $query['status'] === 'answered' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800'; ?>">
                                            <?php echo e(ucfirst($query['status'])); ?>
                                        </span>
                                        <span class="text-sm font-medium text-gray-900">
                                            <?php echo e($query['customer_name']); ?>
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            (<?php echo e($query['customer_email']); ?>)
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        Submitted on <?php echo e(formatDate($query['created_at'], 'M d, Y h:i A')); ?>
                                    </span>
                                </div>
                                <?php if ($query['status'] === 'open'): ?>
                                <button 
                                    onclick="openResponseModal(<?php echo e($query['id']); ?>, '<?php echo e(addslashes($query['customer_name'])); ?>')"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                >
                                    Respond
                                </button>
                                <?php endif; ?>
                            </div>

                            <!-- Query Message -->
                            <div class="mb-4">
                                <h3 class="text-sm font-medium text-gray-700 mb-2">Customer Message:</h3>
                                <p class="text-gray-900 whitespace-pre-wrap bg-gray-50 p-3 rounded-md"><?php echo e($query['message']); ?></p>
                            </div>

                            <!-- Response (if answered) -->
                            <?php if ($query['status'] === 'answered' && !empty($query['response'])): ?>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-sm font-medium text-gray-700">Your Response:</h3>
                                    <span class="text-xs text-gray-500">
                                        Answered on <?php echo e(formatDate($query['answered_at'], 'M d, Y h:i A')); ?>
                                    </span>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-md p-3">
                                    <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($query['response']); ?></p>
                                </div>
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

    <!-- Response Modal -->
    <div id="responseModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">
                    Respond to Query from <span id="modalCustomerName" class="text-blue-600"></span>
                </h3>
                <form id="responseForm" action="../api/respond_query.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">
                    <input type="hidden" name="query_id" id="modalQueryId" value="">
                    
                    <div class="mb-4">
                        <label for="response" class="block text-sm font-medium text-gray-700 mb-2">
                            Your Response <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="response" 
                            name="response" 
                            rows="6" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter your response here..."
                        ></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button 
                            type="button" 
                            onclick="closeResponseModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Submit Response
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openResponseModal(queryId, customerName) {
            document.getElementById('modalQueryId').value = queryId;
            document.getElementById('modalCustomerName').textContent = customerName;
            document.getElementById('response').value = '';
            document.getElementById('responseModal').classList.remove('hidden');
        }

        function closeResponseModal() {
            document.getElementById('responseModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('responseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeResponseModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeResponseModal();
            }
        });
    </script>
</body>
</html>
