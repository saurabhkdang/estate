<?php
/**
 * Property Details Page
 * Displays detailed information about a single property
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

// Get property ID from URL
$propertyId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($propertyId <= 0) {
    setFlashMessage('error', 'Invalid property ID');
    redirect('browse_properties.php');
}

// Get database connection
$conn = getDBConnection();

// Get property details with owner information
$sql = "SELECT p.*, u.name as owner_name, u.email as owner_email, u.contact as owner_contact 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        WHERE p.id = ? AND p.status = 'available' AND p.verification_status = 'approved'";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $propertyId);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    setFlashMessage('error', 'Property not found or not available');
    redirect('browse_properties.php');
}

// Get valuation report if available
$valuationSql = "SELECT v.*, u.name as agent_name 
                 FROM valuations v 
                 JOIN users u ON v.agent_id = u.id 
                 WHERE v.property_id = ? 
                 ORDER BY v.created_at DESC 
                 LIMIT 1";

$valuationStmt = $conn->prepare($valuationSql);
$valuationStmt->bind_param('i', $propertyId);
$valuationStmt->execute();
$valuationResult = $valuationStmt->get_result();
$valuation = $valuationResult->fetch_assoc();
$valuationStmt->close();

// Parse images
$images = !empty($property['images']) ? explode(',', $property['images']) : [];
$images = array_map('trim', $images);

$pageTitle = $property['title'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        .lightbox {
            display: none;
            position: fixed;
            z-index: 999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
        }
        .lightbox.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            padding: 20px;
            user-select: none;
        }
        .lightbox-prev {
            left: 20px;
        }
        .lightbox-next {
            right: 20px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="browse_properties.php" class="inline-flex items-center text-blue-600 hover:text-blue-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Properties
            </a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Image Gallery -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    <?php if (!empty($images)): ?>
                        <!-- Main Image -->
                        <div class="relative h-96 bg-gray-200">
                            <img id="mainImage" 
                                 src="<?php echo e($images[0]); ?>" 
                                 alt="<?php echo e($property['title']); ?>" 
                                 class="w-full h-full object-cover cursor-pointer"
                                 onclick="openLightbox(0)"
                                 onerror="this.src='../assets/images/placeholder.jpg'">
                            <div class="absolute top-4 right-4">
                                <span class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full">
                                    <?php echo e(ucfirst($property['type'])); ?>
                                </span>
                            </div>
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-full">
                                    <?php echo e(ucfirst($property['purpose'])); ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Thumbnail Gallery -->
                        <?php if (count($images) > 1): ?>
                        <div class="p-4 grid grid-cols-4 md:grid-cols-6 gap-2">
                            <?php foreach ($images as $index => $image): ?>
                                <div class="relative h-20 bg-gray-200 rounded cursor-pointer hover:opacity-75 transition"
                                     onclick="changeMainImage('<?php echo e($image); ?>', <?php echo $index; ?>)">
                                    <img src="<?php echo e($image); ?>" 
                                         alt="Property image <?php echo $index + 1; ?>" 
                                         class="w-full h-full object-cover rounded"
                                         onerror="this.src='../assets/images/placeholder.jpg'">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="h-96 bg-gray-200 flex items-center justify-center">
                            <p class="text-gray-500">No images available</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Property Details -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 mb-4"><?php echo e($property['title']); ?></h1>
                    
                    <div class="flex items-center text-gray-600 mb-4">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="text-lg"><?php echo e($property['location']); ?></span>
                    </div>
                    
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-blue-600">
                            <?php echo formatPrice($property['price']); ?>
                        </span>
                    </div>
                    
                    <!-- Property Info Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6 pb-6 border-b">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Type</p>
                            <p class="font-semibold text-gray-800"><?php echo e(ucfirst($property['type'])); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Purpose</p>
                            <p class="font-semibold text-gray-800"><?php echo e(ucfirst($property['purpose'])); ?></p>
                        </div>
                        <?php if (!empty($property['area'])): ?>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Area</p>
                            <p class="font-semibold text-gray-800"><?php echo e($property['area']); ?></p>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Status</p>
                            <p class="font-semibold text-green-600"><?php echo e(ucfirst($property['status'])); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Listed On</p>
                            <p class="font-semibold text-gray-800"><?php echo formatDate($property['created_at'], 'M d, Y'); ?></p>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-3">Description</h2>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($property['description']); ?></p>
                    </div>
                </div>
                
                <!-- Valuation Report -->
                <?php if ($valuation): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h2 class="text-xl font-bold text-gray-800">Valuation Report Available</h2>
                                <span class="ml-3 inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Verified
                                </span>
                            </div>
                            <p class="text-gray-600 mb-1">
                                Prepared by: <span class="font-semibold"><?php echo e($valuation['agent_name']); ?></span>
                            </p>
                            <p class="text-sm text-gray-500">
                                Date: <?php echo formatDate($valuation['created_at'], 'M d, Y'); ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="../<?php echo e($valuation['report']); ?>" 
                           target="_blank"
                           class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Report
                        </a>
                        <a href="../<?php echo e($valuation['report']); ?>" 
                           download
                           class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download Report
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Contact Card -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Contact Owner</h2>
                    
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-1">Owner Name</p>
                        <p class="font-semibold text-gray-800"><?php echo e($property['owner_name']); ?></p>
                    </div>
                    
                    <?php if (!empty($property['owner_contact'])): ?>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-1">Contact Number</p>
                        <p class="font-semibold text-gray-800"><?php echo e($property['owner_contact']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($property['owner_email'])): ?>
                    <div class="mb-6">
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <p class="font-semibold text-gray-800 break-all"><?php echo e($property['owner_email']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Action Button -->
                    <?php if ($property['purpose'] === 'buy' || $property['purpose'] === 'sell'): ?>
                        <button onclick="initiateTransaction()" 
                                class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Buy Now
                        </button>
                    <?php elseif ($property['purpose'] === 'rent'): ?>
                        <button onclick="initiateTransaction()" 
                                class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                            Rent Now
                        </button>
                    <?php endif; ?>
                    
                    <p class="text-xs text-gray-500 mt-3 text-center">
                        By proceeding, you agree to our terms and conditions
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <?php if (count($images) > 1): ?>
        <span class="lightbox-nav lightbox-prev" onclick="changeLightboxImage(-1)">&#10094;</span>
        <span class="lightbox-nav lightbox-next" onclick="changeLightboxImage(1)">&#10095;</span>
        <?php endif; ?>
        <img id="lightboxImage" src="" alt="Property image">
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        const images = <?php echo json_encode($images); ?>;
        let currentImageIndex = 0;
        
        function changeMainImage(imageSrc, index) {
            document.getElementById('mainImage').src = imageSrc;
            currentImageIndex = index;
        }
        
        function openLightbox(index) {
            currentImageIndex = index;
            document.getElementById('lightboxImage').src = images[currentImageIndex];
            document.getElementById('lightbox').classList.add('active');
        }
        
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
        }
        
        function changeLightboxImage(direction) {
            currentImageIndex += direction;
            if (currentImageIndex < 0) {
                currentImageIndex = images.length - 1;
            } else if (currentImageIndex >= images.length) {
                currentImageIndex = 0;
            }
            document.getElementById('lightboxImage').src = images[currentImageIndex];
        }
        
        // Close lightbox on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                changeLightboxImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeLightboxImage(1);
            }
        });
        
        // Close lightbox on background click
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
        
        function initiateTransaction() {
            if (confirm('Are you sure you want to proceed with this property?')) {
                // Redirect to transaction page (to be implemented in task 5)
                alert('Transaction feature will be implemented in the next phase.');
            }
        }
    </script>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>
