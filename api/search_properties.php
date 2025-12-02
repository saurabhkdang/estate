<?php
/**
 * Property Search API
 * AJAX endpoint for filtering and searching properties
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../auth/middleware.php';

// Require customer role
requireCustomer();

// Get database connection
$conn = getDBConnection();

// Pagination settings
$itemsPerPage = ITEMS_PER_PAGE;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

// Get filter parameters
$filterType = getGet('type', '');
$filterPurpose = getGet('purpose', '');
$filterLocation = getGet('location', '');
$minPrice = getGet('min_price', '');
$maxPrice = getGet('max_price', '');
$sortBy = getGet('sort', 'newest');

// Build WHERE clause based on filters
$whereConditions = ["status = 'available'", "verification_status = 'approved'"];
$params = [];
$types = '';

if (!empty($filterType)) {
    $whereConditions[] = "type = ?";
    $params[] = $filterType;
    $types .= 's';
}

if (!empty($filterPurpose)) {
    $whereConditions[] = "purpose = ?";
    $params[] = $filterPurpose;
    $types .= 's';
}

if (!empty($filterLocation)) {
    $whereConditions[] = "location LIKE ?";
    $params[] = "%{$filterLocation}%";
    $types .= 's';
}

if (!empty($minPrice) && is_numeric($minPrice)) {
    $whereConditions[] = "price >= ?";
    $params[] = floatval($minPrice);
    $types .= 'd';
}

if (!empty($maxPrice) && is_numeric($maxPrice)) {
    $whereConditions[] = "price <= ?";
    $params[] = floatval($maxPrice);
    $types .= 'd';
}

$whereClause = implode(' AND ', $whereConditions);

// Determine ORDER BY clause
$orderBy = "created_at DESC"; // Default: newest first
switch ($sortBy) {
    case 'price_low':
        $orderBy = "price ASC";
        break;
    case 'price_high':
        $orderBy = "price DESC";
        break;
    case 'newest':
    default:
        $orderBy = "created_at DESC";
        break;
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM properties WHERE {$whereClause}";
$countStmt = $conn->prepare($countSql);
if (!empty($types)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalProperties = $countResult->fetch_assoc()['total'];
$countStmt->close();

$totalPages = ceil($totalProperties / $itemsPerPage);

// Get properties with pagination
$sql = "SELECT p.*, u.name as owner_name, u.contact as owner_contact 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        WHERE {$whereClause} 
        ORDER BY {$orderBy} 
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$params[] = $itemsPerPage;
$params[] = $offset;
$types .= 'ii';
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$properties = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Return JSON response
jsonResponse(true, 'Properties retrieved successfully', [
    'properties' => $properties,
    'pagination' => [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_properties' => $totalProperties,
        'items_per_page' => $itemsPerPage,
        'showing' => count($properties)
    ]
]);
