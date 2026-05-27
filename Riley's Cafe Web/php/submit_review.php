<?php
header('Content-Type: application/json');
require_once 'db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'You must be a registered customer to submit a review.']);
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Get POST data (handle JSON input)
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

$rating = isset($input['rating']) ? (int)$input['rating'] : 0;
$message = isset($input['message']) ? trim($input['message']) : '';

// Validation
if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5.']);
    exit;
}

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Review message cannot be empty.']);
    exit;
}

try {
    // Check if user already submitted a review
    $checkSql = "SELECT review_id FROM business_review WHERE customer_id = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'You have already submitted a review.']);
        exit;
    }
    $stmt->close();

    // Insert new review
    // is_approved defaults to 0 in DB, so we don't need to specify it, but being explicit is good.
    $insertSql = "INSERT INTO business_review (customer_id, rating, message, review_date, is_approved) VALUES (?, ?, ?, NOW(), 0)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("iis", $customer_id, $rating, $message);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Review submitted! It will appear after moderation.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit review.']);
    }
    $stmt->close();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
