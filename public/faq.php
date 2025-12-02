<?php
/**
 * FAQ Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "FAQ - Property Bazzar";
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
        .property-bazzar-text-red { color: #E31837; }
        .faq-item { cursor: pointer; }
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .faq-answer.active { max-height: 500px; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="relative bg-gradient-to-r from-red-600 to-red-800 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Frequently Asked Questions</h1>
                <p class="text-xl text-red-100">Find answers to common questions</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="space-y-4">
                    <!-- General Questions -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">General Questions</h2>
                    
                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">What is Property Bazzar?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Property Bazzar is a comprehensive real estate platform that connects buyers, sellers, renters, and agents. We provide verified property listings, loan assistance, and secure transaction services.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">Is registration free?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Yes! Registration on Property Bazzar is completely free. You can create an account, browse properties, and list your property without any charges.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">How do I contact property owners?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Once you find a property you're interested in, you can view the contact details of the owner or agent on the property details page. You can call, email, or submit an inquiry through our platform.</p>
                        </div>
                    </div>

                    <!-- For Buyers -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 mt-12">For Buyers & Renters</h2>
                    
                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">How do I search for properties?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Use our advanced search filters to find properties by location, price range, property type, and more. You can also save your searches and get notifications for new listings.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">Are all properties verified?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Yes, all properties listed on Property Bazzar go through a verification process by our admin team before they appear on the platform. This ensures authenticity and quality.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">Can I get a home loan through Property Bazzar?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Yes, we offer home loan assistance. You can apply for pre-approval through our platform, and we'll connect you with trusted lenders offering competitive rates.</p>
                        </div>
                    </div>

                    <!-- For Sellers -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 mt-12">For Sellers & Landlords</h2>
                    
                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">How do I list my property?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Register as an agent or property owner, then navigate to "Add Property" in your dashboard. Fill in the property details, upload photos, and submit for verification. Once approved, your property will be live.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">Is there a fee to list properties?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">No, listing your property on Property Bazzar is completely free. We don't charge any listing fees or commissions.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">How long does verification take?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Property verification typically takes 24-48 hours. Our admin team reviews all details and documents to ensure quality and authenticity.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">Can I edit my property listing?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Yes, you can edit your property listing anytime from your dashboard. Changes will need to be re-verified by our admin team.</p>
                        </div>
                    </div>

                    <!-- Technical -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 mt-12">Technical Support</h2>
                    
                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">I forgot my password. What should I do?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">Click on "Forgot Password" on the login page. Enter your registered email, and we'll send you instructions to reset your password.</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-lg">
                        <div class="faq-item p-6 flex justify-between items-center" onclick="toggleFaq(this)">
                            <h3 class="text-lg font-semibold text-gray-800">How do I report a suspicious listing?</h3>
                            <svg class="w-6 h-6 text-gray-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="faq-answer px-6 pb-6">
                            <p class="text-gray-600">If you encounter a suspicious listing, please contact our support team immediately through the Contact Us page or email support@propertybazzar.com with the property details.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 bg-gray-50 rounded-lg p-8 text-center">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Still Have Questions?</h3>
                    <p class="text-gray-600 mb-6">Our support team is here to help</p>
                    <a href="contact.php" class="inline-block px-8 py-3 property-bazzar-red text-white font-semibold rounded-lg hover:bg-red-700 transition">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        function toggleFaq(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('svg');
            
            answer.classList.toggle('active');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>
