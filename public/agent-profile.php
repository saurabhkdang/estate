<?php
/**
 * Public Agent Profile View
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();
$agentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch agent profile
$agent = null;
if ($agentId > 0) {
    $sql = "SELECT u.*, 
            COALESCE(COUNT(DISTINCT p.id), 0) as property_count,
            COALESCE(COUNT(DISTINCT t.id), 0) as transaction_count
            FROM users u 
            LEFT JOIN properties p ON u.id = p.owner_id AND p.verification_status = 'approved'
            LEFT JOIN transactions t ON u.id = t.agent_id AND t.status = 'completed'
            WHERE u.id = ? AND u.role = 'agent' AND u.is_active = 1
            GROUP BY u.id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $agent = $result->fetch_assoc();
    $stmt->close();
}

if (!$agent) {
    header("Location: find-agents.php");
    exit();
}

// Fetch agent's properties
$sql = "SELECT * FROM properties WHERE owner_id = ? AND verification_status = 'approved' ORDER BY created_at DESC LIMIT 6";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$properties = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = e($agent['name']) . " - Real Estate Agent - Property Bazzar";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .property-bazzar-red { background-color: #E31837; }
        .property-bazzar-red-hover:hover { background-color: #C41230; }
        .property-bazzar-text-red { color: #E31837; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <!-- Agent Profile Header -->
    <section class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-8">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <!-- Profile Picture -->
                    <div class="flex-shrink-0">
                        <?php if ($agent['profile_picture']): ?>
                            <img src="../assets/images/uploads/profiles/<?php echo e($agent['profile_picture']); ?>" 
                                 alt="<?php echo e($agent['name']); ?>" 
                                 class="w-48 h-48 rounded-lg object-cover shadow-lg">
                        <?php else: ?>
                            <div class="w-48 h-48 rounded-lg bg-gray-300 flex items-center justify-center shadow-lg">
                                <svg class="w-24 h-24 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Agent Info -->
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold text-gray-900 mb-2"><?php echo e($agent['name']); ?></h1>
                        
                        <?php if ($agent['specialization']): ?>
                            <p class="text-xl property-bazzar-text-red font-semibold mb-3"><?php echo e($agent['specialization']); ?></p>
                        <?php endif; ?>
                        
                        <div class="flex flex-wrap gap-4 mb-4">
                            <?php if ($agent['experience_years']): ?>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><?php echo $agent['experience_years']; ?> years experience</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                <span><?php echo $agent['property_count']; ?> Active Listings</span>
                            </div>
                            
                            <div class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span><?php echo $agent['transaction_count']; ?> Completed Deals</span>
                            </div>
                        </div>

                        <?php if ($agent['license_number']): ?>
                            <p class="text-sm text-gray-500 mb-4">License: <?php echo e($agent['license_number']); ?></p>
                        <?php endif; ?>

                        <!-- Contact Buttons -->
                        <div class="flex flex-wrap gap-3">
                            <a href="mailto:<?php echo e($agent['email']); ?>" 
                               class="px-6 py-3 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                                Email Agent
                            </a>
                            
                            <?php if ($agent['phone'] || $agent['contact']): ?>
                                <a href="tel:<?php echo e($agent['phone'] ?: $agent['contact']); ?>" 
                                   class="px-6 py-3 bg-gray-800 text-white font-semibold rounded-lg hover:bg-gray-700 transition flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                    </svg>
                                    Call Now
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($agent['whatsapp']): ?>
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $agent['whatsapp']); ?>" 
                                   target="_blank"
                                   class="px-6 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                    WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <?php if ($agent['bio']): ?>
                            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4">About Me</h2>
                                <p class="text-gray-700 whitespace-pre-line"><?php echo e($agent['bio']); ?></p>
                            </div>
                        <?php endif; ?>

                        <!-- Properties -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent Listings</h2>
                            <?php if (!empty($properties)): ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <?php foreach ($properties as $property): 
                                        $images = json_decode($property['images'], true);
                                        $firstImage = !empty($images) ? $images[0] : null;
                                    ?>
                                        <a href="property-details.php?id=<?php echo $property['id']; ?>" 
                                           class="block border rounded-lg overflow-hidden hover:shadow-lg transition">
                                            <?php if ($firstImage): ?>
                                                <img src="../assets/images/uploads/<?php echo e($firstImage); ?>" 
                                                     alt="<?php echo e($property['title']); ?>" 
                                                     class="w-full h-48 object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                                    <span class="text-gray-400">No image</span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="p-4">
                                                <h3 class="font-semibold text-gray-900 mb-2"><?php echo e($property['title']); ?></h3>
                                                <p class="property-bazzar-text-red font-bold"><?php echo formatPrice($property['price']); ?></p>
                                                <p class="text-sm text-gray-600"><?php echo e($property['location']); ?></p>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-gray-600">No active listings at the moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <!-- Contact Info -->
                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Contact Information</h3>
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-gray-600 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="text-gray-900"><?php echo e($agent['email']); ?></p>
                                    </div>
                                </div>
                                
                                <?php if ($agent['phone'] || $agent['contact']): ?>
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-gray-600 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-gray-500">Phone</p>
                                            <p class="text-gray-900"><?php echo e($agent['phone'] ?: $agent['contact']); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($agent['office_address']): ?>
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-gray-600 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-gray-500">Office Address</p>
                                            <p class="text-gray-900"><?php echo e($agent['office_address']); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <?php if ($agent['website'] || $agent['linkedin'] || $agent['facebook'] || $agent['twitter']): ?>
                            <div class="bg-white rounded-lg shadow-md p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">Connect Online</h3>
                                <div class="space-y-2">
                                    <?php if ($agent['website']): ?>
                                        <a href="<?php echo e($agent['website']); ?>" target="_blank" 
                                           class="flex items-center text-gray-700 hover:text-red-600 transition">
                                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.56-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.56.5.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.498-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.147.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"></path>
                                            </svg>
                                            Website
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($agent['linkedin']): ?>
                                        <a href="<?php echo e($agent['linkedin']); ?>" target="_blank" 
                                           class="flex items-center text-gray-700 hover:text-blue-600 transition">
                                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"></path>
                                            </svg>
                                            LinkedIn
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($agent['facebook']): ?>
                                        <a href="<?php echo e($agent['facebook']); ?>" target="_blank" 
                                           class="flex items-center text-gray-700 hover:text-blue-800 transition">
                                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M20 10c0-5.523-4.477-10-10-10S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd"></path>
                                            </svg>
                                            Facebook
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($agent['twitter']): ?>
                                        <a href="<?php echo e($agent['twitter']); ?>" target="_blank" 
                                           class="flex items-center text-gray-700 hover:text-blue-400 transition">
                                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                            </svg>
                                            Twitter
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
