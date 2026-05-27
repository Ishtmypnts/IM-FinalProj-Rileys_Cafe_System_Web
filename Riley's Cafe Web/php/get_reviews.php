<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Pagination Parameters
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

try {
    // 1. Get Stats (Average Rating & Total Approved Reviews)
    $statsSql = "SELECT COUNT(*) as total, AVG(rating) as average FROM business_review WHERE is_approved = 1";
    $statsResult = $conn->query($statsSql);
    $stats = $statsResult->fetch_assoc();
    
    // Round average to 1 decimal place
    $average = $stats['average'] ? round($stats['average'], 1) : 0;
    $total = $stats['total'];
    $totalPages = ceil($total / $limit);

    // 2. Get Reviews for current page
    // LEFT JOIN with customer table to support Guests
    $sql = "SELECT r.review_id, r.rating, r.message, r.review_date, c.first_name, c.last_name 
            FROM business_review r 
            LEFT JOIN customer c ON r.customer_id = c.customer_id 
            WHERE r.is_approved = 1 
            ORDER BY r.review_date DESC 
            LIMIT ? OFFSET ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $name = ($row['first_name']) ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) : 'Guest';
        $reviews[] = [
            'name' => $name,
            'rating' => (int)$row['rating'],
            'message' => htmlspecialchars($row['message']), // Escape XSS
            'date' => date("M j, Y", strtotime($row['review_date'])), // e.g. Feb 17, 2026
            'review_date_raw' => $row['review_date'] // For relative time calc if needed in JS
        ];
    }

    echo json_encode([
        'success' => true,
        'stats' => [
            'total' => $total,
            'average' => $average
        ],
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'limit' => $limit
        ],
        'reviews' => $reviews
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
