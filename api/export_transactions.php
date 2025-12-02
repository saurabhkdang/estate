<?php
/**
 * Export Transactions to CSV
 * Property Bazzar Platform
 */

require_once __DIR__ . '/../auth/middleware.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin role
requireAdmin();

// Get database connection
$conn = getDBConnection();

// Filter parameters (same as view_deals.php)
$statusFilter = isset($_GET['status']) && !empty($_GET['status']) ? $_GET['status'] : '';
$dateFrom = isset($_GET['date_from']) && !empty($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) && !empty($_GET['date_to']) ? $_GET['date_to'] : '';
$searchQuery = isset($_GET['search']) && !empty($_GET['search']) ? trim($_GET['search']) : '';

// Build WHERE clause
$whereConditions = [];
$params = [];
$types = '';

if (!empty($statusFilter)) {
    $whereConditions[] = "t.status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

if (!empty($dateFrom)) {
    $whereConditions[] = "DATE(t.created_at) >= ?";
    $params[] = $dateFrom;
    $types .= 's';
}

if (!empty($dateTo)) {
    $whereConditions[] = "DATE(t.created_at) <= ?";
    $params[] = $dateTo;
    $types .= 's';
}

if (!empty($searchQuery)) {
    $whereConditions[] = "(buyer.name LIKE ? OR p.title LIKE ?)";
    $searchParam = "%{$searchQuery}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= 'ss';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get all transactions matching filters (no pagination for export)
$sql = "SELECT t.id, t.price, t.status, t.created_at, t.completed_at,
               t.rental_start_date, t.rental_end_date,
               buyer.name as buyer_name, buyer.email as buyer_email, buyer.contact as buyer_contact,
               p.title as property_title, p.type as property_type, p.purpose as property_purpose,
               p.location as property_location, p.area as property_area,
               agent.name as agent_name, agent.email as agent_email, agent.contact as agent_contact
        FROM transactions t
        INNER JOIN users buyer ON t.buyer_id = buyer.id
        INNER JOIN properties p ON t.property_id = p.id
        INNER JOIN users agent ON t.agent_id = agent.id
        {$whereClause}
        ORDER BY t.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$transactions = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Set headers for CSV download
$filename = 'transactions_export_' . date('Y-m-d_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8 Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Write CSV header
$headers = [
    'Transaction ID',
    'Buyer Name',
    'Buyer Email',
    'Buyer Contact',
    'Property Title',
    'Property Type',
    'Property Purpose',
    'Property Location',
    'Property Area',
    'Agent Name',
    'Agent Email',
    'Agent Contact',
    'Price',
    'Status',
    'Created Date',
    'Completed Date',
    'Rental Start Date',
    'Rental End Date'
];
fputcsv($output, $headers);

// Write transaction data
foreach ($transactions as $transaction) {
    $row = [
        $transaction['id'],
        $transaction['buyer_name'],
        $transaction['buyer_email'],
        $transaction['buyer_contact'] ?? '',
        $transaction['property_title'],
        ucfirst($transaction['property_type']),
        ucfirst($transaction['property_purpose']),
        $transaction['property_location'],
        $transaction['property_area'] ?? '',
        $transaction['agent_name'],
        $transaction['agent_email'],
        $transaction['agent_contact'] ?? '',
        $transaction['price'],
        ucfirst($transaction['status']),
        $transaction['created_at'],
        $transaction['completed_at'] ?? '',
        $transaction['rental_start_date'] ?? '',
        $transaction['rental_end_date'] ?? ''
    ];
    fputcsv($output, $row);
}

// Close output stream
fclose($output);

// Log export action
logError('Export', 'Transactions exported by admin', [
    'user_id' => $_SESSION['user_id'],
    'filters' => $_GET,
    'count' => count($transactions)
]);

exit();

