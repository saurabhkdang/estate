<?php
/**
 * Buy Properties Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

// Get search parameters
$location = $_GET['location'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$propertyType = $_GET['property_type'] ?? '';
$bedrooms = $_GET['bedrooms'] ?? '';

$pageTitle = "Buy Properties - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Find Your Dream Home</h1>
                <p class="text-xl text-gray-200 mb-8">Search from thousands of verified properties</p>
                
                <!-- Search Form -->
                <div class="bg-white rounded-lg shadow-2xl p-6">
                    <form action="public_properties.php" method="GET" class="space-y-4">
                        <input type="hidden" name="purpose" value="sale">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <input type="text" name="location" placeholder="City, Neighborhood, ZIP" 
                                   value="<?php echo e($location); ?>"
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            
                            <select name="property_type" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="">Property Type</option>
                                <option value="house">House</option>
                                <option value="apartment">Apartment</option>
                                <option value="condo">Condo</option>
                                <option value="townhouse">Townhouse</option>
                                <option value="land">Land</option>
                            </select>
                            
                            <select name="bedrooms" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="">Bedrooms</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="3">3+</option>
                                <option value="4">4+</option>
                                <option value="5">5+</option>
                            </select>
                            
                            <button type="submit" class="px-6 py-3 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                                Search
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="min_price" placeholder="Min Price" 
                                   value="<?php echo e($minPrice); ?>"
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            <input type="number" name="max_price" placeholder="Max Price" 
                                   value="<?php echo e($maxPrice); ?>"
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Filters -->
    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Searches</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="?location=Mumbai" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Mumbai</a>
                    <a href="?location=Delhi" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Delhi</a>
                    <a href="?location=Bangalore" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Bangalore</a>
                    <a href="?property_type=apartment" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Apartments</a>
                    <a href="?property_type=house" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Houses</a>
                    <a href="?bedrooms=3" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">3 BHK</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Buy With Us -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Why Buy With Property Bazzar?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Verified Listings</h3>
                        <p class="text-gray-600">All properties are verified by our team for authenticity and accuracy</p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Expert Agents</h3>
                        <p class="text-gray-600">Connect with experienced real estate professionals in your area</p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Home Loans</h3>
                        <p class="text-gray-600">Get pre-approved and find competitive mortgage rates</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Buying Guide -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Your Home Buying Journey</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Get Pre-Approved</h3>
                        <p class="text-gray-600 text-sm">Know your budget and strengthen your offer</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Search Properties</h3>
                        <p class="text-gray-600 text-sm">Browse verified listings that match your criteria</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Visit & Inspect</h3>
                        <p class="text-gray-600 text-sm">Schedule viewings and inspect properties</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">4</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Make an Offer</h3>
                        <p class="text-gray-600 text-sm">Submit your offer and close the deal</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Find Your Dream Home?</h2>
                <p class="text-xl text-red-100 mb-8">Start your search today with Property Bazzar</p>
                <a href="public_properties.php?purpose=sale" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Browse All Properties
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
