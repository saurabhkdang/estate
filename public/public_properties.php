<?php
/**
 * Public Property Listing Page
 * Accessible without login - shows limited property details
 * Requires login to view full details or contact agent
 */

require_once __DIR__ . '/../includes/functions.php';

// Get database connection
$conn = getDBConnection();

// Check if viewing single property
$viewingProperty = isset($_GET['id']) && !empty($_GET['id']);
$propertyId = $viewingProperty ? sanitizeInt($_GET['id']) : null;

// If viewing single property and not logged in, redirect to login
if ($viewingProperty && !isLoggedIn()) {
    setFlashMessage('info', 'Please login to view full property details and contact information');
    redirect('../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

// If viewing single property and logged in, redirect to appropriate page based on role
if ($viewingProperty && isLoggedIn()) {
    $currentUser = getCurrentUser();
    if ($currentUser['role'] === 'customer') {
        redirect('customer/property_details.php?id=' . $propertyId);
    } else {
        redirect('customer/property_details.php?id=' . $propertyId);
    }
}

// Pagination settings
$itemsPerPage = ITEMS_PER_PAGE;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

// Get filter parameters
$filterType = getGet('type', '');
$filterPurpose = getGet('purpose', '');
$filterLocation = getGet('location', '');
$minPrice = getGet('min_price', '');
$maxPrice = getGet('max_price', '');
$sortBy = getGet('sort', 'newest');

// Build WHERE clause based on filters
$whereConditions = ["status = 'available'", "verification_status = 'approved'"];
$params = [];
$types = '';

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

if (!empty($filterLocation)) {
    $whereConditions[] = "location LIKE ?";
    $params[] = "%{$filterLocation}%";
    $types .= 's';
}

if (!empty($minPrice) && is_numeric($minPrice)) {
    $whereConditions[] = "price >= ?";
    $params[] = floatval($minPrice);
    $types .= 'd';
}

if (!empty($maxPrice) && is_numeric($maxPrice)) {
    $whereConditions[] = "price <= ?";
    $params[] = floatval($maxPrice);
    $types .= 'd';
}

$whereClause = implode(' AND ', $whereConditions);

// Determine ORDER BY clause
$orderBy = "created_at DESC"; // Default: newest first
switch ($sortBy) {
    case 'price_low':
        $orderBy = "price ASC";
        break;
    case 'price_high':
        $orderBy = "price DESC";
        break;
    case 'newest':
    default:
        $orderBy = "created_at DESC";
        break;
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM properties WHERE {$whereClause}";
$countStmt = $conn->prepare($countSql);
if (!empty($types)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalProperties = $countResult->fetch_assoc()['total'];
$countStmt->close();

$totalPages = ceil($totalProperties / $itemsPerPage);

// Get properties with pagination (limited details for public view)
$sql = "SELECT p.id, p.title, p.type, p.purpose, p.location, p.price, p.area, p.images, p.created_at
        FROM properties p 
        WHERE {$whereClause} 
        ORDER BY {$orderBy} 
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$params[] = $itemsPerPage;
$params[] = $offset;
$types .= 'ii';
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$properties = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = "Browse Properties";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Browse Properties</h1>
            <?php if (!isLoggedIn()): ?>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-blue-800 font-medium">Limited Preview Mode</p>
                        <p class="text-blue-700 text-sm mt-1">
                            You're viewing properties in guest mode. 
                            <a href="../auth/login.php" class="underline font-semibold hover:text-blue-900">Login</a> or 
                            <a href="../auth/register.php" class="underline font-semibold hover:text-blue-900">Register</a> 
                            to view full details, contact agents, and make transactions.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Filter and Sort Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" action="" id="filterForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Property Type Filter -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                        <select name="type" id="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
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
                        <select name="purpose" id="purpose" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Purposes</option>
                            <option value="buy" <?php echo $filterPurpose === 'buy' ? 'selected' : ''; ?>>Buy</option>
                            <option value="sell" <?php echo $filterPurpose === 'sell' ? 'selected' : ''; ?>>Sell</option>
                            <option value="rent" <?php echo $filterPurpose === 'rent' ? 'selected' : ''; ?>>Rent</option>
                        </select>
                    </div>
                    
                    <!-- Location Filter -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" name="location" id="location" value="<?php echo e($filterLocation); ?>" 
                               placeholder="Enter location" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Min Price -->
                    <div>
                        <label for="min_price" class="block text-sm font-medium text-gray-700 mb-2">Min Price (₹)</label>
                        <input type="number" name="min_price" id="min_price" value="<?php echo e($minPrice); ?>" 
                               placeholder="0" min="0" step="1000"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Max Price -->
                    <div>
                        <label for="max_price" class="block text-sm font-medium text-gray-700 mb-2">Max Price (₹)</label>
                        <input type="number" name="max_price" id="max_price" value="<?php echo e($maxPrice); ?>" 
                               placeholder="No limit" min="0" step="1000"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Sort By -->
                    <div>
                        <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                        <select name="sort" id="sort" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price_low" <?php echo $sortBy === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sortBy === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Apply Filters
                    </button>
                    <a href="public_properties.php" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Results Count -->
        <div class="mb-4">
            <p class="text-gray-600">
                Showing <?php echo count($properties); ?> of <?php echo $totalProperties; ?> properties
                <?php if ($currentPage > 1): ?>
                    (Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>)
                <?php endif; ?>
            </p>
        </div>
        
        <!-- Properties Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($properties)): ?>
                <div class="col-span-full bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No properties found</h3>
                    <p class="text-gray-500">Try adjusting your filters to see more results</p>
                </div>
            <?php else: ?>
                <?php foreach ($properties as $property): ?>
                    <?php
                    $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                    $firstImage = !empty($images) ? trim($images[0]) : 'assets/images/placeholder.jpg';
                    ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <!-- Property Image -->
                        <div class="relative h-48 bg-gray-200">
                            <img src="<?php echo e($firstImage); ?>" 
                                 alt="<?php echo e($property['title']); ?>" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            <div class="absolute top-2 right-2">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">
                                    <?php echo e(ucfirst($property['type'])); ?>
                                </span>
                            </div>
                            <div class="absolute top-2 left-2">
                                <span class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded-full">
                                    <?php echo e(ucfirst($property['purpose'])); ?>
                                </span>
                            </div>
                            <?php if (!isLoggedIn()): ?>
                                <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-10 transition flex items-center justify-center">
                                    <span class="opacity-0 hover:opacity-100 transition bg-white px-4 py-2 rounded-lg text-sm font-semibold text-gray-800">
                                        Login to View
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Property Details -->
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 truncate">
                                <?php echo e($property['title']); ?>
                            </h3>
                            
                            <div class="flex items-center text-gray-600 text-sm mb-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="truncate"><?php echo e($property['location']); ?></span>
                            </div>
                            
                            <?php if (!empty($property['area'])): ?>
                            <div class="flex items-center text-gray-600 text-sm mb-3">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                </svg>
                                <span><?php echo e($property['area']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl font-bold text-blue-600">
                                    <?php echo formatPrice($property['price']); ?>
                                </span>
                            </div>
                            
                            <?php if (isLoggedIn()): ?>
                                <a href="customer/property_details.php?id=<?php echo $property['id']; ?>" 
                                   class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    View Full Details
                                </a>
                            <?php else: ?>
                                <a href="../auth/login.php?redirect=<?php echo urlencode('/estate/public/public_properties.php?id=' . $property['id']); ?>" 
                                   class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Login to View Details
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="mt-8 flex justify-center">
                <nav class="flex items-center space-x-2">
                    <?php if ($currentPage > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $currentPage - 1])); ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i === $currentPage): ?>
                            <span class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                                <?php echo $i; ?>
                            </span>
                        <?php elseif ($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 2): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                               class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                <?php echo $i; ?>
                            </a>
                        <?php elseif (abs($i - $currentPage) === 3): ?>
                            <span class="px-2 py-2 text-gray-500">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $currentPage + 1])); ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Next
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
