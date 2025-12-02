<?php
/**
 * My Listings Page - Agent
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

$pageTitle = 'My Listings';
$currentPage = 'my_listings';

// Get current user
$currentUser = getCurrentUser();
$ownerId = $currentUser['id'];

// Get filter parameters
$filterType = getGet('type', '');
$filterPurpose = getGet('purpose', '');
$filterStatus = getGet('status', '');

// Get pagination parameters
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 10;
$offset = ($page - 1) * $itemsPerPage;

// Build WHERE clause for filters
$whereConditions = ["owner_id = ?"];
$params = [$ownerId];
$types = 'i';

if (!empty($filterType)) {
    $whereConditions[] = "type = ?";
    $params[] = $filterType;
    $types .= 's';
}

if (!empty($filterPurpose)) {
    $whereConditions[] = "purpose = ?";
    $params[] = $filterPurpose;
    $types .= 's';
}

if (!empty($filterStatus)) {
    $whereConditions[] = "status = ?";
    $params[] = $filterStatus;
    $types .= 's';
}

$whereClause = implode(' AND ', $whereConditions);

// Get total count for pagination
try {
    $conn = getDBConnection();
    
    $countSql = "SELECT COUNT(*) as total FROM properties WHERE $whereClause";
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalProperties = $countResult->fetch_assoc()['total'];
    $countStmt->close();
    
    $totalPages = ceil($totalProperties / $itemsPerPage);
    
    // Get properties
    $sql = "SELECT * FROM properties WHERE $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $params[] = $itemsPerPage;
    $params[] = $offset;
    $types .= 'ii';
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $properties = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    closeDBConnection($conn);
    
} catch (Exception $e) {
    logError('Database', 'Failed to fetch properties', ['error' => $e->getMessage()]);
    $properties = [];
    $totalProperties = 0;
    $totalPages = 0;
}

// Get flash message if any
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Property Bazzar</h1>
            <div class="flex items-center space-x-4">
                <span>Welcome, <?php echo e($_SESSION['name']); ?></span>
                <a href="dashboard.php" class="hover:underline">Dashboard</a>
                <a href="add_property.php" class="hover:underline">Add Property</a>
                <a href="../auth/logout.php" class="hover:underline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Flash Message -->
        <?php if ($flashMessage): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo e($flashMessage['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">My Property Listings</h2>
                <p class="text-gray-600 mt-2">Total: <?php echo $totalProperties; ?> properties</p>
            </div>
            <a 
                href="add_property.php" 
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
            >
                + Add New Property
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" action="my_listings.php" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Type Filter -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                    <select 
                        id="type" 
                        name="type" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">All Types</option>
                        <option value="land" <?php echo $filterType === 'land' ? 'selected' : ''; ?>>Land</option>
                        <option value="flat" <?php echo $filterType === 'flat' ? 'selected' : ''; ?>>Flat</option>
                        <option value="villa" <?php echo $filterType === 'villa' ? 'selected' : ''; ?>>Villa</option>
                        <option value="commercial" <?php echo $filterType === 'commercial' ? 'selected' : ''; ?>>Commercial</option>
                        <option value="pg" <?php echo $filterType === 'pg' ? 'selected' : ''; ?>>PG</option>
                        <option value="plot" <?php echo $filterType === 'plot' ? 'selected' : ''; ?>>Plot</option>
                    </select>
                </div>

                <!-- Purpose Filter -->
                <div>
                    <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                    <select 
                        id="purpose" 
                        name="purpose" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">All Purposes</option>
                        <option value="buy" <?php echo $filterPurpose === 'buy' ? 'selected' : ''; ?>>Buy</option>
                        <option value="sell" <?php echo $filterPurpose === 'sell' ? 'selected' : ''; ?>>Sell</option>
                        <option value="rent" <?php echo $filterPurpose === 'rent' ? 'selected' : ''; ?>>Rent</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        id="status" 
                        name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">All Status</option>
                        <option value="available" <?php echo $filterStatus === 'available' ? 'selected' : ''; ?>>Available</option>
                        <option value="sold" <?php echo $filterStatus === 'sold' ? 'selected' : ''; ?>>Sold</option>
                        <option value="rented" <?php echo $filterStatus === 'rented' ? 'selected' : ''; ?>>Rented</option>
                    </select>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-end space-x-2">
                    <button 
                        type="submit" 
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                    >
                        Apply Filters
                    </button>
                    <a 
                        href="my_listings.php" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                    >
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Properties Grid -->
        <?php if (empty($properties)): ?>
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Properties Found</h3>
                <p class="text-gray-600 mb-4">You haven't added any properties yet or no properties match your filters.</p>
                <a 
                    href="add_property.php" 
                    class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                >
                    Add Your First Property
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($properties as $property): ?>
                    <?php
                        // Get first image
                        $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                        $firstImage = !empty($images) ? $images[0] : 'assets/images/placeholder.jpg';
                        
                        // Status badge colors
                        $statusColors = [
                            'available' => 'bg-green-100 text-green-800',
                            'sold' => 'bg-red-100 text-red-800',
                            'rented' => 'bg-yellow-100 text-yellow-800'
                        ];
                        
                        // Verification status badge colors
                        $verificationColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800'
                        ];
                    ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <!-- Property Image -->
                        <div class="h-48 bg-gray-200 relative">
                            <img 
                                src="../<?php echo e($firstImage); ?>" 
                                alt="<?php echo e($property['title']); ?>"
                                class="w-full h-full object-cover"
                                onerror="this.src='../assets/images/placeholder.jpg'"
                            >
                            <div class="absolute top-2 right-2 flex flex-col gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $statusColors[$property['status']]; ?>">
                                    <?php echo ucfirst($property['status']); ?>
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $verificationColors[$property['verification_status']]; ?>">
                                    <?php echo ucfirst($property['verification_status']); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Property Details -->
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 truncate">
                                <?php echo e($property['title']); ?>
                            </h3>
                            <p class="text-sm text-gray-600 mb-2">
                                <span class="font-semibold"><?php echo ucfirst($property['type']); ?></span> • 
                                <span><?php echo ucfirst($property['purpose']); ?></span>
                            </p>
                            <p class="text-sm text-gray-600 mb-2">
                                📍 <?php echo e($property['location']); ?>
                            </p>
                            <p class="text-xl font-bold text-blue-600 mb-4">
                                <?php echo formatPrice($property['price']); ?>
                            </p>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a 
                                    href="edit_property.php?id=<?php echo $property['id']; ?>" 
                                    class="flex-1 px-4 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition text-sm"
                                >
                                    Edit
                                </a>
                                <button 
                                    onclick="confirmDelete(<?php echo $property['id']; ?>, '<?php echo e($property['status']); ?>')" 
                                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="mt-8 flex justify-center">
                    <div class="flex space-x-2">
                        <?php if ($page > 1): ?>
                            <a 
                                href="?page=<?php echo $page - 1; ?>&type=<?php echo $filterType; ?>&purpose=<?php echo $filterPurpose; ?>&status=<?php echo $filterStatus; ?>" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                            >
                                Previous
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a 
                                href="?page=<?php echo $i; ?>&type=<?php echo $filterType; ?>&purpose=<?php echo $filterPurpose; ?>&status=<?php echo $filterStatus; ?>" 
                                class="px-4 py-2 border rounded-lg transition <?php echo $i === $page ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 text-gray-700 hover:bg-gray-50'; ?>"
                            >
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a 
                                href="?page=<?php echo $page + 1; ?>&type=<?php echo $filterType; ?>&purpose=<?php echo $filterPurpose; ?>&status=<?php echo $filterStatus; ?>" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                            >
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script>
        function confirmDelete(propertyId, status) {
            if (status === 'sold' || status === 'rented') {
                alert('Cannot delete properties with status "' + status + '"');
                return;
            }

            if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
                window.location.href = '../api/delete_property.php?id=' + propertyId + '&csrf_token=<?php echo e(getCSRFToken()); ?>';
            }
        }
    </script>
</body>
</html>
