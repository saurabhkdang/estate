<?php
/**
 * Browse Agents Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

// Get all active agents
$sql = "SELECT id, name, email, contact, created_at FROM users WHERE role = 'agent' AND is_active = TRUE ORDER BY created_at DESC";
$result = $conn->query($sql);
$agents = $result->fetch_all(MYSQLI_ASSOC);

// Get property count for each agent
foreach ($agents as &$agent) {
    $agentId = $agent['id'];
    $countSql = "SELECT COUNT(*) as count FROM properties WHERE owner_id = ? AND verification_status = 'approved'";
    $stmt = $conn->prepare($countSql);
    $stmt->bind_param("i", $agentId);
    $stmt->execute();
    $countResult = $stmt->get_result();
    $agent['property_count'] = $countResult->fetch_assoc()['count'];
}

$pageTitle = "Browse Agents - Property Bazzar";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        .property-bazzar-red { background-color: #E31837; }
        .property-bazzar-red-hover:hover { background-color: #C41230; }
        .property-bazzar-text-red { color: #E31837; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-red-600 to-red-800 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Find Verified Agents</h1>
                <p class="text-xl text-red-100">Connect with professional real estate agents</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                    <div>
                        <div class="text-4xl font-bold property-bazzar-text-red mb-2"><?php echo count($agents); ?>+</div>
                        <div class="text-gray-600">Verified Agents</div>
                    </div>
                    <div>
                        <div class="text-4xl font-bold property-bazzar-text-red mb-2">
                            <?php
                            $totalProperties = array_sum(array_column($agents, 'property_count'));
                            echo $totalProperties;
                            ?>+
                        </div>
                        <div class="text-gray-600">Active Listings</div>
                    </div>
                    <div>
                        <div class="text-4xl font-bold property-bazzar-text-red mb-2">100%</div>
                        <div class="text-gray-600">Verified Profiles</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Agents Grid -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <?php if (empty($agents)): ?>
                    <div class="bg-white rounded-lg shadow-md p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No agents available yet</h3>
                        <p class="text-gray-500">Check back soon for verified real estate agents</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($agents as $agent): ?>
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                                <!-- Agent Avatar -->
                                <div class="bg-gradient-to-br from-red-400 to-red-600 h-32 flex items-center justify-center">
                                    <div class="bg-white w-24 h-24 rounded-full flex items-center justify-center">
                                        <svg class="w-12 h-12 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Agent Info -->
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e($agent['name']); ?></h3>
                                    
                                    <div class="space-y-2 mb-4">
                                        <div class="flex items-center text-gray-600 text-sm">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                            <span class="truncate"><?php echo e($agent['email']); ?></span>
                                        </div>

                                        <?php if (!empty($agent['contact'])): ?>
                                            <div class="flex items-center text-gray-600 text-sm">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                                </svg>
                                                <span><?php echo e($agent['contact']); ?></span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex items-center text-gray-600 text-sm">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                            </svg>
                                            <span><?php echo $agent['property_count']; ?> Active Listings</span>
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="public_properties.php?agent=<?php echo $agent['id']; ?>" 
                                           class="flex-1 text-center px-4 py-2 property-bazzar-red text-white font-semibold rounded property-bazzar-red-hover transition">
                                            View Listings
                                        </a>
                                        <?php if (!empty($agent['contact'])): ?>
                                            <a href="tel:<?php echo e($agent['contact']); ?>" 
                                               class="px-4 py-2 bg-green-600 text-white font-semibold rounded hover:bg-green-700 transition">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Why Work With Agents -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Why Work With Our Agents?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Verified Professionals</h3>
                        <p class="text-gray-600">All agents are verified and background-checked</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Expert Guidance</h3>
                        <p class="text-gray-600">Professional advice throughout your property journey</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Time Saving</h3>
                        <p class="text-gray-600">Let experts handle the complex process for you</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Are You a Real Estate Agent?</h2>
                <p class="text-xl text-red-100 mb-8">Join our platform and reach thousands of potential clients</p>
                <a href="../auth/register.php" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Register as Agent
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
