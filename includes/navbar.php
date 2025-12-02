<?php
/**
 * Navigation Bar Component
 * Role-based navigation menu
 */

$currentUser = getCurrentUser();
$userRole = $currentUser['role'] ?? 'guest';
?>

<style>
    .property-bazzar-red { background-color: #E31837; }
    .property-bazzar-red-hover:hover { background-color: #C41230; }
    .property-bazzar-text-red { color: #E31837; }
    .property-bazzar-border-red { border-color: #E31837; }
</style>

<nav class="bg-white shadow-md border-b-2 property-bazzar-border-red">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-3">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="../home.php" class="text-2xl font-bold property-bazzar-text-red flex items-center">
                    <svg class="w-8 h-8 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Property Bazzar
                </a>
            </div>
            
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-6">
                <?php if ($userRole === 'admin'): ?>
                    <a href="../admin/dashboard.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                    <a href="../admin/manage_users.php" class="text-gray-700 hover:text-red-600 transition font-medium">Users</a>
                    <a href="../admin/manage_properties.php" class="text-gray-700 hover:text-red-600 transition font-medium">Properties</a>
                    <a href="../admin/manage_loans.php" class="text-gray-700 hover:text-red-600 transition font-medium">Loans</a>
                    <a href="../admin/manage_queries.php" class="text-gray-700 hover:text-red-600 transition font-medium">Queries</a>
                    <a href="../admin/view_deals.php" class="text-gray-700 hover:text-red-600 transition font-medium">Deals</a>
                <?php elseif ($userRole === 'agent'): ?>
                    <a href="../agent/dashboard.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                    <a href="../agent/add_property.php" class="text-gray-700 hover:text-red-600 transition font-medium">Add Property</a>
                    <a href="../agent/my_listings.php" class="text-gray-700 hover:text-red-600 transition font-medium">My Listings</a>
                    <a href="../agent/valuation_report.php" class="text-gray-700 hover:text-red-600 transition font-medium">Valuations</a>
                <?php elseif ($userRole === 'customer'): ?>
                    <a href="../customer/dashboard.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                    <a href="../customer/browse_properties.php" class="text-gray-700 hover:text-red-600 transition font-medium">Browse Properties</a>
                    <a href="../customer/my_transactions.php" class="text-gray-700 hover:text-red-600 transition font-medium">My Transactions</a>
                    <a href="../customer/apply_loan.php" class="text-gray-700 hover:text-red-600 transition font-medium">Apply for Loan</a>
                    <a href="../customer/my_queries.php" class="text-gray-700 hover:text-red-600 transition font-medium">My Queries</a>
                <?php else: ?>
                    <a href="../public/buy.php" class="text-gray-700 hover:text-red-600 transition font-medium">Buy</a>
                    <a href="../public/rent.php" class="text-gray-700 hover:text-red-600 transition font-medium">Rent</a>
                    <a href="../public/sell.php" class="text-gray-700 hover:text-red-600 transition font-medium">Sell</a>
                    <a href="../public/mortgage.php" class="text-gray-700 hover:text-red-600 transition font-medium">Home Loans</a>
                    <a href="../public/find-agents.php" class="text-gray-700 hover:text-red-600 transition font-medium">Find Agents</a>
                <?php endif; ?>
            </div>
            
            <!-- Right Side Menu -->
            <div class="flex items-center space-x-4">
                <?php if (isLoggedIn()): ?>
                    <!-- MB Prime Badge (Optional) -->
                    <div class="hidden lg:block">
                        <span class="px-3 py-1 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white text-xs font-bold rounded">
                            MB Prime
                        </span>
                    </div>
                    
                    <!-- User Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-red-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="font-medium"><?php echo e($currentUser['name']); ?></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 hidden group-hover:block z-50 border border-gray-200">
                            <div class="px-4 py-3 border-b border-gray-200">
                                <p class="text-xs text-gray-500">Signed in as</p>
                                <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($currentUser['email']); ?></p>
                                <p class="text-xs property-bazzar-text-red mt-1 font-medium">Role: <?php echo e(ucfirst($userRole)); ?></p>
                            </div>
                            <a href="../auth/logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition font-medium">
                                <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="../auth/login.php" class="text-gray-700 hover:text-red-600 transition font-medium">Login</a>
                    <a href="../auth/register.php" class="px-5 py-2 property-bazzar-red text-white rounded property-bazzar-red-hover transition font-semibold">
                        Post Property <span class="ml-1 text-xs bg-yellow-400 text-gray-800 px-2 py-0.5 rounded">FREE</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php
// Display flash messages
$flashMessage = getFlashMessage();
if ($flashMessage):
    $bgColor = $flashMessage['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' :
               ($flashMessage['type'] === 'error' ? 'bg-red-100 border-red-400 text-red-700' :
               ($flashMessage['type'] === 'warning' ? 'bg-yellow-100 border-yellow-400 text-yellow-700' :
               'bg-blue-100 border-blue-400 text-blue-700'));
?>
<div class="flash-message <?php echo $bgColor; ?> border px-4 py-3 rounded relative mx-4 mt-4" role="alert">
    <span class="block sm:inline"><?php echo e($flashMessage['message']); ?></span>
    <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
        <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
        </svg>
    </span>
</div>
<?php endif; ?>
