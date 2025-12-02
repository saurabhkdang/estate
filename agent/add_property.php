<?php
/**
 * Add Property Page - Agent
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require agent role
requireAgent();

$pageTitle = 'Add Property';
$currentPage = 'add_property';

// Get flash message if any
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .image-preview {
            display: inline-block;
            position: relative;
            margin: 10px;
        }
        .image-preview img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
        }
        .image-preview .remove-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Property Bazzar</h1>
            <div class="flex items-center space-x-4">
                <span>Welcome, <?php echo e($_SESSION['name']); ?></span>
                <a href="dashboard.php" class="hover:underline">Dashboard</a>
                <a href="my_listings.php" class="hover:underline">My Listings</a>
                <a href="../auth/logout.php" class="hover:underline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Flash Message -->
        <?php if ($flashMessage): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo e($flashMessage['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Add New Property</h2>
            <p class="text-gray-600 mt-2">Fill in the details to list a new property</p>
        </div>

        <!-- Add Property Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <form id="addPropertyForm" method="POST" action="../api/create_property.php" enctype="multipart/form-data">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Property Title -->
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Property Title <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            required
                            maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., Spacious 3BHK Apartment in Downtown"
                        >
                        <span class="text-red-500 text-sm error-message" id="title-error"></span>
                    </div>

                    <!-- Property Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Property Type <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="type" 
                            name="type" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Select Type</option>
                            <option value="land">Land</option>
                            <option value="flat">Flat</option>
                            <option value="villa">Villa</option>
                            <option value="commercial">Commercial</option>
                            <option value="pg">PG</option>
                            <option value="plot">Plot</option>
                        </select>
                        <span class="text-red-500 text-sm error-message" id="type-error"></span>
                    </div>

                    <!-- Property Purpose -->
                    <div>
                        <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">
                            Purpose <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="purpose" 
                            name="purpose" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Select Purpose</option>
                            <option value="buy">Buy</option>
                            <option value="sell">Sell</option>
                            <option value="rent">Rent</option>
                        </select>
                        <span class="text-red-500 text-sm error-message" id="purpose-error"></span>
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                            Location <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            required
                            maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., Downtown, City Center"
                        >
                        <span class="text-red-500 text-sm error-message" id="location-error"></span>
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Price (₹) <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="price" 
                            name="price" 
                            required
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., 5000000"
                        >
                        <span class="text-red-500 text-sm error-message" id="price-error"></span>
                    </div>

                    <!-- Area -->
                    <div class="md:col-span-2">
                        <label for="area" class="block text-sm font-medium text-gray-700 mb-2">
                            Area <span class="text-gray-500">(optional)</span>
                        </label>
                        <input 
                            type="text" 
                            id="area" 
                            name="area" 
                            maxlength="50"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., 1500 sq ft, 2 acres"
                        >
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            required
                            rows="5"
                            maxlength="2000"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Describe the property features, amenities, and other details..."
                        ></textarea>
                        <span class="text-red-500 text-sm error-message" id="description-error"></span>
                    </div>

                    <!-- Property Images -->
                    <div class="md:col-span-2">
                        <label for="images" class="block text-sm font-medium text-gray-700 mb-2">
                            Property Images <span class="text-gray-500">(Max 5 images, JPG/PNG only)</span>
                        </label>
                        <input 
                            type="file" 
                            id="images" 
                            name="images[]" 
                            multiple
                            accept="image/jpeg,image/jpg,image/png"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <span class="text-red-500 text-sm error-message" id="images-error"></span>
                        
                        <!-- Image Preview Container -->
                        <div id="imagePreviewContainer" class="mt-4"></div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a 
                        href="my_listings.php" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>
                    <button 
                        type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                    >
                        Add Property
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Image preview functionality
        const imageInput = document.getElementById('images');
        const previewContainer = document.getElementById('imagePreviewContainer');
        let selectedFiles = [];

        imageInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            
            // Limit to 5 images
            if (files.length > 5) {
                alert('You can only upload a maximum of 5 images');
                imageInput.value = '';
                return;
            }

            // Clear previous previews
            previewContainer.innerHTML = '';
            selectedFiles = files;

            // Generate previews
            files.forEach((file, index) => {
                // Validate file type
                if (!file.type.match('image/(jpeg|jpg|png)')) {
                    alert('Only JPG and PNG images are allowed');
                    imageInput.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Each image must be less than 5MB');
                    imageInput.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'image-preview';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${index + 1}">
                        <div class="remove-btn" onclick="removeImage(${index})">×</div>
                    `;
                    previewContainer.appendChild(previewDiv);
                };
                reader.readAsDataURL(file);
            });
        });

        function removeImage(index) {
            selectedFiles.splice(index, 1);
            
            // Update file input
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            imageInput.files = dt.files;
            
            // Trigger change event to update preview
            imageInput.dispatchEvent(new Event('change'));
        }

        // Form validation
        document.getElementById('addPropertyForm').addEventListener('submit', function(e) {
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

            let isValid = true;

            // Validate title
            const title = document.getElementById('title').value.trim();
            if (title === '') {
                document.getElementById('title-error').textContent = 'Title is required';
                isValid = false;
            }

            // Validate type
            const type = document.getElementById('type').value;
            if (type === '') {
                document.getElementById('type-error').textContent = 'Property type is required';
                isValid = false;
            }

            // Validate purpose
            const purpose = document.getElementById('purpose').value;
            if (purpose === '') {
                document.getElementById('purpose-error').textContent = 'Purpose is required';
                isValid = false;
            }

            // Validate location
            const location = document.getElementById('location').value.trim();
            if (location === '') {
                document.getElementById('location-error').textContent = 'Location is required';
                isValid = false;
            }

            // Validate price
            const price = document.getElementById('price').value;
            if (price === '' || parseFloat(price) <= 0) {
                document.getElementById('price-error').textContent = 'Valid price is required';
                isValid = false;
            }

            // Validate description
            const description = document.getElementById('description').value.trim();
            if (description === '') {
                document.getElementById('description-error').textContent = 'Description is required';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
