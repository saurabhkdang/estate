<?php
/**
 * Find Real Estate Agents Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

// Get all agents with profile information
$agents = [];
try {
    $sql = "SELECT u.id, u.name, u.email, u.contact, u.phone, u.whatsapp, 
            u.profile_picture, u.bio, u.specialization, u.experience_years, 
            u.license_number, u.office_address, u.website, u.linkedin, 
            u.facebook, u.twitter, u.is_active,
            COALESCE(COUNT(p.id), 0) as property_count 
            FROM users u 
            LEFT JOIN properties p ON u.id = p.owner_id AND p.verification_status = 'approved'
            WHERE u.role = 'agent' AND u.is_active = 1
            GROUP BY u.id, u.name, u.email, u.contact, u.phone, u.whatsapp,
                     u.profile_picture, u.bio, u.specialization, u.experience_years,
                     u.license_number, u.office_address, u.website, u.linkedin,
                     u.facebook, u.twitter, u.is_active
            ORDER BY property_count DESC";
    
    $result = $conn->query($sql);
    if ($result) {
        $agents = $result->fetch_all(MYSQLI_ASSOC);
    }
} catch (Exception $e) {
    // Log error but continue to show page
    error_log("Error fetching agents: " . $e->getMessage());
}

$pageTitle = "Find Real Estate Agents - Property Bazzar";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .property-bazzar-red { background-color: #E31837; }
        .property-bazzar-red-hover:hover { background-color: #C41230; }
        .property-bazzar-text-red { color: #E31837; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="relative bg-cover bg-center py-24" style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('../image.jpeg');">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Find Your Perfect Real Estate Agent</h1>
                <p class="text-xl text-gray-200 mb-8">Connect with experienced professionals in your area</p>
                
                <!-- Search Form -->
                <div class="bg-white rounded-lg shadow-2xl p-6">
                    <form action="" method="GET" class="flex gap-4">
                        <input type="text" name="location" placeholder="Enter city or ZIP code" 
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <button type="submit" class="px-8 py-3 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                            Search Agents
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Work With an Agent -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Why Work With a Real Estate Agent?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Expert Knowledge</h3>
                        <p class="text-gray-600">Local market expertise and property insights</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Save Time</h3>
                        <p class="text-gray-600">Let professionals handle the complex process</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Better Deals</h3>
                        <p class="text-gray-600">Negotiate the best price and terms</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Agents -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Top Rated Agents</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php if (count($agents) > 0): ?>
                        <?php foreach (array_slice($agents, 0, 6) as $agent): ?>
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                                <div class="h-48 bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center">
                                    <?php if ($agent['profile_picture']): ?>
                                        <img src="../assets/images/uploads/profiles/<?php echo e($agent['profile_picture']); ?>" 
                                             alt="<?php echo e($agent['name']); ?>" 
                                             class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                                    <?php else: ?>
                                        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center shadow-lg">
                                            <svg class="w-20 h-20 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-800 mb-1"><?php echo e($agent['name']); ?></h3>
                                    
                                    <?php if ($agent['specialization']): ?>
                                        <p class="text-sm text-red-600 font-semibold mb-2"><?php echo e($agent['specialization']); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($agent['experience_years']): ?>
                                        <p class="text-xs text-gray-500 mb-3">
                                            <?php echo $agent['experience_years']; ?> years of experience
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($agent['bio']): ?>
                                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                            <?php echo e(substr($agent['bio'], 0, 100)) . (strlen($agent['bio']) > 100 ? '...' : ''); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <p class="text-gray-600 text-sm mb-3">
                                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                        </svg>
                                        <?php echo $agent['property_count']; ?> Active Listings
                                    </p>
                                    
                                    <div class="space-y-2 mb-4 text-sm">
                                        <?php if ($agent['office_address']): ?>
                                            <p class="text-gray-600 flex items-start">
                                                <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="line-clamp-2"><?php echo e($agent['office_address']); ?></span>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <p class="text-gray-600">
                                            <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                            <?php echo e($agent['email']); ?>
                                        </p>
                                        
                                        <?php if ($agent['phone'] || $agent['contact']): ?>
                                            <p class="text-gray-600">
                                                <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                                </svg>
                                                <?php echo e($agent['phone'] ?: $agent['contact']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Social Links -->
                                    <?php if ($agent['website'] || $agent['linkedin'] || $agent['facebook'] || $agent['twitter']): ?>
                                        <div class="flex gap-2 mb-4">
                                            <?php if ($agent['website']): ?>
                                                <a href="<?php echo e($agent['website']); ?>" target="_blank" class="text-gray-600 hover:text-red-600">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.56-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.56.5.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.498-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.147.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($agent['linkedin']): ?>
                                                <a href="<?php echo e($agent['linkedin']); ?>" target="_blank" class="text-gray-600 hover:text-blue-600">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"></path>
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($agent['facebook']): ?>
                                                <a href="<?php echo e($agent['facebook']); ?>" target="_blank" class="text-gray-600 hover:text-blue-800">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M20 10c0-5.523-4.477-10-10-10S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="flex gap-2 mb-3">
                                        <a href="agent-profile.php?id=<?php echo $agent['id']; ?>" 
                                           class="flex-1 text-center px-4 py-2 border-2 border-red-600 property-bazzar-text-red font-semibold rounded-lg hover:bg-red-50 transition">
                                            View Profile
                                        </a>
                                        <?php if ($agent['whatsapp']): ?>
                                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $agent['whatsapp']); ?>" 
                                               target="_blank"
                                               class="px-4 py-2 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <a href="mailto:<?php echo e($agent['email']); ?>" 
                                       class="block text-center px-4 py-2 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                                        Contact Agent
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-3 text-center py-12">
                            <p class="text-gray-600 text-lg">No agents available at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Become an Agent -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-gray-50 rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-4 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Are you a real estate professional?</h3>
                            <p class="text-gray-600">Join our network of top agents</p>
                        </div>
                    </div>
                    <a href="../auth/register.php" class="inline-block px-6 py-3 bg-gray-900 text-white font-semibold rounded hover:bg-gray-800 transition">
                        Join Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Work With an Agent?</h2>
                <p class="text-xl text-red-100 mb-8">Find the perfect agent for your real estate needs</p>
                <a href="../public/contact.php" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Get Started
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
