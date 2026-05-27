<?php
require_once 'db_connect.php';

// Include the HTML header structures for consistent styling
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Link Sent — Riley's Cafe</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/login.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
  <!-- HEADER / NAVIGATION -->
  <header class="header">
    <div class="container header-inner">
      <a href="../index.php" class="logo">
        <img src="../image/logo2.png" alt="Riley's Cafe Logo" width="180" height="60">
      </a>
      <nav class="nav">
        <ul class="nav-list">
          <li><a href="../index.php" class="nav-link">Home</a></li>
          <li><a href="../menu.php" class="nav-link">Menu</a></li>
          <li><a href="../reviews.php" class="nav-link">Reviews</a></li>
          <li><a href="../login.php" class="nav-link active">Login</a></li>
          <li><a href="../order.php" class="nav-link btn-order">Order Now</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="page-header section-padding">
    <div class="container">
      <h1 class="page-title">Check Your Email</h1>
    </div>
  </section>

  <section class="login-section">
    <div class="container">
      <div class="login-box" style="text-align: center;">
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);

    // Check if email exists
    $sql = "SELECT * FROM customer WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Generate Random Password
        // "RileyReset" + 4 random digits + "!"
        $random_digits = rand(1000, 9999);
        $new_password_raw = "RileyReset" . $random_digits . "!";

        // Hash the password securely
        $hashed_password = password_hash($new_password_raw, PASSWORD_DEFAULT);

        // Update database: password and pass_updated_at
        // Using prepared statement for security
        $stmt = $conn->prepare("UPDATE customer SET password = ?, pass_updated_at = NOW() WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            // Password reset successful
            // Output JavaScript to show alert and redirect
            echo "<script>
                alert('Password reset successful!\\n\\nYour new password is: " . $new_password_raw . "\\n\\nTake a screenshot of your new password and use it.\\nYou will be required to change it on your next login.\\n\\nClick OK to continue.');
                window.location.href = '../login.php';
            </script>";
        } else {
            echo "<script>alert('Error updating password. Please try again later.'); window.history.back();</script>";
        }
        $stmt->close();
    } else {
        // Email not found - Generic security message or explicit
        // Using explicit for user testing as requested: "Email not found"
        echo "<script>alert('Email address not found in our records.'); window.history.back();</script>";
    }

    $conn->close();
}
?>
        <div class="register-link">
          <hr>
          <P>Remember your password?</p>
          <p>Back to <a href="../login.php">Login</a></p>
        </div>
      </div>
    </div>
  </section>

    <footer class="footer">
    <div class="container footer-grid">

      <div class="footer-col">
        <h4>Visit Us</h4>
        <p>Purok-5, Parang<br>Jose Panganiban, Camarines Norte</p>
      </div>

      <div class="footer-col">
        <h4>Contact Us</h4>
        <p>0926 029 4642</p>
        <p>rileycafe@gmail.com</p>
      </div>

      <div class="footer-col">
        <h4>Hours</h4>
        <p>Monday – Friday: 7:00 AM – 9:00 PM</p>
        <p>Saturday – Sunday: 8:00 AM – 10:00 PM</p>
      </div>

      <div class="footer-col">
        <h4>Follow Us</h4>
        <div class="social-icons">
          <a href="#" aria-label="Facebook">
            <svg xmlns="https://www.facebook.com/profile.php?id=100089683431533" viewBox="0 0 24 24">
              <path
                d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10.05 10.05 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z" />
            </svg>
          </a>
          <a href="#" aria-label="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 3.6 7.6v8.8C3.6 18.4 5.6 20 7.6 20h8.8a3.6 3.6 0 0 0 4-3.6V7.6C20.4 5.6 18.8 4 16.8 4H7.6m4.4 3.6a4.4 4.4 0 1 1 0 8.8 4.4 4.4 0 0 1 0-8.8m0 1.6a2.8 2.8 0 1 0 0 5.6 2.8 2.8 0 0 0 0-5.6m5.8-5.6a1.4 1.4 0 1 1 0 2.8 1.4 1.4 0 0 1 0-2.8" />
            </svg>
          </a>
          <a href="#" aria-label="TikTok">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© 2026 Riley's Cafe. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>
