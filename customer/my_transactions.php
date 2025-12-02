<?php
/**
 * Customer Transaction History Page
 * Display all transactions for logged-in customer
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Require customer or admin role
requireRole(['customer', 'admin']);

$currentUser = getCurrentUser();
$userId = $currentUser['id'];

// Get filter parameters
$statusFilter = isset($_GET['status']) ? sanitizeString($_GET['status']) : 'all';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 10;
$offset = ($page - 1) * $itemsPerPage;

try {
    $conn = getDBConnection();
    
    // Build WHERE clause based on filters
    $whereConditions = ["t.buyer_id = ?"];
    $params = [$userId];
    $types = 'i';
    
    if ($statusFilter !== 'all' && in_array($statusFilter, ['pending', 'completed', 'cancelled'])) {
        $whereConditions[] = "t.status = ?";
        $params[] = $statusFilter;
        $types .= 's';
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as total 
                 FROM transactions t 
                 WHERE {$whereClause}";
    
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalTransactions = $countResult->fetch_assoc()['total'];
    $countStmt->close();
    
    $totalPages = ceil($totalTransactions / $itemsPerPage);
    
    // Get transactions with property and agent details
    $sql = "SELECT t.id, t.buyer_id, t.property_id, t.agent_id, t.price, t.status,
                   t.rental_start_date, t.rental_end_date,
                   t.created_at, t.completed_at,
                   p.title as property_title, p.type as property_type,
                   p.purpose as property_purpose, p.location as property_location,
                   p.images as property_images,
                   u.name as agent_name, u.contact as agent_contact
            FROM transactions t
            INNER JOIN properties p ON t.property_id = p.id
            INNER JOIN users u ON t.agent_id = u.id
            WHERE {$whereClause}
            ORDER BY t.created_at DESC
            LIMIT ? OFFSET ?";
    
    $stmt = $conn->prepare($sql);
    $params[] = $itemsPerPage;
    $params[] = $offset;
    $types .= 'ii';
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
    $stmt->close();
    
} catch (Exception $e) {
    logError('Transaction', 'Failed to load transactions: ' . $e->getMessage());
    $transactions = [];
    $totalPages = 0;
}

$pageTitle = 'My Transactions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">My Transactions</h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Back to Dashboard
            </a>
        </div>
        
        <?php
        $flashMessage = getFlashMessage();
        if ($flashMessage):
        ?>
        <div class="mb-4 p-4 rounded <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo e($flashMessage['message']); ?>
        </div>
        <?php endif; ?>
        
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Filter by Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Transactions</option>
                        <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                        Apply Filters
                    </button>
                    <a href="my_transactions.php" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded inline-block">
                        Clear
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Transaction Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Total Transactions</p>
                <p class="text-2xl font-bold"><?php echo $totalTransactions; ?></p>
            </div>
            <div class="bg-yellow-50 rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Pending</p>
                <p class="text-2xl font-bold text-yellow-600">
                    <?php echo count(array_filter($transactions, fn($t) => $t['status'] === 'pending')); ?>
                </p>
            </div>
            <div class="bg-green-50 rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Completed</p>
                <p class="text-2xl font-bold text-green-600">
                    <?php echo count(array_filter($transactions, fn($t) => $t['status'] === 'completed')); ?>
                </p>
            </div>
        </div>
        
        <!-- Transactions List -->
        <?php if (empty($transactions)): ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <p class="text-gray-600 text-lg">No transactions found.</p>
            <a href="browse_properties.php" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                Browse Properties
            </a>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($transactions as $transaction): 
                $images = !empty($transaction['property_images']) ? explode(',', $transaction['property_images']) : [];
                $firstImage = !empty($images) ? $images[0] : 'placeholder.jpg';
                
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'completed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800'
                ];
                $statusColor = $statusColors[$transaction['status']] ?? 'bg-gray-100 text-gray-800';
            ?>
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Property Image -->
                    <div class="md:w-1/4">
                        <img src="../assets/images/uploads/<?php echo e($firstImage); ?>" 
                             alt="<?php echo e($transaction['property_title']); ?>"
                             class="w-full h-40 object-cover rounded-lg">
                    </div>
                    
                    <!-- Transaction Details -->
                    <div class="md:w-3/4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="text-xl font-semibold mb-1"><?php echo e($transaction['property_title']); ?></h3>
                                <p class="text-gray-600 text-sm">Transaction ID: #<?php echo e($transaction['id']); ?></p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $statusColor; ?>">
                                <?php echo ucfirst(e($transaction['status'])); ?>
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-gray-600 text-sm"><strong>Type:</strong> <?php echo ucfirst(e($transaction['property_type'])); ?></p>
                                <p class="text-gray-600 text-sm"><strong>Purpose:</strong> <?php echo ucfirst(e($transaction['property_purpose'])); ?></p>
                                <p class="text-gray-600 text-sm"><strong>Location:</strong> <?php echo e($transaction['property_location']); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm"><strong>Agent:</strong> <?php echo e($transaction['agent_name']); ?></p>
                                <p class="text-gray-600 text-sm"><strong>Contact:</strong> <?php echo e($transaction['agent_contact']); ?></p>
                                <p class="text-gray-600 text-sm"><strong>Date:</strong> <?php echo formatDate($transaction['created_at'], 'M d, Y'); ?></p>
                                <?php if ($transaction['rental_start_date'] && $transaction['rental_end_date']): ?>
                                <p class="text-gray-600 text-sm"><strong>Rental:</strong> 
                                    <?php echo formatDate($transaction['rental_start_date'], 'M d, Y'); ?> - 
                                    <?php echo formatDate($transaction['rental_end_date'], 'M d, Y'); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold text-green-600"><?php echo formatPrice($transaction['price']); ?></p>
                                <?php if ($transaction['completed_at']): ?>
                                <p class="text-gray-500 text-sm">Completed: <?php echo formatDate($transaction['completed_at'], 'M d, Y'); ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="confirm_transaction.php?id=<?php echo $transaction['id']; ?>" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-6 flex justify-center">
            <nav class="inline-flex rounded-md shadow">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $statusFilter; ?>" 
                   class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Previous
                </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&status=<?php echo $statusFilter; ?>" 
                   class="px-3 py-2 border border-gray-300 <?php echo $i === $page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'; ?> text-sm font-medium">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $statusFilter; ?>" 
                   class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Next
                </a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
