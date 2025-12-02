<?php
/**
 * Revert Expired Rental Properties
 * Updates property status from 'rented' to 'available' after rental period ends
 * This script should be run as a cron job daily
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../includes/functions.php';

// This script can be run via cron or manually by admin
// For security, check if running from CLI or authenticated admin
$isCLI = php_sapi_name() === 'cli';
$isAdmin = isLoggedIn() && hasRole('admin');

if (!$isCLI && !$isAdmin) {
    http_response_code(403);
    die('Unauthorized access');
}

try {
    $conn = getDBConnection();
    
    // Find all completed rental transactions where rental period has ended
    $sql = "SELECT t.id, t.property_id, t.rental_end_date, p.status
            FROM transactions t
            INNER JOIN properties p ON t.property_id = p.id
            WHERE t.status = 'completed'
            AND t.rental_end_date IS NOT NULL
            AND t.rental_end_date < CURDATE()
            AND p.status = 'rented'";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $expiredRentals = [];
    while ($row = $result->fetch_assoc()) {
        $expiredRentals[] = $row;
    }
    $stmt->close();
    
    $revertedCount = 0;
    
    // Update each expired rental property back to available
    foreach ($expiredRentals as $rental) {
        $updateSql = "UPDATE properties 
                      SET status = 'available', updated_at = NOW() 
                      WHERE id = ? AND status = 'rented'";
        
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param('i', $rental['property_id']);
        
        if ($updateStmt->execute() && $updateStmt->affected_rows > 0) {
            $revertedCount++;
            
            // Log the reversion
            logError('Rental', 'Property reverted to available after rental period', [
                'property_id' => $rental['property_id'],
                'transaction_id' => $rental['id'],
                'rental_end_date' => $rental['rental_end_date']
            ]);
        }
        
        $updateStmt->close();
    }
    
    $message = "Processed {$revertedCount} expired rental properties";
    
    if ($isCLI) {
        echo $message . "\n";
    } else {
        jsonResponse(true, $message, [
            'total_expired' => count($expiredRentals),
            'reverted' => $revertedCount
        ]);
    }
    
} catch (Exception $e) {
    logError('Rental', 'Failed to revert expired rentals: ' . $e->getMessage());
    
    if ($isCLI) {
        echo "Error: " . $e->getMessage() . "\n";
        exit(1);
    } else {
        jsonResponse(false, 'Failed to process expired rentals', null, ['error' => $e->getMessage()]);
    }
}

