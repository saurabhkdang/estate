<?php
/**
 * Admin Transaction Overview Dashboard
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin role
requireAdmin();

$user = getCurrentUser();
$pageTitle = 'Transaction Overview - Property Bazzar';

// Get database connection
$conn = getDBConnection();

// Pagination settings
$itemsPerPage = 10;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

// Filter parameters
$statusFilter = isset($_GET['status']) && !empty($_GET['status']) ? $_GET['status'] : '';
$dateFrom = isset($_GET['date_from']) && !empty($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) && !empty($_GET['date_to']) ? $_GET['date_to'] : '';
$searchQuery = isset($_GET['search']) && !empty($_GET['search']) ? trim($_GET['search']) : '';

// Build WHERE clause
$whereConditions = [];
$params = [];
$types = '';

if (!empty($statusFilter)) {
    $whereConditions[] = "t.status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

if (!empty($dateFrom)) {
    $whereConditions[] = "DATE(t.created_at) >= ?";
    $params[] = $dateFrom;
    $types .= 's';
}

if (!empty($dateTo)) {
    $whereConditions[] = "DATE(t.created_at) <= ?";
    $params[] = $dateTo;
    $types .= 's';
}

if (!empty($searchQuery)) {
    $whereConditions[] = "(buyer.name LIKE ? OR p.title LIKE ?)";
    $searchParam = "%{$searchQuery}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= 'ss';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total 
             FROM transactions t
             INNER JOIN users buyer ON t.buyer_id = buyer.id
             INNER JOIN properties p ON t.property_id = p.id
             INNER JOIN users agent ON t.agent_id = agent.id
             {$whereClause}";

$countStmt = $conn->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalTransactions = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalTransactions / $itemsPerPage);
$countStmt->close();

// Get transactions with pagination
$sql = "SELECT t.id, t.price, t.status, t.created_at, t.completed_at,
               buyer.name as buyer_name, buyer.email as buyer_email,
               p.title as property_title, p.type as property_type,
               agent.name as agent_name
        FROM transactions t
        INNER JOIN users buyer ON t.buyer_id = buyer.id
        INNER JOIN properties p ON t.property_id = p.id
        INNER JOIN users agent ON t.agent_id = agent.id
        {$whereClause}
        ORDER BY t.created_at DESC
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$params[] = $itemsPerPage;
$params[] = $offset;
$types .= 'ii';
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$transactions = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Calculate statistics based on current filters
$statsSql = "SELECT 
                COUNT(*) as total_count,
                SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN t.status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN t.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count,
                SUM(CASE WHEN t.status = 'completed' THEN t.price ELSE 0 END) as total_value,
                AVG(CASE WHEN t.status = 'completed' THEN t.price ELSE NULL END) as avg_value
             FROM transactions t
             INNER JOIN users buyer ON t.buyer_id = buyer.id
             INNER JOIN properties p ON t.property_id = p.id
             INNER JOIN users agent ON t.agent_id = agent.id
             {$whereClause}";

$statsStmt = $conn->prepare($statsSql);
if (!empty($params)) {
    // Remove the last two parameters (LIMIT and OFFSET) for stats query
    $statsParams = array_slice($params, 0, -2);
    $statsTypes = substr($types, 0, -2);
    if (!empty($statsParams)) {
        $statsStmt->bind_param($statsTypes, ...$statsParams);
    }
}
$statsStmt->execute();
$statsResult = $statsStmt->get_result();
$statistics = $statsResult->fetch_assoc();
$statsStmt->close();

// Get monthly transaction trends (last 6 months)
$trendSql = "SELECT 
                DATE_FORMAT(t.created_at, '%Y-%m') as month,
                COUNT(*) as transaction_count,
                SUM(CASE WHEN t.status = 'completed' THEN t.price ELSE 0 END) as monthly_value
             FROM transactions t
             WHERE t.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(t.created_at, '%Y-%m')
             ORDER BY month DESC";

$trendStmt = $conn->query($trendSql);
$monthlyTrends = $trendStmt->fetch_all(MYSQLI_ASSOC);

// Get flash message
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
                <h1 class="text-3xl font-bold text-gray-900">Transaction Overview</h1>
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
                <?php if ($flashMessage): ?>
                    <div class="mb-4 p-4 rounded <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                        <?php echo e($flashMessage['message']); ?>
                    </div>
                <?php endif; ?>

                <!-- Statistics Dashboard -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <!-- Total Transactions -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total Transactions</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($statistics['total_count']); ?></p>
                            </div>
                            <div class="ml-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-gray-500">
                            <span class="text-green-600 font-medium"><?php echo number_format($statistics['completed_count']); ?></span> completed,
                            <span class="text-yellow-600 font-medium"><?php echo number_format($statistics['pending_count']); ?></span> pending,
                            <span class="text-red-600 font-medium"><?php echo number_format($statistics['cancelled_count']); ?></span> cancelled
                        </div>
                    </div>

                    <!-- Total Value -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total Value</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo formatPrice($statistics['total_value'] ?? 0); ?></p>
                            </div>
                            <div class="ml-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Completed transactions only</p>
                    </div>

                    <!-- Average Value -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Average Value</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo formatPrice($statistics['avg_value'] ?? 0); ?></p>
                            </div>
                            <div class="ml-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Per completed transaction</p>
                    </div>

                    <!-- Monthly Trends -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Recent Trends</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo count($monthlyTrends); ?></p>
                            </div>
                            <div class="ml-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Active months (last 6)</p>
                    </div>
                </div>

                <!-- Monthly Trends Chart -->
                <?php if (!empty($monthlyTrends)): ?>
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Monthly Transaction Trends (Last 6 Months)</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction Count</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Value</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($monthlyTrends as $trend): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo date('F Y', strtotime($trend['month'] . '-01')); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo number_format($trend['transaction_count']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo formatPrice($trend['monthly_value']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Filters</h2>
                    <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>

                        <!-- Date From -->
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                            <input type="date" name="date_from" id="date_from" value="<?php echo e($dateFrom); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Date To -->
                        <div>
                            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                            <input type="date" name="date_to" id="date_to" value="<?php echo e($dateTo); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" name="search" id="search" value="<?php echo e($searchQuery); ?>" placeholder="Buyer or Property" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Buttons -->
                        <div class="md:col-span-4 flex space-x-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Apply Filters</button>
                            <a href="view_deals.php" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Clear Filters</a>
                        </div>
                    </form>
                </div>

                <!-- Transactions Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h2 class="text-xl font-semibold">Transactions (<?php echo $totalTransactions; ?>)</h2>
                        <a href="../api/export_transactions.php?<?php echo http_build_query($_GET); ?>" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Export to CSV</a>
                    </div>

                    <?php if (empty($transactions)): ?>
                        <div class="p-6 text-center text-gray-500">
                            No transactions found.
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buyer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agent</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($transactions as $transaction): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#<?php echo e($transaction['id']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo e($transaction['buyer_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo e($transaction['buyer_email']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo e($transaction['property_title']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo e(ucfirst($transaction['property_type'])); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($transaction['agent_name']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo formatPrice($transaction['price']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('Y-m-d H:i', strtotime($transaction['created_at'])); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-red-100 text-red-800'
                                                ];
                                                $statusColor = $statusColors[$transaction['status']] ?? 'bg-gray-100 text-gray-800';
                                                ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusColor; ?>">
                                                    <?php echo e(ucfirst($transaction['status'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <div class="px-6 py-4 border-t border-gray-200">
                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-gray-700">
                                        Showing page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
                                    </div>
                                    <div class="flex space-x-2">
                                        <?php if ($currentPage > 1): ?>
                                            <?php
                                            $prevParams = $_GET;
                                            $prevParams['page'] = $currentPage - 1;
                                            ?>
                                            <a href="?<?php echo http_build_query($prevParams); ?>" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Previous</a>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                            <?php
                                            $pageParams = $_GET;
                                            $pageParams['page'] = $i;
                                            $activeClass = ($i === $currentPage) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300';
                                            ?>
                                            <a href="?<?php echo http_build_query($pageParams); ?>" class="px-3 py-2 rounded-md <?php echo $activeClass; ?>"><?php echo $i; ?></a>
                                        <?php endfor; ?>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <?php
                                            $nextParams = $_GET;
                                            $nextParams['page'] = $currentPage + 1;
                                            ?>
                                            <a href="?<?php echo http_build_query($nextParams); ?>" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Next</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

