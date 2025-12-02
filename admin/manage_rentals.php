<?php
/**
 * Admin Rental Management Page
 * Manage rental properties and revert expired rentals
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Require admin role
requireRole(['admin']);

try {
    $conn = getDBConnection();
    
    // Get all active rental transactions
    $sql = "SELECT t.id, t.buyer_id, t.property_id, t.agent_id, t.price,
                   t.status, t.rental_start_date, t.rental_end_date,
                   t.created_at, t.completed_at,
                   p.title as property_title, p.status as property_status,
                   p.location as property_location,
                   u_buyer.name as buyer_name, u_buyer.contact as buyer_contact,
                   u_agent.name as agent_name,
                   DATEDIFF(t.rental_end_date, CURDATE()) as days_remaining
            FROM transactions t
            INNER JOIN properties p ON t.property_id = p.id
            INNER JOIN users u_buyer ON t.buyer_id = u_buyer.id
            INNER JOIN users u_agent ON t.agent_id = u_agent.id
            WHERE t.rental_end_date IS NOT NULL
            ORDER BY t.rental_end_date ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $rentals = [];
    while ($row = $result->fetch_assoc()) {
        $rentals[] = $row;
    }
    $stmt->close();
    
    // Separate active and expired rentals
    $activeRentals = array_filter($rentals, fn($r) => $r['days_remaining'] >= 0 && $r['property_status'] === 'rented');
    $expiredRentals = array_filter($rentals, fn($r) => $r['days_remaining'] < 0 && $r['property_status'] === 'rented');
    
} catch (Exception $e) {
    logError('Rental', 'Failed to load rentals: ' . $e->getMessage());
    $activeRentals = [];
    $expiredRentals = [];
}

$pageTitle = 'Manage Rentals';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Property Bazzar</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Manage Rentals</h1>
            <div class="space-x-2">
                <button onclick="revertExpiredRentals()" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">
                    Revert Expired Rentals
                </button>
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block">
                    Back to Dashboard
                </a>
            </div>
        </div>
        
        <?php
        $flashMessage = getFlashMessage();
        if ($flashMessage):
        ?>
        <div class="mb-4 p-4 rounded <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo e($flashMessage['message']); ?>
        </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Total Rentals</p>
                <p class="text-2xl font-bold"><?php echo count($rentals); ?></p>
            </div>
            <div class="bg-green-50 rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Active Rentals</p>
                <p class="text-2xl font-bold text-green-600"><?php echo count($activeRentals); ?></p>
            </div>
            <div class="bg-red-50 rounded-lg shadow-md p-4">
                <p class="text-gray-600 text-sm">Expired Rentals</p>
                <p class="text-2xl font-bold text-red-600"><?php echo count($expiredRentals); ?></p>
            </div>
        </div>
        
        <!-- Expired Rentals -->
        <?php if (!empty($expiredRentals)): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4 text-red-800">Expired Rentals (Needs Action)</h2>
            <div class="space-y-4">
                <?php foreach ($expiredRentals as $rental): ?>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold mb-2"><?php echo e($rental['property_title']); ?></h3>
                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                                <div>
                                    <p><strong>Tenant:</strong> <?php echo e($rental['buyer_name']); ?></p>
                                    <p><strong>Contact:</strong> <?php echo e($rental['buyer_contact']); ?></p>
                                    <p><strong>Location:</strong> <?php echo e($rental['property_location']); ?></p>
                                </div>
                                <div>
                                    <p><strong>Start Date:</strong> <?php echo formatDate($rental['rental_start_date'], 'M d, Y'); ?></p>
                                    <p><strong>End Date:</strong> <?php echo formatDate($rental['rental_end_date'], 'M d, Y'); ?></p>
                                    <p class="text-red-600"><strong>Expired:</strong> <?php echo abs($rental['days_remaining']); ?> days ago</p>
                                </div>
                            </div>
                        </div>
                        <button onclick="revertSingleProperty(<?php echo $rental['property_id']; ?>)" 
                                class="ml-4 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Revert to Available
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Active Rentals -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4">Active Rentals</h2>
            
            <?php if (empty($activeRentals)): ?>
            <p class="text-gray-600 text-center py-8">No active rentals found.</p>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Property</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tenant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Left</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($activeRentals as $rental): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900"><?php echo e($rental['property_title']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($rental['property_location']); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900"><?php echo e($rental['buyer_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($rental['buyer_contact']); ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <?php echo formatDate($rental['rental_start_date'], 'M d, Y'); ?><br>
                                to <?php echo formatDate($rental['rental_end_date'], 'M d, Y'); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm <?php echo $rental['days_remaining'] <= 7 ? 'text-orange-600 font-semibold' : 'text-gray-900'; ?>">
                                    <?php echo $rental['days_remaining']; ?> days
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <?php echo formatPrice($rental['price']); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    <?php echo ucfirst(e($rental['status'])); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function revertExpiredRentals() {
            if (!confirm('This will revert all expired rental properties to available status. Continue?')) {
                return;
            }
            
            fetch('../api/revert_expired_rentals.php', {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        function revertSingleProperty(propertyId) {
            if (!confirm('Revert this property to available status?')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('property_id', propertyId);
            formData.append('csrf_token', '<?php echo getCSRFToken(); ?>');
            
            fetch('../api/revert_rental_property.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    </script>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
