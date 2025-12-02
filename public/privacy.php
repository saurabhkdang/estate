<?php
/**
 * Privacy Policy Page
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
$pageTitle = "Privacy Policy - Property Bazzar";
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
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Privacy Policy</h1>
                <p class="text-xl text-red-100">Last updated: November 9, 2025</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto prose prose-lg">
                <div class="bg-blue-50 border-l-4 border-blue-400 p-6 mb-8">
                    <p class="text-gray-700">Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p>
                </div>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Information We Collect</h2>
                <p class="text-gray-600 mb-4">We collect the following types of information:</p>
                
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Personal Information</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Name, email address, and phone number</li>
                    <li>Account credentials</li>
                    <li>Property details and documents</li>
                    <li>Transaction history</li>
                    <li>Communication preferences</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-800 mb-3">Automatically Collected Information</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>IP address and browser type</li>
                    <li>Device information</li>
                    <li>Usage data and analytics</li>
                    <li>Cookies and similar technologies</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">2. How We Use Your Information</h2>
                <p class="text-gray-600 mb-4">We use your information to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Provide and maintain our services</li>
                    <li>Process property listings and transactions</li>
                    <li>Communicate with you about your account</li>
                    <li>Send notifications and updates</li>
                    <li>Improve our platform and user experience</li>
                    <li>Prevent fraud and ensure security</li>
                    <li>Comply with legal obligations</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">3. Information Sharing</h2>
                <p class="text-gray-600 mb-4">We may share your information with:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li><strong>Other Users:</strong> Property details and contact information are visible to interested parties</li>
                    <li><strong>Service Providers:</strong> Third-party vendors who assist in operating our platform</li>
                    <li><strong>Legal Authorities:</strong> When required by law or to protect our rights</li>
                    <li><strong>Business Transfers:</strong> In case of merger, acquisition, or sale of assets</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">4. Data Security</h2>
                <p class="text-gray-600 mb-6">
                    We implement appropriate technical and organizational measures to protect your personal information. 
                    However, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Cookies and Tracking</h2>
                <p class="text-gray-600 mb-6">
                    We use cookies and similar tracking technologies to enhance your experience, analyze usage patterns, 
                    and personalize content. You can control cookie settings through your browser preferences.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Your Rights</h2>
                <p class="text-gray-600 mb-4">You have the right to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Object to processing of your data</li>
                    <li>Withdraw consent at any time</li>
                    <li>Export your data</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Data Retention</h2>
                <p class="text-gray-600 mb-6">
                    We retain your personal information for as long as necessary to provide our services and comply with legal obligations. 
                    When data is no longer needed, we securely delete or anonymize it.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Third-Party Links</h2>
                <p class="text-gray-600 mb-6">
                    Our platform may contain links to third-party websites. We are not responsible for the privacy practices 
                    of these external sites. Please review their privacy policies before providing any information.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Children's Privacy</h2>
                <p class="text-gray-600 mb-6">
                    Our services are not intended for individuals under 18 years of age. We do not knowingly collect 
                    personal information from children.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">10. Changes to Privacy Policy</h2>
                <p class="text-gray-600 mb-6">
                    We may update this privacy policy from time to time. We will notify you of any changes by posting 
                    the new policy on this page and updating the "Last updated" date.
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mb-4">11. Contact Us</h2>
                <p class="text-gray-600 mb-6">
                    If you have questions about this privacy policy or our data practices, please contact us at:<br>
                    Email: privacy@propertybazzar.com<br>
                    Phone: +91 22 1234 5678<br>
                    Address: 123 Real Estate Plaza, Mumbai, Maharashtra 400001
                </p>

                <div class="bg-gray-50 rounded-lg p-6 mt-8">
                    <p class="text-gray-700 text-sm">
                        By using Property Bazzar, you consent to the collection and use of your information as described in this Privacy Policy.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
