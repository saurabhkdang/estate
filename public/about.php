<?php
/**
 * About Us Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = "About Us - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold mb-4">About Property Bazzar</h1>
                <p class="text-xl text-red-100">Your trusted partner in real estate since 2020</p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-6">Our Story</h2>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            Property Bazzar was founded with a simple mission: to make real estate transactions transparent, 
                            efficient, and accessible to everyone. We recognized the challenges people face when buying, 
                            selling, or renting properties and set out to create a platform that addresses these pain points.
                        </p>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            Today, we're proud to be one of the leading real estate platforms, connecting thousands of 
                            buyers, sellers, and renters with verified agents and quality properties across the country.
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            Our commitment to innovation, transparency, and customer satisfaction drives everything we do.
                        </p>
                    </div>
                    <div>
                        <img src="../image.jpeg" alt="Our Story" class="rounded-lg shadow-xl w-full h-96 object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h3>
                        <p class="text-gray-600 leading-relaxed">
                            To revolutionize the real estate industry by providing a transparent, efficient, and 
                            user-friendly platform that empowers individuals to make informed property decisions 
                            with confidence and ease.
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h3>
                        <p class="text-gray-600 leading-relaxed">
                            To become the most trusted and comprehensive real estate platform in the country, 
                            where every property transaction is seamless, secure, and satisfying for all parties involved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Our Core Values</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Transparency</h3>
                        <p class="text-gray-600">We believe in complete transparency in all our dealings and property listings.</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Trust</h3>
                        <p class="text-gray-600">Building lasting relationships through verified listings and reliable service.</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Innovation</h3>
                        <p class="text-gray-600">Continuously improving our platform with cutting-edge technology.</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Quality</h3>
                        <p class="text-gray-600">Ensuring every property meets our high standards of verification.</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Customer First</h3>
                        <p class="text-gray-600">Your satisfaction and success are at the heart of everything we do.</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Efficiency</h3>
                        <p class="text-gray-600">Streamlining processes to save you time and effort.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 text-center">Our Leadership Team</h2>
                <p class="text-gray-600 text-center mb-12">Meet the people driving Property Bazzar forward</p>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="h-64 bg-gradient-to-br from-red-400 to-red-600"></div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Rajesh Kumar</h3>
                            <p class="text-gray-600 text-sm mb-2">Founder & CEO</p>
                            <p class="text-gray-500 text-xs">15+ years in real estate</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="h-64 bg-gradient-to-br from-blue-400 to-blue-600"></div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Priya Sharma</h3>
                            <p class="text-gray-600 text-sm mb-2">Chief Technology Officer</p>
                            <p class="text-gray-500 text-xs">Tech innovation expert</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="h-64 bg-gradient-to-br from-green-400 to-green-600"></div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Amit Patel</h3>
                            <p class="text-gray-600 text-sm mb-2">Head of Operations</p>
                            <p class="text-gray-500 text-xs">Operations excellence</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="h-64 bg-gradient-to-br from-purple-400 to-purple-600"></div>
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Sneha Reddy</h3>
                            <p class="text-gray-600 text-sm mb-2">Head of Customer Success</p>
                            <p class="text-gray-500 text-xs">Customer satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 property-bazzar-red text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Join Our Growing Community</h2>
                <p class="text-xl text-red-100 mb-8">
                    Experience the future of real estate with Property Bazzar
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="../auth/register.php" class="px-8 py-3 bg-white property-bazzar-text-red font-semibold rounded-lg hover:bg-gray-100 transition">
                        Get Started
                    </a>
                    <a href="contact.php" class="px-8 py-3 bg-red-700 text-white font-semibold rounded-lg hover:bg-red-800 transition border-2 border-white">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
