<?php
/**
 * Admin Loan Management Interface
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireAdmin();

$user = getCurrentUser();
$pageTitle = 'Manage Loans - Property Bazzar Admin';

// Get database connection
$conn = getDBConnection();

// Get filter parameters
$statusFilter = getGet('status', 'all');
$loanTypeFilter = getGet('loan_type', 'all');

// Build WHERE clause based on filters
$whereConditions = [];
$params = [];
$types = '';

if ($statusFilter !== 'all') {
    $whereConditions[] = "l.status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

if ($loanTypeFilter !== 'all') {
    $whereConditions[] = "l.loan_type = ?";
    $params[] = $loanTypeFilter;
    $types .= 's';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Fetch all loan applications with user information
$sql = "SELECT l.id, l.user_id, l.loan_type, l.amount, l.form_link, l.status, 
               l.created_at, l.updated_at, u.name as applicant_name, u.email as applicant_email, 
               u.contact as applicant_contact
        FROM loans l
        INNER JOIN users u ON l.user_id = u.id
        {$whereClause}
        ORDER BY 
            CASE l.status 
                WHEN 'pending' THEN 1 
                WHEN 'approved' THEN 2 
                WHEN 'rejected' THEN 3 
            END,
            l.created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$loans = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get statistics
$statsSql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'approved' THEN amount ELSE 0 END) as total_approved_amount
             FROM loans";
$statsResult = $conn->query($statsSql);
$stats = $statsResult->fetch_assoc();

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
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Loan Management</h1>
                <p class="mt-2 text-gray-600">Review and manage loan applications</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Total Applications</p>
                            <p class="text-2xl font-semibold text-gray-900"><?php echo $stats['total']; ?></p>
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
                            <p class="text-2xl font-semibold text-gray-900"><?php echo $stats['pending']; ?></p>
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
                            <p class="text-2xl font-semibold text-gray-900"><?php echo $stats['approved']; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Approved Amount</p>
                            <p class="text-2xl font-semibold text-gray-900"><?php echo formatPrice($stats['total_approved_amount']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select 
                            id="status" 
                            name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="this.form.submit()"
                        >
                            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>

                    <div>
                        <label for="loan_type" class="block text-sm font-medium text-gray-700 mb-2">Loan Type</label>
                        <select 
                            id="loan_type" 
                            name="loan_type" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="this.form.submit()"
                        >
                            <option value="all" <?php echo $loanTypeFilter === 'all' ? 'selected' : ''; ?>>All Types</option>
                            <option value="home" <?php echo $loanTypeFilter === 'home' ? 'selected' : ''; ?>>Home Loan</option>
                            <option value="lap" <?php echo $loanTypeFilter === 'lap' ? 'selected' : ''; ?>>Loan Against Property</option>
                            <option value="other" <?php echo $loanTypeFilter === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <a href="manage_loans.php" class="w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            <?php if (empty($loans)): ?>
                <!-- Empty State -->
                <div class="bg-white shadow rounded-lg p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No loan applications found</h3>
                    <p class="mt-2 text-gray-500">
                        <?php if ($statusFilter !== 'all' || $loanTypeFilter !== 'all'): ?>
                            No loan applications match your current filters. Try adjusting your filters.
                        <?php else: ?>
                            There are no loan applications in the system yet.
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>
                <!-- Loans Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Reference #
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Applicant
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
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900"><?php echo e($loan['applicant_name']); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo e($loan['applicant_email']); ?></div>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                            <button 
                                                onclick="viewLoanDetails(<?php echo htmlspecialchars(json_encode($loan), ENT_QUOTES, 'UTF-8'); ?>)"
                                                class="text-blue-600 hover:text-blue-800 font-medium"
                                            >
                                                View
                                            </button>
                                            <?php if ($loan['status'] === 'pending'): ?>
                                                <button 
                                                    onclick="updateLoanStatus(<?php echo $loan['id']; ?>, 'approved')"
                                                    class="text-green-600 hover:text-green-800 font-medium"
                                                >
                                                    Approve
                                                </button>
                                                <button 
                                                    onclick="updateLoanStatus(<?php echo $loan['id']; ?>, 'rejected')"
                                                    class="text-red-600 hover:text-red-800 font-medium"
                                                >
                                                    Reject
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
        const csrfToken = '<?php echo getCSRFToken(); ?>';
        
        function viewLoanDetails(loan) {
            const modal = document.getElementById('loanModal');
            const content = document.getElementById('loanDetailsContent');
            
            const loanTypeMap = {
                'home': 'Home Loan',
                'lap': 'Loan Against Property',
                'other': 'Other'
            };
            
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
                    <h4 class="font-semibold text-gray-900 mb-3">Applicant Information</h4>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Name:</dt>
                            <dd class="text-sm font-medium text-gray-900">${loan.applicant_name}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Email:</dt>
                            <dd class="text-sm font-medium text-gray-900">${loan.applicant_email}</dd>
                        </div>
                        ${loan.applicant_contact ? `
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Contact:</dt>
                            <dd class="text-sm font-medium text-gray-900">${loan.applicant_contact}</dd>
                        </div>
                        ` : ''}
                    </dl>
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
                <div class="border-t pt-4 flex space-x-4">
                    <button 
                        onclick="updateLoanStatus(${loan.id}, 'approved'); closeLoanModal();"
                        class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                    >
                        Approve Loan
                    </button>
                    <button 
                        onclick="updateLoanStatus(${loan.id}, 'rejected'); closeLoanModal();"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                    >
                        Reject Loan
                    </button>
                </div>
                ` : ''}
            `;
            
            modal.classList.remove('hidden');
        }
        
        function closeLoanModal() {
            document.getElementById('loanModal').classList.add('hidden');
        }
        
        function updateLoanStatus(loanId, status) {
            if (!confirm(`Are you sure you want to ${status} this loan application?`)) {
                return;
            }
            
            const formData = new FormData();
            formData.append('loan_id', loanId);
            formData.append('status', status);
            formData.append('csrf_token', csrfToken);
            
            fetch('../api/update_loan_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
            });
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
