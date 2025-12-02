<?php
/**
 * How It Works Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "How It Works - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold mb-4">How It Works</h1>
                <p class="text-xl text-red-100">Simple steps to buy, sell, or rent your property</p>
            </div>
        </div>
    </section>

    <!-- For Buyers -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">For Buyers & Renters</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-red-600">1</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Register</h3>
                        <p class="text-gray-600">Create your free account in minutes</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-red-600">2</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Search</h3>
                        <p class="text-gray-600">Browse verified properties matching your needs</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-red-600">3</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Connect</h3>
                        <p class="text-gray-600">Contact owners or agents directly</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-red-600">4</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Close Deal</h3>
                        <p class="text-gray-600">Complete secure transaction</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- For Sellers -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">For Sellers & Landlords</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-green-600">1</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Sign Up</h3>
                        <p class="text-gray-600">Register as agent or owner</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-green-600">2</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">List Property</h3>
                        <p class="text-gray-600">Add property details and photos</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-green-600">3</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Get Verified</h3>
                        <p class="text-gray-600">Admin verifies your listing</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold text-green-600">4</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Sell/Rent</h3>
                        <p class="text-gray-600">Connect with interested buyers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Platform Features</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Verified Listings</h3>
                        <p class="text-gray-600">All properties are verified by our admin team before going live</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Virtual Tours</h3>
                        <p class="text-gray-600">View properties remotely with detailed photos and descriptions</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Direct Communication</h3>
                        <p class="text-gray-600">Connect directly with property owners and agents</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-yellow-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Loan Assistance</h3>
                        <p class="text-gray-600">Get pre-approved for home loans with competitive rates</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-red-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Quick Process</h3>
                        <p class="text-gray-600">Fast listing approval and transaction processing</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="bg-indigo-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">24/7 Support</h3>
                        <p class="text-gray-600">Round-the-clock customer support for all your queries</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Start Your Property Journey?</h2>
                <p class="text-xl text-red-100 mb-8">Join Property Bazzar today</p>
                <a href="../auth/register.php" class="inline-block px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                    Get Started Now
                </a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
