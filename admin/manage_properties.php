<?php
/**
 * Admin Property Management Dashboard
 * Displays properties with verification status for approval/rejection
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

$user = getCurrentUser();
$conn = getDBConnection();

// Get current tab (default: pending)
$currentTab = getGet('tab', 'pending');
$validTabs = ['pending', 'approved', 'rejected'];
if (!in_array($currentTab, $validTabs)) {
    $currentTab = 'pending';
}

// Pagination settings
$itemsPerPage = 20;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

// Build query based on current tab
$whereClause = "verification_status = ?";
$params = [$currentTab];
$types = 's';

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM properties WHERE {$whereClause}";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param($types, ...$params);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalProperties = $countResult->fetch_assoc()['total'];
$countStmt->close();

$totalPages = ceil($totalProperties / $itemsPerPage);

// Get properties with owner information
$sql = "SELECT p.*, u.name as owner_name, u.email as owner_email, u.contact as owner_contact 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        WHERE {$whereClause} 
        ORDER BY p.created_at DESC 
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

// Get counts for each tab
$pendingCountSql = "SELECT COUNT(*) as count FROM properties WHERE verification_status = 'pending'";
$pendingCount = $conn->query($pendingCountSql)->fetch_assoc()['count'];

$approvedCountSql = "SELECT COUNT(*) as count FROM properties WHERE verification_status = 'approved'";
$approvedCount = $conn->query($approvedCountSql)->fetch_assoc()['count'];

$rejectedCountSql = "SELECT COUNT(*) as count FROM properties WHERE verification_status = 'rejected'";
$rejectedCount = $conn->query($rejectedCountSql)->fetch_assoc()['count'];

$pageTitle = 'Manage Properties - Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Property Verification Management</h1>
            <p class="text-gray-600 mt-2">Review and verify property listings submitted by agents</p>
        </div>
        
        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <a href="?tab=pending" 
                       class="<?php echo $currentTab === 'pending' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> 
                              flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm transition">
                        Pending Review
                        <?php if ($pendingCount > 0): ?>
                            <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                                <?php echo $pendingCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="?tab=approved" 
                       class="<?php echo $currentTab === 'approved' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> 
                              flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm transition">
                        Approved
                        <?php if ($approvedCount > 0): ?>
                            <span class="ml-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                <?php echo $approvedCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="?tab=rejected" 
                       class="<?php echo $currentTab === 'rejected' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> 
                              flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm transition">
                        Rejected
                        <?php if ($rejectedCount > 0): ?>
                            <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                <?php echo $rejectedCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </nav>
            </div>
        </div>
        
        <!-- Properties List -->
        <div class="space-y-4">
            <?php if (empty($properties)): ?>
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No <?php echo e($currentTab); ?> properties</h3>
                    <p class="text-gray-500">There are no properties with <?php echo e($currentTab); ?> status at the moment</p>
                </div>
            <?php else: ?>
                <?php foreach ($properties as $property): ?>
                    <?php
                    $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                    $firstImage = !empty($images) ? trim($images[0]) : '../assets/images/placeholder.jpg';
                    ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <div class="md:flex">
                            <!-- Property Image -->
                            <div class="md:w-1/4">
                                <img src="<?php echo e($firstImage); ?>" 
                                     alt="<?php echo e($property['title']); ?>" 
                                     class="w-full h-48 md:h-full object-cover"
                                     onerror="this.src='../assets/images/placeholder.jpg'">
                            </div>
                            
                            <!-- Property Details -->
                            <div class="md:w-3/4 p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                                            <?php echo e($property['title']); ?>
                                        </h3>
                                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                </svg>
                                                <?php echo e(ucfirst($property['type'])); ?>
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                </svg>
                                                <?php echo e(ucfirst($property['purpose'])); ?>
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <?php echo e($property['location']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-blue-600 mb-1">
                                            <?php echo formatPrice($property['price']); ?>
                                        </div>
                                        <?php if (!empty($property['area'])): ?>
                                            <div class="text-sm text-gray-600">
                                                <?php echo e($property['area']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Description -->
                                <?php if (!empty($property['description'])): ?>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        <?php echo e(truncateText($property['description'], 200)); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Owner Information -->
                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Property Owner</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-sm">
                                        <div>
                                            <span class="text-gray-600">Name:</span>
                                            <span class="font-medium text-gray-800 ml-2"><?php echo e($property['owner_name']); ?></span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600">Email:</span>
                                            <span class="font-medium text-gray-800 ml-2"><?php echo e($property['owner_email']); ?></span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600">Contact:</span>
                                            <span class="font-medium text-gray-800 ml-2"><?php echo e($property['owner_contact']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Metadata -->
                                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                    <span>Property ID: #<?php echo $property['id']; ?></span>
                                    <span>Listed: <?php echo formatDate($property['created_at'], 'M d, Y'); ?></span>
                                    <span>Status: <span class="font-medium"><?php echo e(ucfirst($property['status'])); ?></span></span>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex gap-3">
                                    <?php if ($currentTab === 'pending'): ?>
                                        <button onclick="verifyProperty(<?php echo $property['id']; ?>, 'approved')" 
                                                class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Approve
                                        </button>
                                        <button onclick="verifyProperty(<?php echo $property['id']; ?>, 'rejected')" 
                                                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Reject
                                        </button>
                                    <?php elseif ($currentTab === 'approved'): ?>
                                        <button onclick="verifyProperty(<?php echo $property['id']; ?>, 'rejected')" 
                                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                            Reject Property
                                        </button>
                                    <?php elseif ($currentTab === 'rejected'): ?>
                                        <button onclick="verifyProperty(<?php echo $property['id']; ?>, 'approved')" 
                                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                            Approve Property
                                        </button>
                                    <?php endif; ?>
                                    <a href="../customer/property_details.php?id=<?php echo $property['id']; ?>" 
                                       target="_blank"
                                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        View Full Details
                                    </a>
                                </div>
                            </div>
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
                        <a href="?tab=<?php echo $currentTab; ?>&page=<?php echo $currentPage - 1; ?>" 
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
                            <a href="?tab=<?php echo $currentTab; ?>&page=<?php echo $i; ?>" 
                               class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                <?php echo $i; ?>
                            </a>
                        <?php elseif (abs($i - $currentPage) === 3): ?>
                            <span class="px-2 py-2 text-gray-500">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?tab=<?php echo $currentTab; ?>&page=<?php echo $currentPage + 1; ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Next
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        function verifyProperty(propertyId, action) {
            const actionText = action === 'approved' ? 'approve' : 'reject';
            
            if (!confirm(`Are you sure you want to ${actionText} this property?`)) {
                return;
            }
            
            // Show loading state
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            
            // Send verification request
            fetch('../api/verify_property.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `property_id=${propertyId}&action=${action}&csrf_token=<?php echo getCSRFToken(); ?>`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message and reload
                    alert(data.message);
                    window.location.reload();
                } else {
                    // Show error message
                    alert(data.message || 'An error occurred. Please try again.');
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                button.disabled = false;
                button.innerHTML = originalText;
            });
        }
    </script>
</body>
</html>
