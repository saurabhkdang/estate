<?php
/**
 * Agent Dashboard
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

$user = getCurrentUser();
$pageTitle = 'Agent Dashboard - Property Bazzar';

// Get database connection
$conn = getDBConnection();
$agentId = $user['id'];

// Get agent statistics
// Total properties listed
$sql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$totalProperties = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Active listings (available)
$sql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ? AND status = 'available'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$activeListings = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Sold properties
$sql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ? AND status = 'sold'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$soldProperties = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Rented properties
$sql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ? AND status = 'rented'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$rentedProperties = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Recent transactions involving agent
$sql = "SELECT t.*, p.title as property_title, u.name as buyer_name,
        DATE_FORMAT(t.created_at, '%M %d, %Y') as formatted_date 
        FROM transactions t 
        JOIN properties p ON t.property_id = p.id 
        JOIN users u ON t.buyer_id = u.id 
        WHERE t.agent_id = ? 
        ORDER BY t.created_at DESC 
        LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$recentTransactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Total earnings from completed transactions
$sql = "SELECT SUM(price) as total FROM transactions WHERE agent_id = ? AND status = 'completed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$totalEarnings = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
$stmt->close();

// Pending verifications
$sql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ? AND verification_status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$pendingVerifications = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();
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
                <h1 class="text-3xl font-bold text-gray-900">Agent Dashboard</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Properties -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Properties</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $totalProperties; ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Listings -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Active Listings</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $activeListings; ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sold Properties -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Sold Properties</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $soldProperties; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">Rented: <?php echo $rentedProperties; ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Verifications -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Pending Verification</dt>
                                        <dd class="text-2xl font-semibold text-gray-900"><?php echo $pendingVerifications; ?></dd>
                                        <dd class="text-xs text-gray-500 mt-1">Total Earnings: <?php echo formatPrice($totalEarnings); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <a href="profile.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">My Profile</h3>
                                <p class="text-sm text-gray-500">Manage your profile</p>
                            </div>
                        </div>
                    </a>

                    <a href="add_property.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Add Property</h3>
                                <p class="text-sm text-gray-500">List a new property</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="my_listings.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">My Listings</h3>
                                <p class="text-sm text-gray-500">View your properties</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="valuation_report.php" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Upload Valuation</h3>
                                <p class="text-sm text-gray-500">Add valuation reports</p>
                            </div>
                        </div>
                    </a>
                </div>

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
                            </div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buyer</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($recentTransactions as $transaction): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo e($transaction['property_title']); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500"><?php echo e($transaction['buyer_name']); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-gray-900"><?php echo formatPrice($transaction['price']); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?php echo $transaction['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                                              ($transaction['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                                    <?php echo e(ucfirst($transaction['status'])); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo e($transaction['formatted_date']); ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
