<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Get POST data
$first_name = $_POST['first_name'] ?? '';
$middle_name = $_POST['middle_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$gender = $_POST['gender'] ?? '';
$birthdate = $_POST['birthdate'] ?? '';

if (!$first_name || !$last_name || !$email || !$phone_number) {
    echo json_encode(['success' => false, 'message' => 'Required fields are missing.']);
    exit;
}

try {
    $sql = "UPDATE customer SET 
            first_name = ?, 
            middle_name = ?, 
            last_name = ?, 
            email = ?, 
            phone_number = ?, 
            gender = ?, 
            birthdate = ?, 
            updated_at = NOW() 
            WHERE customer_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $first_name, $middle_name, $last_name, $email, $phone_number, $gender, $birthdate, $customer_id);
    
    if ($stmt->execute()) {
        // Update session data as well
        $_SESSION['first_name'] = $first_name;
        $_SESSION['middle_name'] = $middle_name;
        $_SESSION['last_name'] = $last_name;
        $_SESSION['phone_number'] = $phone_number;
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
    } else {
        throw new Exception("Failed to update profile.");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
