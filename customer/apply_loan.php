<?php
/**
 * Loan Application Form
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

$user = getCurrentUser();
$pageTitle = 'Apply for Loan - Property Bazzar';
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
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Apply for Loan</h1>
                <p class="mt-2 text-gray-600">Submit your loan application for home loans or loans against property</p>
            </div>

            <!-- Loan Application Form -->
            <div class="bg-white shadow rounded-lg p-6">
                <form id="loanForm" method="POST" class="space-y-6">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo e(getCSRFToken()); ?>">

                    <!-- Loan Type -->
                    <div>
                        <label for="loan_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Loan Type <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="loan_type" 
                            name="loan_type" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Select Loan Type</option>
                            <option value="home">Home Loan</option>
                            <option value="lap">Loan Against Property (LAP)</option>
                            <option value="other">Other</option>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Choose the type of loan you want to apply for</p>
                    </div>

                    <!-- Loan Amount -->
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Loan Amount (₹) <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="amount" 
                            name="amount" 
                            required
                            min="1"
                            step="0.01"
                            placeholder="Enter loan amount"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <p class="mt-1 text-sm text-gray-500">Enter the amount you wish to borrow</p>
                    </div>

                    <!-- Form Link (Optional) -->
                    <div>
                        <label for="form_link" class="block text-sm font-medium text-gray-700 mb-2">
                            External Form Link (Optional)
                        </label>
                        <input 
                            type="url" 
                            id="form_link" 
                            name="form_link" 
                            placeholder="https://example.com/loan-form"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <p class="mt-1 text-sm text-gray-500">If you have an external loan application form, provide the link here</p>
                    </div>

                    <!-- Error Display -->
                    <div id="errorDisplay" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <span id="errorMessage"></span>
                    </div>

                    <!-- Success Display -->
                    <div id="successDisplay" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        <span id="successMessage"></span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4">
                        <a href="dashboard.php" class="text-gray-600 hover:text-gray-800">
                            ← Back to Dashboard
                        </a>
                        <button 
                            type="submit" 
                            id="submitBtn"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
                        >
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>

            <!-- Loan Information -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">Loan Information</h3>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span><strong>Home Loan:</strong> For purchasing residential properties</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span><strong>Loan Against Property:</strong> Secured loan using your property as collateral</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Your application will be reviewed by our admin team</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>You can track your application status in your loan history</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Client-side form validation
        document.getElementById('loanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous messages
            document.getElementById('errorDisplay').classList.add('hidden');
            document.getElementById('successDisplay').classList.add('hidden');
            
            // Get form values
            const loanType = document.getElementById('loan_type').value.trim();
            const amount = document.getElementById('amount').value.trim();
            const formLink = document.getElementById('form_link').value.trim();
            
            // Validation
            const errors = [];
            
            if (!loanType) {
                errors.push('Please select a loan type');
            }
            
            if (!amount) {
                errors.push('Please enter loan amount');
            } else if (parseFloat(amount) <= 0) {
                errors.push('Loan amount must be greater than 0');
            }
            
            if (formLink && !isValidURL(formLink)) {
                errors.push('Please enter a valid URL for the form link');
            }
            
            // Display errors if any
            if (errors.length > 0) {
                document.getElementById('errorMessage').innerHTML = errors.join('<br>');
                document.getElementById('errorDisplay').classList.remove('hidden');
                return;
            }
            
            // Submit form via AJAX
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            
            const formData = new FormData(this);
            
            fetch('../api/submit_loan.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('successMessage').textContent = data.message;
                    document.getElementById('successDisplay').classList.remove('hidden');
                    
                    // Reset form
                    document.getElementById('loanForm').reset();
                    
                    // Redirect to loan history after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'my_loans.php';
                    }, 2000);
                } else {
                    document.getElementById('errorMessage').textContent = data.message;
                    document.getElementById('errorDisplay').classList.remove('hidden');
                }
            })
            .catch(error => {
                document.getElementById('errorMessage').textContent = 'An error occurred. Please try again.';
                document.getElementById('errorDisplay').classList.remove('hidden');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Application';
            });
        });
        
        // URL validation helper
        function isValidURL(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
        
        // Amount input validation - only positive numbers
        document.getElementById('amount').addEventListener('input', function(e) {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    </script>
</body>
</html>
