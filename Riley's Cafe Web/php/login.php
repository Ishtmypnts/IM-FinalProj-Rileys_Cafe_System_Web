<?php
require_once 'db_connect.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Check if email exists using prepared statement
        $stmt = $conn->prepare("SELECT * FROM customer WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Password is correct, start session
                $_SESSION['customer_id'] = $row['customer_id'];
                $_SESSION['customer_no'] = $row['customer_no'];
                $_SESSION['first_name'] = $row['first_name'];
                $_SESSION['middle_name'] = $row['middle_name'];
                $_SESSION['last_name'] = $row['last_name'];
                $_SESSION['phone_number'] = $row['phone_number'];
                $_SESSION['logged_in'] = true; // Set a logged_in flag
                
                // Redirect to menu page
                echo "<script>alert('Login successful! Welcome " . $row['first_name'] . ".'); window.location.href = '../menu.php';</script>";
                exit;
            } else {
                throw new Exception("Invalid password.");
            }
        } else {
            throw new Exception("No account found with that email.");
        }
        
    } catch (Exception $e) {
        // Log error and show alert
        error_log($e->getMessage());
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    } finally {
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>
