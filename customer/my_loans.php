<?php
/**
 * Customer Loan History
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

$user = getCurrentUser();
$userId = $user['id'];
$pageTitle = 'My Loan Applications - Property Bazzar';

// Get database connection
$conn = getDBConnection();

// Fetch all loan applications for the current user
$sql = "SELECT id, loan_type, amount, form_link, status, created_at, updated_at 
        FROM loans 
        WHERE user_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$loans = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Function to get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800 border-yellow-300';
        case 'approved':
            return 'bg-green-100 text-green-800 border-green-300';
        case 'rejected':
            return 'bg-red-100 text-red-800 border-red-300';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-300';
    }
}

// Function to get loan type display name
function getLoanTypeDisplay($type) {
    switch ($type) {
        case 'home':
            return 'Home Loan';
        case 'lap':
            return 'Loan Against Property';
        case 'other':
            return 'Other';
        default:
            return ucfirst($type);
    }
}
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Loan Applications</h1>
                    <p class="mt-2 text-gray-600">Track the status of your loan applications</p>
                </div>
                <a href="apply_loan.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Apply for New Loan
                </a>
            </div>

            <?php if (empty($loans)): ?>
                <!-- Empty State -->
                <div class="bg-white shadow rounded-lg p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No loan applications yet</h3>
                    <p class="mt-2 text-gray-500">You haven't submitted any loan applications. Apply for a loan to get started.</p>
                    <div class="mt-6">
                        <a href="apply_loan.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Apply for Loan
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Loans List -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Reference #
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Loan Type
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Amount
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Application Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($loans as $loan): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #LAP<?php echo e($loan['id']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo e(getLoanTypeDisplay($loan['loan_type'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                            <?php echo formatPrice($loan['amount']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border <?php echo getStatusBadgeClass($loan['status']); ?>">
                                                <?php echo e(ucfirst($loan['status'])); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo formatDate($loan['created_at'], 'M d, Y'); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <button 
                                                onclick="viewLoanDetails(<?php echo htmlspecialchars(json_encode($loan), ENT_QUOTES, 'UTF-8'); ?>)"
                                                class="text-blue-600 hover:text-blue-800 font-medium"
                                            >
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php
                    $totalLoans = count($loans);
                    $pendingLoans = count(array_filter($loans, fn($l) => $l['status'] === 'pending'));
                    $approvedLoans = count(array_filter($loans, fn($l) => $l['status'] === 'approved'));
                    $rejectedLoans = count(array_filter($loans, fn($l) => $l['status'] === 'rejected'));
                    ?>
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Applications</p>
                                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalLoans; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending Review</p>
                                <p class="text-2xl font-semibold text-gray-900"><?php echo $pendingLoans; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Approved</p>
                                <p class="text-2xl font-semibold text-gray-900"><?php echo $approvedLoans; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Loan Details Modal -->
    <div id="loanModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-900">Loan Application Details</h3>
                <button onclick="closeLoanModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="loanDetailsContent" class="space-y-4">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        function viewLoanDetails(loan) {
            const modal = document.getElementById('loanModal');
            const content = document.getElementById('loanDetailsContent');
            
            // Format loan type
            const loanTypeMap = {
                'home': 'Home Loan',
                'lap': 'Loan Against Property',
                'other': 'Other'
            };
            
            // Format status badge
            const statusColors = {
                'pending': 'bg-yellow-100 text-yellow-800 border-yellow-300',
                'approved': 'bg-green-100 text-green-800 border-green-300',
                'rejected': 'bg-red-100 text-red-800 border-red-300'
            };
            
            content.innerHTML = `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Reference Number</p>
                            <p class="text-lg font-semibold text-gray-900">#LAP${loan.id}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold rounded-full border ${statusColors[loan.status]}">
                                ${loan.status.charAt(0).toUpperCase() + loan.status.slice(1)}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="border-t pt-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Loan Information</h4>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Loan Type:</dt>
                            <dd class="text-sm font-medium text-gray-900">${loanTypeMap[loan.loan_type] || loan.loan_type}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Loan Amount:</dt>
                            <dd class="text-sm font-medium text-gray-900">₹${parseFloat(loan.amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Application Date:</dt>
                            <dd class="text-sm font-medium text-gray-900">${new Date(loan.created_at).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</dd>
                        </div>
                        ${loan.updated_at !== loan.created_at ? `
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Last Updated:</dt>
                            <dd class="text-sm font-medium text-gray-900">${new Date(loan.updated_at).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</dd>
                        </div>
                        ` : ''}
                        ${loan.form_link ? `
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">External Form:</dt>
                            <dd class="text-sm font-medium">
                                <a href="${loan.form_link}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    View Form →
                                </a>
                            </dd>
                        </div>
                        ` : ''}
                    </dl>
                </div>
                
                ${loan.status === 'pending' ? `
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Status:</strong> Your loan application is currently under review. You will be notified once a decision is made.
                    </p>
                </div>
                ` : ''}
                
                ${loan.status === 'approved' ? `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-green-800">
                        <strong>Congratulations!</strong> Your loan application has been approved. Our team will contact you shortly with next steps.
                    </p>
                </div>
                ` : ''}
                
                ${loan.status === 'rejected' ? `
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-sm text-red-800">
                        <strong>Application Rejected:</strong> Unfortunately, your loan application was not approved at this time. You may submit a new application.
                    </p>
                </div>
                ` : ''}
            `;
            
            modal.classList.remove('hidden');
        }
        
        function closeLoanModal() {
            document.getElementById('loanModal').classList.add('hidden');
        }
        
        // Close modal when clicking outside
        document.getElementById('loanModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLoanModal();
            }
        });
    </script>
</body>
</html>
