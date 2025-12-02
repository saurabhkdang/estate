<?php
/**
 * Valuation Report Upload Interface
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';
require_once __DIR__ . '/../includes/functions.php';

// Require agent role
requireAgent();

$user = getCurrentUser();
$pageTitle = 'Upload Valuation Report - Property Bazzar';

// Get agent's properties
$conn = getDBConnection();
$agentId = $user['user_id'];

$sql = "SELECT id, title, type, location, price 
        FROM properties 
        WHERE owner_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $agentId);
$stmt->execute();
$result = $stmt->get_result();
$properties = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Upload Valuation Report</h1>
                <p class="mt-2 text-gray-600">Upload professional valuation reports for your properties</p>
            </div>

            <!-- Upload Form -->
            <div class="bg-white shadow rounded-lg p-6">
                <form id="valuationForm" enctype="multipart/form-data" class="space-y-6">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                    <!-- Property Selection -->
                    <div>
                        <label for="property_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Select Property <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="property_id" 
                            name="property_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">-- Select a Property --</option>
                            <?php foreach ($properties as $property): ?>
                                <option value="<?php echo e($property['id']); ?>">
                                    <?php echo e($property['title']); ?> - 
                                    <?php echo e(ucfirst($property['type'])); ?> in 
                                    <?php echo e($property['location']); ?> 
                                    (<?php echo formatPrice($property['price']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Select the property for which you want to upload a valuation report</p>
                        <span id="property_id_error" class="text-red-500 text-sm hidden"></span>
                    </div>

                    <!-- File Upload -->
                    <div>
                        <label for="report_file" class="block text-sm font-medium text-gray-700 mb-2">
                            Valuation Report File <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="report_file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload a file</span>
                                        <input 
                                            id="report_file" 
                                            name="report_file" 
                                            type="file" 
                                            class="sr-only" 
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            required
                                        >
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, JPG, PNG up to 10MB</p>
                            </div>
                        </div>
                        <div id="file_preview" class="mt-3 hidden">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <div>
                                        <p id="file_name" class="text-sm font-medium text-gray-900"></p>
                                        <p id="file_size" class="text-xs text-gray-500"></p>
                                    </div>
                                </div>
                                <button type="button" id="remove_file" class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <span id="report_file_error" class="text-red-500 text-sm hidden"></span>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-between pt-4">
                        <a href="my_listings.php" class="text-gray-600 hover:text-gray-800">
                            ← Back to My Listings
                        </a>
                        <button 
                            type="submit" 
                            id="submitBtn"
                            class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Upload Valuation Report
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Important Information</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Accepted file formats: PDF, JPG, PNG</li>
                                <li>Maximum file size: 10MB</li>
                                <li>Only your own properties are available for valuation</li>
                                <li>Valuation reports will be visible to customers viewing the property</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // File upload preview and validation
        const fileInput = document.getElementById('report_file');
        const filePreview = document.getElementById('file_preview');
        const fileName = document.getElementById('file_name');
        const fileSize = document.getElementById('file_size');
        const removeFileBtn = document.getElementById('remove_file');
        const form = document.getElementById('valuationForm');
        const submitBtn = document.getElementById('submitBtn');

        // File size limit (10MB)
        const MAX_FILE_SIZE = 10 * 1024 * 1024;

        // Allowed file types
        const ALLOWED_TYPES = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Validate file type
                if (!ALLOWED_TYPES.includes(file.type)) {
                    showError('report_file_error', 'Invalid file type. Please upload PDF, JPG, or PNG files only.');
                    fileInput.value = '';
                    return;
                }

                // Validate file size
                if (file.size > MAX_FILE_SIZE) {
                    showError('report_file_error', 'File size exceeds 10MB limit. Please choose a smaller file.');
                    fileInput.value = '';
                    return;
                }

                // Show preview
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                filePreview.classList.remove('hidden');
                hideError('report_file_error');
            }
        });

        removeFileBtn.addEventListener('click', function() {
            fileInput.value = '';
            filePreview.classList.add('hidden');
        });

        // Form submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Clear previous errors
            hideError('property_id_error');
            hideError('report_file_error');

            // Validate property selection
            const propertyId = document.getElementById('property_id').value;
            if (!propertyId) {
                showError('property_id_error', 'Please select a property');
                return;
            }

            // Validate file
            if (!fileInput.files[0]) {
                showError('report_file_error', 'Please select a file to upload');
                return;
            }

            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.textContent = 'Uploading...';

            // Create FormData
            const formData = new FormData(form);

            try {
                const response = await fetch('../api/upload_valuation.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Show success message
                    alert(result.message);
                    // Redirect to dashboard or listings
                    window.location.href = 'dashboard.php';
                } else {
                    // Show error message
                    alert(result.message || 'Failed to upload valuation report');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Upload Valuation Report';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while uploading the valuation report');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Upload Valuation Report';
            }
        });

        // Helper functions
        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }

        function hideError(elementId) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = '';
            errorElement.classList.add('hidden');
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    </script>
</body>
</html>
