<?php
/**
 * Rent Properties Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = "Rent Properties - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Find Your Perfect Rental</h1>
                <p class="text-xl text-gray-200 mb-8">Discover apartments, houses, and more for rent</p>
                
                <!-- Search Form -->
                <div class="bg-white rounded-lg shadow-2xl p-6">
                    <form action="public_properties.php" method="GET" class="space-y-4">
                        <input type="hidden" name="purpose" value="rent">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <input type="text" name="location" placeholder="City, Neighborhood, ZIP" 
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            
                            <select name="property_type" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="">Property Type</option>
                                <option value="apartment">Apartment</option>
                                <option value="house">House</option>
                                <option value="condo">Condo</option>
                                <option value="studio">Studio</option>
                            </select>
                            
                            <select name="bedrooms" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="">Bedrooms</option>
                                <option value="1">1 BR</option>
                                <option value="2">2 BR</option>
                                <option value="3">3 BR</option>
                                <option value="4">4+ BR</option>
                            </select>
                            
                            <button type="submit" class="px-6 py-3 property-bazzar-red text-white font-semibold rounded-lg property-bazzar-red-hover transition">
                                Search Rentals
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" name="min_price" placeholder="Min Monthly Rent" 
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            <input type="number" name="max_price" placeholder="Max Monthly Rent" 
                                   class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Rental Locations -->
    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Rental Locations</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="?location=Mumbai&purpose=rent" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Mumbai Rentals</a>
                    <a href="?location=Delhi&purpose=rent" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Delhi Rentals</a>
                    <a href="?location=Bangalore&purpose=rent" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Bangalore Rentals</a>
                    <a href="?location=Pune&purpose=rent" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Pune Rentals</a>
                    <a href="?property_type=apartment&purpose=rent" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 transition text-sm">Apartments</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Rent With Us -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Why Rent With Property Bazzar?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Verified Listings</h3>
                        <p class="text-gray-600">All rental properties are verified for authenticity</p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Instant Alerts</h3>
                        <p class="text-gray-600">Get notified when new rentals match your criteria</p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Direct Contact</h3>
                        <p class="text-gray-600">Connect directly with property owners and agents</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rental Guide -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Your Rental Journey</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Search</h3>
                        <p class="text-gray-600 text-sm">Browse available rentals in your area</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Schedule Tour</h3>
                        <p class="text-gray-600 text-sm">Visit properties that interest you</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Apply</h3>
                        <p class="text-gray-600 text-sm">Submit your rental application</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">4</div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Move In</h3>
                        <p class="text-gray-600 text-sm">Sign lease and move into your new home</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rental Tips -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Rental Tips & Resources</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">First-Time Renter's Guide</h3>
                        <p class="text-gray-600 mb-4">Everything you need to know about renting your first apartment</p>
                        <a href="#" class="property-bazzar-text-red font-semibold hover:underline">Read More →</a>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Rental Application Checklist</h3>
                        <p class="text-gray-600 mb-4">Documents and information you'll need to apply</p>
                        <a href="#" class="property-bazzar-text-red font-semibold hover:underline">Read More →</a>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Understanding Lease Agreements</h3>
                        <p class="text-gray-600 mb-4">Key terms and clauses to look for in your rental contract</p>
                        <a href="#" class="property-bazzar-text-red font-semibold hover:underline">Read More →</a>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Renters Insurance Guide</h3>
                        <p class="text-gray-600 mb-4">Protect your belongings with the right insurance coverage</p>
                        <a href="#" class="property-bazzar-text-red font-semibold hover:underline">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Find Your Next Rental?</h2>
                <p class="text-xl text-red-100 mb-8">Start browsing available rentals today</p>
                <a href="public_properties.php?purpose=rent" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Browse Rentals
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
