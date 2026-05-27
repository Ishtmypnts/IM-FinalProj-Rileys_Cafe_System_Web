<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Collect and sanitize input
        $first_name = $conn->real_escape_string($_POST['firstname']);
        $middle_name = $conn->real_escape_string($_POST['middlename']);
        $last_name = $conn->real_escape_string($_POST['lastname']);
        $gender = $conn->real_escape_string($_POST['gender']);
        
        // Construct Birthdate
        $birth_year = $_POST['birth_year'];
        $birth_month = $_POST['birth_month'];
        $birth_day = $_POST['birth_day'];
        $birthdate = "$birth_year-$birth_month-$birth_day"; // Format: YYYY-MM-DD
        
        $phone_number = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm-password'];

        // Basic Validation
        if ($password !== $confirm_password) {
            throw new Exception("Passwords do not match!");
        }

        // Check if email already exists
        $checkEmail = "SELECT * FROM customer WHERE email = '$email'";
        $result = $conn->query($checkEmail);

        if ($result->num_rows > 0) {
            throw new Exception("Email already registered!");
        }

        // Generate Customer No (CUST-001, CUST-002, etc.)
        // Using MAX(customer_id) assuming it is an auto-increment integer
        $idQuery = "SELECT MAX(customer_id) as max_id FROM customer";
        $idResult = $conn->query($idQuery);
        $row = $idResult->fetch_assoc();
        $nextId = ($row['max_id']) ? $row['max_id'] + 1 : 1;
        $customer_no = "CUST-" . str_pad($nextId, 3, "0", STR_PAD_LEFT);

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Default values
        $status = 'REGISTERED';
        $lifetime_spent = 0.00;
        $loyalty_points = 0;
        $blacklist_status = 'FALSE'; 

        // Insert into 'customer' table
        $sql = "INSERT INTO customer (
            customer_no, 
            first_name, 
            middle_name, 
            last_name, 
            gender, 
            birthdate, 
            phone_number, 
            email, 
            status, 
            lifetime_spent, 
            password, 
            pass_updated_at,
            loyalty_points, 
            blacklist_status, 
            created_at, 
            updated_at
        ) VALUES (
            '$customer_no', 
            '$first_name', 
            '$middle_name', 
            '$last_name', 
            '$gender', 
            '$birthdate', 
            '$phone_number', 
            '$email', 
            '$status', 
            '$lifetime_spent', 
            '$hashed_password', 
            NOW(), 
            '$loyalty_points', 
            '$blacklist_status', 
            NOW(), 
            NOW()
        )";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration successful! Your Customer No is $customer_no. Please login.'); window.location.href = '../login.php';</script>";
        } else {
            throw new Exception("Database Error: " . $conn->error);
        }

    } catch (Exception $e) {
        // Log error for debugging (optional but recommended)
        error_log($e->getMessage());
        
        // Show error to user
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    } finally {
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>
