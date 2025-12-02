<?php
/**
 * Admin Dashboard
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

$user = getCurrentUser();
$pageTitle = 'Admin Dashboard - Property Bazzar';

// Get database connection
$conn = getDBConnection();

// Get statistics
// Total users by role
$sql = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$result = $conn->query($sql);
$userStats = [];
while ($row = $result->fetch_assoc()) {
    $userStats[$row['role']] = $row['count'];
}

// Total properties by status
$sql = "SELECT status, COUNT(*) as count FROM properties GROUP BY status";
$result = $conn->query($sql);
$propertyStats = [];
while ($row = $result->fetch_assoc()) {
    $propertyStats[$row['status']] = $row['count'];
}

// Total transactions by status
$sql = "SELECT status, COUNT(*) as count FROM transactions GROUP BY status";
$result = $conn->query($sql);
$transactionStats = [];
while ($row = $result->fetch_assoc()) {
    $transactionStats[$row['status']] = $row['count'];
}

// Pending verifications
$sql = "SELECT COUNT(*) as count FROM properties WHERE verification_status = 'pending'";
$result = $conn->query($sql);
$pendingVerifications = $result->fetch_assoc()['count'];

// Recent registrations (last 7 days)
$sql = "SELECT u.*, DATE_FORMAT(u.created_at, '%M %d, %Y') as formatted_date 
        FROM users u 
        ORDER BY u.created_at DESC 
        LIMIT 5";
$result = $conn->query($sql);
$recentUsers = $result->fetch_all(MYSQLI_ASSOC);

// Recent properties (last 7 days)
$sql = "SELECT p.*, u.name as owner_name, DATE_FORMAT(p.created_at, '%M %d, %Y') as formatted_date 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        ORDER BY p.created_at DESC 
        LIMIT 5";
$result = $conn->query($sql);
$recentProperties = $result->fetch_all(MYSQLI_ASSOC);

// Recent transactions (last 7 days)
$sql = "SELECT t.*, p.title as property_title, u1.name as buyer_name, u2.name as agent_name,
        DATE_FORMAT(t.created_at, '%M %d, %Y') as formatted_date 
        FROM transactions t 
        JOIN properties p ON t.property_id = p.id 
        JOIN users u1 ON t.buyer_id = u1.id 
        JOIN users u2 ON t.agent_id = u2.id 
        ORDER BY t.created_at DESC 
        LIMIT 5";
$result = $conn->query($sql);
$recentTransactions = $result->fetch_all(MYSQLI_ASSOC);

// Total transaction value
$sql = "SELECT SUM(price) as total FROM transactions WHERE status = 'completed'";
$result = $conn->query($sql);
$totalTransactionValue = $result->fetch_assoc()['total'] ?? 0;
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
                <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Users -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            <?php echo array_sum($userStats); ?>
                                        </dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Admin: <?php echo $userStats['admin'] ?? 0; ?> | 
                                            Agent: <?php echo $userStats['agent'] ?? 0; ?> | 
                                            Customer: <?php echo $userStats['customer'] ?? 0; ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Properties -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Properties</dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            <?php echo array_sum($propertyStats); ?>
                                        </dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Available: <?php echo $propertyStats['available'] ?? 0; ?> | 
                                            Sold: <?php echo $propertyStats['sold'] ?? 0; ?> | 
                                            Rented: <?php echo $propertyStats['rented'] ?? 0; ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Transactions -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Transactions</dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            <?php echo array_sum($transactionStats); ?>
                                        </dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Completed: <?php echo $transactionStats['completed'] ?? 0; ?> | 
                                            Pending: <?php echo $transactionStats['pending'] ?? 0; ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Verifications -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Pending Verifications</dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            <?php echo $pendingVerifications; ?>
                                        </dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Transaction Value: <?php echo formatPrice($totalTransactionValue); ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <a href="manage_users.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Manage Users</h3>
                        <p class="text-sm text-gray-500">View and manage all platform users</p>
                    </a>
                    
                    <a href="manage_properties.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Verify Properties</h3>
                        <p class="text-sm text-gray-500">Review and approve property listings</p>
                    </a>
                    
                    <a href="manage_loans.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Manage Loans</h3>
                        <p class="text-sm text-gray-500">Process loan applications</p>
                    </a>
                    
                    <a href="manage_queries.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Respond to Queries</h3>
                        <p class="text-sm text-gray-500">Answer customer questions</p>
                    </a>
                    
                    <a href="view_deals.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">View Deals</h3>
                        <p class="text-sm text-gray-500">Monitor all transactions</p>
                    </a>
                    
                    <a href="manage_rentals.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Manage Rentals</h3>
                        <p class="text-sm text-gray-500">Handle rental properties</p>
                    </a>
                </div>

                <!-- Recent Activities -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Recent Registrations -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Registrations</h3>
                            <?php if (empty($recentUsers)): ?>
                                <p class="text-sm text-gray-500">No recent registrations</p>
                            <?php else: ?>
                                <div class="space-y-3">
                                    <?php foreach ($recentUsers as $recentUser): ?>
                                        <div class="flex items-center justify-between border-b pb-2">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900"><?php echo e($recentUser['name']); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo e($recentUser['email']); ?></p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                    <?php echo e(ucfirst($recentUser['role'])); ?>
                                                </span>
                                                <p class="text-xs text-gray-500 mt-1"><?php echo e($recentUser['formatted_date']); ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Properties -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Properties</h3>
                            <?php if (empty($recentProperties)): ?>
                                <p class="text-sm text-gray-500">No recent properties</p>
                            <?php else: ?>
                                <div class="space-y-3">
                                    <?php foreach ($recentProperties as $property): ?>
                                        <div class="flex items-center justify-between border-b pb-2">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900"><?php echo e(truncateText($property['title'], 30)); ?></p>
                                                <p class="text-xs text-gray-500">by <?php echo e($property['owner_name']); ?></p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                    <?php echo $property['verification_status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                              ($property['verification_status'] === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                                    <?php echo e(ucfirst($property['verification_status'])); ?>
                                                </span>
                                                <p class="text-xs text-gray-500 mt-1"><?php echo e($property['formatted_date']); ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Transactions</h3>
                            <?php if (empty($recentTransactions)): ?>
                                <p class="text-sm text-gray-500">No recent transactions</p>
                            <?php else: ?>
                                <div class="space-y-3">
                                    <?php foreach ($recentTransactions as $transaction): ?>
                                        <div class="flex items-center justify-between border-b pb-2">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900"><?php echo e(truncateText($transaction['property_title'], 25)); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo e($transaction['buyer_name']); ?></p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-semibold text-gray-900"><?php echo formatPrice($transaction['price']); ?></p>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                    <?php echo $transaction['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                                              ($transaction['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                                    <?php echo e(ucfirst($transaction['status'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
