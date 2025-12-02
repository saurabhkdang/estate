<?php
/**
 * Transaction Confirmation Page
 * Display transaction details for review before completion
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Require customer or admin role
requireRole(['customer', 'admin']);

$currentUser = getCurrentUser();
$transactionId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($transactionId <= 0) {
    setFlashMessage('error', 'Invalid transaction ID');
    redirect('../customer/my_transactions.php');
}

try {
    $conn = getDBConnection();
    
    // Get transaction details with property and agent information
    $sql = "SELECT t.id, t.buyer_id, t.property_id, t.agent_id, t.price, t.status, 
                   t.rental_start_date, t.rental_end_date,
                   t.created_at, t.completed_at,
                   p.title as property_title, p.type as property_type, 
                   p.purpose as property_purpose, p.location as property_location,
                   p.area as property_area, p.description as property_description,
                   p.images as property_images,
                   u_buyer.name as buyer_name, u_buyer.email as buyer_email,
                   u_buyer.contact as buyer_contact,
                   u_agent.name as agent_name, u_agent.email as agent_email,
                   u_agent.contact as agent_contact
            FROM transactions t
            INNER JOIN properties p ON t.property_id = p.id
            INNER JOIN users u_buyer ON t.buyer_id = u_buyer.id
            INNER JOIN users u_agent ON t.agent_id = u_agent.id
            WHERE t.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $transactionId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        setFlashMessage('error', 'Transaction not found');
        redirect('../customer/my_transactions.php');
    }
    
    $transaction = $result->fetch_assoc();
    $stmt->close();
    
    // Check if current user is the buyer (or admin)
    if ($transaction['buyer_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
        setFlashMessage('error', 'Unauthorized access');
        redirect('../customer/my_transactions.php');
    }
    
    // Get first property image
    $images = !empty($transaction['property_images']) ? explode(',', $transaction['property_images']) : [];
    $firstImage = !empty($images) ? $images[0] : 'placeholder.jpg';
    
} catch (Exception $e) {
    logError('Transaction', 'Failed to load transaction: ' . $e->getMessage());
    setFlashMessage('error', 'Failed to load transaction details');
    redirect('../customer/my_transactions.php');
}

$pageTitle = 'Confirm Transaction';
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
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Transaction Confirmation</h1>
            
            <?php
            $flashMessage = getFlashMessage();
            if ($flashMessage):
            ?>
            <div class="mb-4 p-4 rounded <?php echo $flashMessage['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo e($flashMessage['message']); ?>
            </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">Transaction Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600 mb-2"><strong>Transaction ID:</strong> #<?php echo e($transaction['id']); ?></p>
                        <p class="text-gray-600 mb-2"><strong>Status:</strong> 
                            <span class="px-2 py-1 rounded text-sm <?php 
                                echo $transaction['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                     ($transaction['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                            ?>">
                                <?php echo ucfirst(e($transaction['status'])); ?>
                            </span>
                        </p>
                        <p class="text-gray-600 mb-2"><strong>Date:</strong> <?php echo formatDate($transaction['created_at'], 'M d, Y H:i'); ?></p>
                        <?php if ($transaction['completed_at']): ?>
                        <p class="text-gray-600 mb-2"><strong>Completed:</strong> <?php echo formatDate($transaction['completed_at'], 'M d, Y H:i'); ?></p>
                        <?php endif; ?>
                        <?php if ($transaction['rental_start_date'] && $transaction['rental_end_date']): ?>
                        <p class="text-gray-600 mb-2"><strong>Rental Period:</strong> 
                            <?php echo formatDate($transaction['rental_start_date'], 'M d, Y'); ?> to 
                            <?php echo formatDate($transaction['rental_end_date'], 'M d, Y'); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <p class="text-gray-600 mb-2"><strong>Transaction Amount:</strong></p>
                        <p class="text-3xl font-bold text-green-600"><?php echo formatPrice($transaction['price']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">Property Information</h2>
                
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3">
                        <img src="../assets/images/uploads/<?php echo e($firstImage); ?>" 
                             alt="<?php echo e($transaction['property_title']); ?>"
                             class="w-full h-48 object-cover rounded-lg">
                    </div>
                    
                    <div class="md:w-2/3">
                        <h3 class="text-xl font-semibold mb-2"><?php echo e($transaction['property_title']); ?></h3>
                        <p class="text-gray-600 mb-2"><strong>Type:</strong> <?php echo ucfirst(e($transaction['property_type'])); ?></p>
                        <p class="text-gray-600 mb-2"><strong>Purpose:</strong> <?php echo ucfirst(e($transaction['property_purpose'])); ?></p>
                        <p class="text-gray-600 mb-2"><strong>Location:</strong> <?php echo e($transaction['property_location']); ?></p>
                        <p class="text-gray-600 mb-2"><strong>Area:</strong> <?php echo e($transaction['property_area']); ?></p>
                        <p class="text-gray-600 mt-4"><?php echo e(truncateText($transaction['property_description'], 200)); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Buyer Information</h2>
                    <p class="text-gray-600 mb-2"><strong>Name:</strong> <?php echo e($transaction['buyer_name']); ?></p>
                    <p class="text-gray-600 mb-2"><strong>Email:</strong> <?php echo e($transaction['buyer_email']); ?></p>
                    <p class="text-gray-600 mb-2"><strong>Contact:</strong> <?php echo e($transaction['buyer_contact']); ?></p>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Agent Information</h2>
                    <p class="text-gray-600 mb-2"><strong>Name:</strong> <?php echo e($transaction['agent_name']); ?></p>
                    <p class="text-gray-600 mb-2"><strong>Email:</strong> <?php echo e($transaction['agent_email']); ?></p>
                    <p class="text-gray-600 mb-2"><strong>Contact:</strong> <?php echo e($transaction['agent_contact']); ?></p>
                </div>
            </div>
            
            <?php if ($transaction['status'] === 'pending'): ?>
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Ready to complete this transaction?</h3>
                        <p class="text-gray-600">Click the button below to confirm and complete your purchase.</p>
                    </div>
                    <button onclick="completeTransaction(<?php echo $transaction['id']; ?>)" 
                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg">
                        Confirm Purchase
                    </button>
                </div>
            </div>
            <?php elseif ($transaction['status'] === 'completed'): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <p class="font-semibold">This transaction has been completed successfully!</p>
            </div>
            <?php endif; ?>
            
            <div class="mt-6">
                <a href="my_transactions.php" class="text-blue-600 hover:text-blue-800">
                    ← Back to My Transactions
                </a>
            </div>
        </div>
    </div>
    
    <script>
        function completeTransaction(transactionId) {
            if (!confirm('Are you sure you want to complete this transaction? This action cannot be undone.')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('transaction_id', transactionId);
            formData.append('csrf_token', '<?php echo getCSRFToken(); ?>');
            
            fetch('../api/complete_transaction.php', {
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
