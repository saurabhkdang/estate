<?php
/**
 * Terms & Conditions Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Terms & Conditions - Property Bazzar";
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
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="relative bg-gradient-to-r from-red-600 to-red-800 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Terms & Conditions</h1>
                <p class="text-xl text-red-100">Last updated: November 9, 2025</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto prose prose-lg">
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 mb-8">
                    <p class="text-gray-700">Please read these terms and conditions carefully before using Property Bazzar platform.</p>
                </div>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Acceptance of Terms</h2>
                <p class="text-gray-600 mb-6">
                    By accessing and using Property Bazzar, you accept and agree to be bound by the terms and provision of this agreement. 
                    If you do not agree to these terms, please do not use our services.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">2. User Accounts</h2>
                <p class="text-gray-600 mb-4">To access certain features, you must register for an account. You agree to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Provide accurate, current, and complete information</li>
                    <li>Maintain and update your information</li>
                    <li>Maintain the security of your password</li>
                    <li>Accept responsibility for all activities under your account</li>
                    <li>Notify us immediately of any unauthorized use</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">3. Property Listings</h2>
                <p class="text-gray-600 mb-4">When listing a property, you agree to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Provide accurate and truthful information</li>
                    <li>Have legal authority to list the property</li>
                    <li>Upload genuine photographs and documents</li>
                    <li>Not engage in fraudulent or misleading practices</li>
                    <li>Comply with all applicable laws and regulations</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">4. User Conduct</h2>
                <p class="text-gray-600 mb-4">You agree not to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Use the platform for any illegal purpose</li>
                    <li>Post false, inaccurate, or misleading information</li>
                    <li>Impersonate any person or entity</li>
                    <li>Harass, abuse, or harm other users</li>
                    <li>Interfere with the platform's operation</li>
                    <li>Attempt to gain unauthorized access</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Verification Process</h2>
                <p class="text-gray-600 mb-6">
                    All property listings are subject to verification by our admin team. We reserve the right to reject, remove, 
                    or modify any listing that violates our terms or quality standards.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Transactions</h2>
                <p class="text-gray-600 mb-6">
                    Property Bazzar facilitates connections between buyers, sellers, and renters but is not a party to any transaction. 
                    Users are responsible for conducting their own due diligence and completing transactions independently.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Fees and Payments</h2>
                <p class="text-gray-600 mb-6">
                    Basic property listing is free. We reserve the right to introduce premium features or services with associated fees. 
                    Any such changes will be communicated in advance.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Intellectual Property</h2>
                <p class="text-gray-600 mb-6">
                    All content on Property Bazzar, including text, graphics, logos, and software, is the property of Property Bazzar 
                    or its content suppliers and is protected by intellectual property laws.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Disclaimer of Warranties</h2>
                <p class="text-gray-600 mb-6">
                    Property Bazzar is provided "as is" without warranties of any kind. We do not guarantee the accuracy, completeness, 
                    or reliability of any content or listings on the platform.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">10. Limitation of Liability</h2>
                <p class="text-gray-600 mb-6">
                    Property Bazzar shall not be liable for any indirect, incidental, special, consequential, or punitive damages 
                    resulting from your use of or inability to use the service.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">11. Termination</h2>
                <p class="text-gray-600 mb-6">
                    We reserve the right to terminate or suspend your account and access to the platform at our sole discretion, 
                    without notice, for conduct that violates these terms or is harmful to other users or the platform.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">12. Changes to Terms</h2>
                <p class="text-gray-600 mb-6">
                    We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting. 
                    Your continued use of the platform constitutes acceptance of the modified terms.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">13. Governing Law</h2>
                <p class="text-gray-600 mb-6">
                    These terms shall be governed by and construed in accordance with the laws of India, without regard to 
                    its conflict of law provisions.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">14. Contact Information</h2>
                <p class="text-gray-600 mb-6">
                    For questions about these terms, please contact us at:<br>
                    Email: legal@propertybazzar.com<br>
                    Phone: +91 22 1234 5678
                </p>

                <div class="bg-gray-50 rounded-lg p-6 mt-8">
                    <p class="text-gray-700 text-sm">
                        By using Property Bazzar, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
