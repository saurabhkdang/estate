<?php

/**
 * Homepage - Landing Page
 * Property Bazzar Platform
 * Displays hero section, featured properties, and call-to-action
 */

require_once __DIR__ . '/includes/functions.php';

// Get database connection
$conn = getDBConnection();

// Get 6 most recent approved properties
$sql = "SELECT p.*, u.name as owner_name, u.contact as owner_contact 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        WHERE p.status = 'available' AND p.verification_status = 'approved' 
        ORDER BY p.created_at DESC 
        LIMIT 6";

$result = $conn->query($sql);
$featuredProperties = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = "Welcome to Property Bazzar";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        .property-bazzar-red {
            background-color: #E31837;
        }

        .property-bazzar-red-hover:hover {
            background-color: #C41230;
        }

        .property-bazzar-text-red {
            color: #E31837;
        }

        .property-bazzar-border-red {
            border-color: #E31837;
        }

        .tab-active {
            border-bottom: 3px solid #E31837;
            color: #E31837;
        }

        .tab-active-hero {
            background-color: white !important;
            color: #1f2937 !important;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- Hero Section with Background Image -->
    <section class="relative bg-cover bg-center py-32" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('image.jpeg');">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Hero Title -->
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    The #1 site real estate professionals trust
                </h1>
                
                <!-- Property Type Tabs -->
                <div class="flex justify-center mb-8 gap-4">
                    <a href="public/buy.php" class="px-6 py-2 bg-white text-gray-800 font-semibold rounded-full hover:bg-gray-100 transition">
                        Buy
                    </a>
                    <a href="public/rent.php" class="px-6 py-2 bg-transparent text-white font-semibold rounded-full hover:bg-white hover:text-gray-800 transition border border-white">
                        Rent
                    </a>
                    <a href="public/sell.php" class="px-6 py-2 bg-transparent text-white font-semibold rounded-full hover:bg-white hover:text-gray-800 transition border border-white">
                        Sell
                    </a>
                    <a href="public/mortgage.php" class="px-6 py-2 bg-transparent text-white font-semibold rounded-full hover:bg-white hover:text-gray-800 transition border border-white">
                        Home Loans
                    </a>
                    <a href="public/public_properties.php?status=sold" class="px-6 py-2 bg-transparent text-white font-semibold rounded-full hover:bg-white hover:text-gray-800 transition border border-white">
                        Just Sold
                    </a>
                    <a href="public/find-agents.php" class="px-6 py-2 bg-transparent text-white font-semibold rounded-full hover:bg-white hover:text-gray-800 transition border border-white">
                        Find Agents
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="bg-white rounded-full shadow-2xl p-2 flex items-center max-w-3xl mx-auto">
                    <form action="public/public_properties.php" method="GET" class="flex items-center w-full">
                        <input type="text"
                            name="location"
                            placeholder="Address, School, City, Zip or Neighborhood"
                            class="flex-1 px-6 py-3 text-gray-800 rounded-full focus:outline-none">
                        <button type="submit"
                            class="px-8 py-3 property-bazzar-red text-white font-semibold rounded-full property-bazzar-red-hover transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                
                <!-- Search Alternative -->
                <div class="mt-4 text-white text-sm">
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search it how you'd say it. <a href="#" class="underline hover:text-gray-200">Try it</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Navigation -->
    <section class="py-6 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="public/about.php" class="flex items-center px-6 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium text-gray-700">About Us</span>
                    </a>
                    <a href="public/services.php" class="flex items-center px-6 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        <span class="font-medium text-gray-700">Our Services</span>
                    </a>
                    <a href="public/how-it-works.php" class="flex items-center px-6 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium text-gray-700">How It Works</span>
                    </a>
                    <a href="public/agents.php" class="flex items-center px-6 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                        </svg>
                        <span class="font-medium text-gray-700">Find Agents</span>
                    </a>
                    <a href="public/contact.php" class="flex items-center px-6 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        <span class="font-medium text-gray-700">Contact Us</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Cards Section -->
    <section class="py-8 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Trends Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <div class="relative h-48">
                            <img src="assets/images/placeholder.jpg" alt="Trends" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded">Trends</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-700 line-clamp-2">A Free Home Worth Millions? It's a Real Thing on Nantucket During...</p>
                        </div>
                    </div>

                    <!-- Unique Homes Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <div class="relative h-48">
                            <img src="assets/images/placeholder.jpg" alt="Unique Homes" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-purple-600 text-white text-xs font-semibold rounded">Unique Homes</span>
                            </div>
                            <div class="absolute top-3 right-3 bg-white rounded-full p-2">
                                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-700 line-clamp-2">Old Gold Mine Bunker Carved Into the Side of Arizona Mountai...</p>
                        </div>
                    </div>

                    <!-- Celebrity Real Estate Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <div class="relative h-48">
                            <img src="assets/images/placeholder.jpg" alt="Celebrity Real Estate" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded">Celebrity real estate</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-700 line-clamp-2">EXCLUSIVE: Late Shannen Doherty's Beloved Malibu Mansio...</p>
                        </div>
                    </div>

                    <!-- Weather Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <div class="relative h-48">
                            <img src="assets/images/placeholder.jpg" alt="Weather" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded">Weather</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-700 line-clamp-2">Tropical Storms Humberto and Imelda: Trackers See Storm's Pat...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Home Loan Pre-Approval Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div>
                        <img src="image.jpeg" alt="Home Loan" class="w-full h-96 object-cover rounded-lg shadow-lg">
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Need a home loan? Get pre-approved</h2>
                        <p class="text-gray-600 mb-6">Find a lender who can offer competitive mortgage rates and help you with pre-approval.</p>
                        <a href="customer/apply_loan.php" class="inline-block px-8 py-3 property-bazzar-red text-white font-semibold rounded property-bazzar-red-hover transition">
                            Get pre-approved now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Selling Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-4 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Selling? Compare local listing agents for free</h3>
                            <p class="text-gray-600">Find a trusted expert, no obligations</p>
                        </div>
                    </div>
                    <a href="auth/register.php" class="inline-block px-6 py-3 bg-gray-900 text-white font-semibold rounded hover:bg-gray-800 transition">
                        Start now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Discover How We Can Help Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Discover how we can help</h2>
                
                <!-- Tabs -->
                <div class="flex gap-4 mb-8">
                    <button class="px-6 py-2 bg-gray-900 text-white font-semibold rounded-full">Buying</button>
                    <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-full hover:bg-gray-300">Renting</button>
                    <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-full hover:bg-gray-300">Selling</button>
                </div>

                <!-- Help Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Find out how much you can afford</h3>
                        <p class="text-gray-600 text-sm mb-4">We'll help you estimate your budget range. Save to your buyer profile to help in your search.</p>
                        <a href="#" class="text-gray-900 font-semibold underline text-sm">Try our affordability calculator</a>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                                <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Understand your monthly costs</h3>
                        <p class="text-gray-600 text-sm mb-4">Get an in-depth look at what your monthly and closing costs will look like based on your financial situation and goals.</p>
                        <a href="#" class="text-gray-900 font-semibold underline text-sm">Try our mortgage calculator</a>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Get help with your down payment</h3>
                        <p class="text-gray-600 text-sm mb-4">You may be able to buy a home with just 3.5% down. Saving for that can be challenging—down payment assistance programs can help.</p>
                        <a href="#" class="text-gray-900 font-semibold underline text-sm">Find down payment help</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Browse Homes Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Browse homes in Scottsdale, AZ</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- New Listings -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="New Listings" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">New Listings</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">498</span>
                        </div>
                    </div>

                    <!-- Price Reduced -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="Price Reduced" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">Price Reduced</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">786</span>
                        </div>
                    </div>

                    <!-- Open Houses -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="Open Houses" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">Open Houses</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">269</span>
                        </div>
                    </div>

                    <!-- Recently Sold -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="Recently Sold" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">Recently Sold</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">3,178</span>
                        </div>
                    </div>

                    <!-- New Construction -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="New Construction" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">New Construction</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">402</span>
                        </div>
                    </div>

                    <!-- New Home Communities -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="New Home Communities" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">New Home Communities</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">67</span>
                        </div>
                    </div>

                    <!-- Land -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="Land" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">Land</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">252</span>
                        </div>
                    </div>

                    <!-- Foreclosures -->
                    <div class="relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                        <img src="assets/images/placeholder.jpg" alt="Foreclosures" class="w-full h-40 object-cover">
                        <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full">
                            <span class="font-bold text-gray-800">Foreclosures</span>
                        </div>
                        <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full">
                            <span class="text-sm font-semibold text-gray-700">4</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Selling Section 2 -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-gray-50 rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-4 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Selling? Compare local listing agents for free</h3>
                            <p class="text-gray-600">Find a trusted expert, no obligations</p>
                        </div>
                    </div>
                    <a href="auth/register.php" class="inline-block px-6 py-3 bg-gray-900 text-white font-semibold rounded hover:bg-gray-800 transition">
                        Start now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Results Info Section -->
    <section class="py-8 bg-gray-50 hidden">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Because you searched <span class="property-bazzar-text-red">Popular Locations</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Properties Listed Card -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 property-bazzar-border-red">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-4xl font-bold text-gray-800 mb-2">
                                    <?php
                                    $countResult = $conn->query("SELECT COUNT(*) as count FROM properties WHERE verification_status = 'approved'");
                                    $propertyCount = $countResult->fetch_assoc()['count'];
                                    echo number_format($propertyCount);
                                    ?>
                                </div>
                                <div class="text-gray-600 font-medium mb-1">Properties listed for you</div>
                                <a href="public/public_properties.php" class="property-bazzar-text-red text-sm font-semibold hover:underline flex items-center">
                                    Continue last search
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="text-yellow-500">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Owner Properties Card -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-4xl font-bold text-gray-800 mb-2">
                                    <?php
                                    $ownerResult = $conn->query("SELECT COUNT(*) as count FROM properties WHERE verification_status = 'approved' AND purpose IN ('sell', 'rent')");
                                    $ownerCount = $ownerResult->fetch_assoc()['count'];
                                    echo number_format($ownerCount);
                                    ?>+
                                </div>
                                <div class="text-gray-600 font-medium mb-1">Owner Properties</div>
                                <a href="public/public_properties.php?owner=true" class="property-bazzar-text-red text-sm font-semibold hover:underline flex items-center">
                                    See all
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="text-green-500">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Localities Card -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-4xl font-bold text-gray-800 mb-2">200+</div>
                                <div class="text-gray-600 font-medium mb-1">Properties in Popular localities</div>
                                <a href="public/public_properties.php?popular=true" class="property-bazzar-text-red text-sm font-semibold hover:underline flex items-center">
                                    See all
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="text-blue-500">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Featured Properties</h2>
                    <p class="text-gray-600">Discover our latest verified property listings</p>
                </div>

                <?php if (empty($featuredProperties)): ?>
                    <div class="bg-gray-100 rounded-lg p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No properties available yet</h3>
                        <p class="text-gray-500">Check back soon for new listings</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($featuredProperties as $property): ?>
                            <?php
                            $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                            $firstImage = !empty($images) ? trim($images[0]) : 'assets/images/placeholder.jpg';
                            ?>
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition border border-gray-200">
                                <!-- Property Image -->
                                <div class="relative h-52 bg-gray-200">
                                    <img src="<?php echo e($firstImage); ?>"
                                        alt="<?php echo e($property['title']); ?>"
                                        class="w-full h-full object-cover"
                                        onerror="this.src='assets/images/placeholder.jpg'">
                                    <div class="absolute top-3 right-3">
                                        <span class="px-3 py-1 property-bazzar-red text-white text-xs font-semibold rounded">
                                            <?php echo e(ucfirst($property['type'])); ?>
                                        </span>
                                    </div>
                                    <div class="absolute top-3 left-3">
                                        <span class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded">
                                            For <?php echo e(ucfirst($property['purpose'])); ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Property Details -->
                                <div class="p-5">
                                    <div class="mb-3">
                                        <span class="text-2xl font-bold property-bazzar-text-red">
                                            <?php echo formatPrice($property['price']); ?>
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-1">
                                        <?php echo e($property['title']); ?>
                                    </h3>

                                    <div class="flex items-center text-gray-600 text-sm mb-3">
                                        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span class="truncate"><?php echo e($property['location']); ?></span>
                                    </div>

                                    <?php if (!empty($property['area'])): ?>
                                        <div class="flex items-center text-gray-600 text-sm mb-4">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                            </svg>
                                            <span><?php echo e($property['area']); ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <a href="public/public_properties.php?id=<?php echo $property['id']; ?>"
                                        class="block w-full text-center px-4 py-2 property-bazzar-red text-white font-semibold rounded property-bazzar-red-hover transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="text-center mt-10">
                        <a href="public/public_properties.php"
                            class="inline-block px-10 py-3 property-bazzar-red text-white font-semibold rounded property-bazzar-red-hover transition">
                            View All Properties
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Promotional Banner Section -->
    <section class="py-12 bg-gradient-to-r from-red-50 to-orange-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 p-8">
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">
                                Share your story and <span class="property-bazzar-text-red">WIN</span>
                            </h2>
                            <p class="text-xl text-gray-700 mb-4">
                                vouchers worth <span class="property-bazzar-text-red font-bold">₹5000</span>
                            </p>
                            <p class="text-lg text-gray-600 mb-6">
                                <span class="property-bazzar-text-red font-semibold">#PropertyBazzarJourney</span>
                            </p>
                            <button class="px-8 py-3 property-bazzar-red text-white font-semibold rounded property-bazzar-red-hover transition">
                                Click Here
                            </button>
                        </div>
                        <div class="md:w-1/2 bg-gradient-to-br from-red-100 to-orange-100 p-8 flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-32 h-32 mx-auto text-red-600 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"></path>
                                </svg>
                                <p class="text-gray-700 font-semibold">Win Amazing Prizes!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Get Started?</h2>
                <p class="text-xl mb-8 text-red-100">
                    Join thousands of users who trust Property Bazzar for their real estate needs
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <?php if (!isLoggedIn()): ?>
                        <a href="auth/register.php"
                            class="px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                            Register Now
                        </a>
                        <a href="auth/login.php"
                            class="px-8 py-3 bg-red-700 text-white font-semibold rounded-lg hover:bg-red-800 transition border-2 border-white">
                            Login
                        </a>
                    <?php else: ?>
                        <?php
                        $currentUser = getCurrentUser();
                        $dashboardUrl = match ($currentUser['role']) {
                            'admin' => 'admin/dashboard.php',
                            'agent' => 'agent/dashboard.php',
                            'customer' => 'customer/dashboard.php',
                            default => 'customer/browse_properties.php'
                        };
                        ?>
                        <a href="<?php echo $dashboardUrl; ?>"
                            class="px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                            Go to Dashboard
                        </a>
                        <a href="customer/browse_properties.php"
                            class="px-8 py-3 bg-red-700 text-white font-semibold rounded-lg hover:bg-red-800 transition border-2 border-white">
                            Browse Properties
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-8 text-center">
                    Why Choose <span class="property-bazzar-text-red">Property Bazzar</span>?
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <?php
                    // Get statistics
                    $statsQueries = [
                        'properties' => "SELECT COUNT(*) as count FROM properties WHERE verification_status = 'approved'",
                        'users' => "SELECT COUNT(*) as count FROM users WHERE is_active = TRUE",
                        'transactions' => "SELECT COUNT(*) as count FROM transactions WHERE status = 'completed'",
                        'agents' => "SELECT COUNT(*) as count FROM users WHERE role = 'agent' AND is_active = TRUE"
                    ];

                    $stats = [];
                    foreach ($statsQueries as $key => $query) {
                        $result = $conn->query($query);
                        $stats[$key] = $result->fetch_assoc()['count'];
                    }
                    ?>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                        <div class="text-4xl font-bold property-bazzar-text-red mb-2"><?php echo number_format($stats['properties']); ?>+</div>
                        <div class="text-gray-600 font-medium">Properties Listed</div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                        <div class="text-4xl font-bold text-green-600 mb-2"><?php echo number_format($stats['users']); ?>+</div>
                        <div class="text-gray-600 font-medium">Happy Customers</div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                        <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo number_format($stats['transactions']); ?>+</div>
                        <div class="text-gray-600 font-medium">Successful Deals</div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                        <div class="text-4xl font-bold text-orange-600 mb-2"><?php echo number_format($stats['agents']); ?>+</div>
                        <div class="text-gray-600 font-medium">Verified Agents</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('[data-tab]');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Get parent section to determine which tab group
                    const isHeroTab = this.classList.contains('tab-active-hero') || 
                                     this.closest('section').classList.contains('relative');

                    if (isHeroTab) {
                        // Hero tabs
                        const heroTabs = document.querySelectorAll('section.relative [data-tab]');
                        heroTabs.forEach(t => {
                            t.classList.remove('tab-active-hero', 'bg-white', 'text-gray-800');
                            t.classList.add('bg-transparent', 'text-white', 'border', 'border-white');
                        });
                        this.classList.add('tab-active-hero', 'bg-white', 'text-gray-800');
                        this.classList.remove('bg-transparent', 'text-white', 'border', 'border-white');
                    } else {
                        // Regular tabs
                        tabs.forEach(t => t.classList.remove('tab-active'));
                        this.classList.add('tab-active');
                    }

                    // Get the tab type
                    const tabType = this.getAttribute('data-tab');

                    // Update form action or redirect based on tab
                    if (tabType === 'post-free') {
                        window.location.href = 'agent/add_property.php';
                    }
                });
            });
        });
    </script>
</body>

</html>