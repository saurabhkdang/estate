<?php
/**
 * New Construction Properties Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = "New Construction Homes - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">New Construction Homes</h1>
                <p class="text-xl text-gray-200 mb-8">Discover brand new homes and communities</p>
                
                <!-- Search Form -->
                <div class="bg-white rounded-lg shadow-2xl p-6">
                    <form action="public_properties.php" method="GET" class="flex gap-4">
                        <input type="hidden" name="construction_status" value="new">
                        <input type="text" name="location" placeholder="Enter city or ZIP code" 
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <button type="submit" class="px-8 py-3 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                            Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits of New Construction -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Why Choose New Construction?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Modern Design</h3>
                        <p class="text-gray-600 text-sm">Latest architectural trends and layouts</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Energy Efficient</h3>
                        <p class="text-gray-600 text-sm">Lower utility bills and eco-friendly</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Warranty Coverage</h3>
                        <p class="text-gray-600 text-sm">Builder warranties for peace of mind</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Customization</h3>
                        <p class="text-gray-600 text-sm">Choose finishes and upgrades</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Communities -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Featured New Home Communities</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <img src="../image.jpeg" alt="Community" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Now Selling</span>
                                <span class="text-gray-600 text-sm">15 Homes Available</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Sunrise Meadows</h3>
                            <p class="text-gray-600 text-sm mb-4">Mumbai, Maharashtra</p>
                            <p class="text-gray-700 mb-4">Starting from <span class="text-2xl font-bold property-bazzar-text-red">₹75 Lakhs</span></p>
                            <a href="#" class="block text-center px-4 py-2 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                                View Community
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <img src="../image.jpeg" alt="Community" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Now Selling</span>
                                <span class="text-gray-600 text-sm">8 Homes Available</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Green Valley Estates</h3>
                            <p class="text-gray-600 text-sm mb-4">Bangalore, Karnataka</p>
                            <p class="text-gray-700 mb-4">Starting from <span class="text-2xl font-bold property-bazzar-text-red">₹1.2 Cr</span></p>
                            <a href="#" class="block text-center px-4 py-2 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                                View Community
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <img src="../image.jpeg" alt="Community" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">Coming Soon</span>
                                <span class="text-gray-600 text-sm">25 Homes Planned</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Lakeside Heights</h3>
                            <p class="text-gray-600 text-sm mb-4">Pune, Maharashtra</p>
                            <p class="text-gray-700 mb-4">Starting from <span class="text-2xl font-bold property-bazzar-text-red">₹90 Lakhs</span></p>
                            <a href="#" class="block text-center px-4 py-2 border-2 property-bazzar-border-red property-bazzar-text-red font-semibold rounded-lg hover:bg-red-50 transition">
                                Get Updates
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Builder Information -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Top Builders</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition">
                        <div class="h-20 flex items-center justify-center mb-4">
                            <div class="text-2xl font-bold text-gray-400">BUILDER 1</div>
                        </div>
                        <p class="text-gray-600 text-sm">12 Communities</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition">
                        <div class="h-20 flex items-center justify-center mb-4">
                            <div class="text-2xl font-bold text-gray-400">BUILDER 2</div>
                        </div>
                        <p class="text-gray-600 text-sm">8 Communities</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition">
                        <div class="h-20 flex items-center justify-center mb-4">
                            <div class="text-2xl font-bold text-gray-400">BUILDER 3</div>
                        </div>
                        <p class="text-gray-600 text-sm">15 Communities</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition">
                        <div class="h-20 flex items-center justify-center mb-4">
                            <div class="text-2xl font-bold text-gray-400">BUILDER 4</div>
                        </div>
                        <p class="text-gray-600 text-sm">6 Communities</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Find Your Perfect New Home</h2>
                <p class="text-xl text-red-100 mb-8">Explore new construction homes and communities</p>
                <a href="public_properties.php?construction_status=new" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Browse New Homes
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
