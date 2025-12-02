<?php
/**
 * Customer Dashboard
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

$user = getCurrentUser();
$pageTitle = 'Customer Dashboard - Property Bazzar';

// Get database connection
$conn = getDBConnection();
$customerId = $user['id'];

// Get customer statistics
// Total transactions
$sql = "SELECT COUNT(*) as count FROM transactions WHERE buyer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$totalTransactions = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Completed transactions
$sql = "SELECT COUNT(*) as count FROM transactions WHERE buyer_id = ? AND status = 'completed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$completedTransactions = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Pending transactions
$sql = "SELECT COUNT(*) as count FROM transactions WHERE buyer_id = ? AND status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$pendingTransactions = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Total loan applications
$sql = "SELECT COUNT(*) as count FROM loans WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$totalLoans = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Approved loans
$sql = "SELECT COUNT(*) as count FROM loans WHERE user_id = ? AND status = 'approved'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$approvedLoans = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Pending loans
$sql = "SELECT COUNT(*) as count FROM loans WHERE user_id = ? AND status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$pendingLoans = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Total queries
$sql = "SELECT COUNT(*) as count FROM queries WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$totalQueries = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Recent transaction history (last 5)
$sql = "SELECT t.*, p.title as property_title, p.type, p.purpose, p.location,
        u.name as agent_name, DATE_FORMAT(t.created_at, '%M %d, %Y') as formatted_date 
        FROM transactions t 
        JOIN properties p ON t.property_id = p.id 
        JOIN users u ON t.agent_id = u.id 
        WHERE t.buyer_id = ? 
        ORDER BY t.created_at DESC 
        LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$recentTransactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Recent loan applications (last 3)
$sql = "SELECT l.*, DATE_FORMAT(l.created_at, '%M %d, %Y') as formatted_date 
        FROM loans l 
        WHERE l.user_id = ? 
        ORDER BY l.created_at DESC 
        LIMIT 3";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$recentLoans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get available properties count for recommendations
$sql = "SELECT COUNT(*) as count FROM properties 
        WHERE status = 'available' AND verification_status = 'approved'";
$result = $conn->query($sql);
$availableProperties = $result->fetch_assoc()['count'];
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
                <h1 class="text-3xl font-bold text-gray-900">Customer Dashboard</h1>
                <p class="mt-1 text-sm text-gray-600">Welcome back, <?php echo e($user['name']); ?>!</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Transactions -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">My Transactions</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $totalTransactions; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Completed: <?php echo $completedTransactions; ?> | Pending: <?php echo $pendingTransactions; ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loan Applications -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Loan Applications</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $totalLoans; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">
                                            Approved: <?php echo $approvedLoans; ?> | Pending: <?php echo $pendingLoans; ?>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Properties -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Available Properties</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $availableProperties; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">Ready to explore</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- My Queries -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">My Queries</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $totalQueries; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">Support requests</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <a href="browse_properties.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Browse Properties</h3>
                                <p class="text-sm text-gray-500">Find your dream home</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="apply_loan.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Apply for Loan</h3>
                                <p class="text-sm text-gray-500">Get financing</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="my_transactions.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">My Transactions</h3>
                                <p class="text-sm text-gray-500">View purchase history</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="my_queries.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Contact Support</h3>
                                <p class="text-sm text-gray-500">Get help</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Recent Activity Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recent Transactions -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h2 class="text-xl font-semibold mb-4">Recent Transactions</h2>
                            <?php if (empty($recentTransactions)): ?>
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <p class="mt-2 text-gray-500">No transactions yet</p>
                                    <a href="browse_properties.php" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                                        Start browsing properties
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="space-y-4">
                                    <?php foreach ($recentTransactions as $transaction): ?>
                                        <div class="border-b pb-4 last:border-b-0">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h3 class="text-sm font-semibold text-gray-900">
                                                        <?php echo e($transaction['property_title']); ?>
                                                    </h3>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        <?php echo e(ucfirst($transaction['type'])); ?> • 
                                                        <?php echo e(ucfirst($transaction['purpose'])); ?> • 
                                                        <?php echo e($transaction['location']); ?>
                                                    </p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Agent: <?php echo e($transaction['agent_name']); ?>
                                                    </p>
                                                    <p class="text-sm font-semibold text-gray-900 mt-2">
                                                        <?php echo formatPrice($transaction['price']); ?>
                                                    </p>
                                                </div>
                                                <div class="text-right ml-4">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        <?php echo $transaction['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                                                  ($transaction['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                                        <?php echo e(ucfirst($transaction['status'])); ?>
                                                    </span>
                                                    <p class="text-xs text-gray-500 mt-2">
                                                        <?php echo e($transaction['formatted_date']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-4 text-center">
                                    <a href="my_transactions.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                        View all transactions →
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Loan Applications -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h2 class="text-xl font-semibold mb-4">Loan Applications</h2>
                            <?php if (empty($recentLoans)): ?>
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="mt-2 text-gray-500">No loan applications yet</p>
                                    <a href="apply_loan.php" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                                        Apply for a loan
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="space-y-4">
                                    <?php foreach ($recentLoans as $loan): ?>
                                        <div class="border-b pb-4 last:border-b-0">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h3 class="text-sm font-semibold text-gray-900">
                                                        <?php echo e(ucfirst($loan['loan_type'])); ?> Loan
                                                    </h3>
                                                    <p class="text-sm font-semibold text-gray-900 mt-2">
                                                        <?php echo formatPrice($loan['amount']); ?>
                                                    </p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Applied: <?php echo e($loan['formatted_date']); ?>
                                                    </p>
                                                </div>
                                                <div class="text-right ml-4">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        <?php echo $loan['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                                                                  ($loan['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                                        <?php echo e(ucfirst($loan['status'])); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-4 text-center">
                                    <a href="my_loans.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                        View all loan applications →
                                    </a>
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
