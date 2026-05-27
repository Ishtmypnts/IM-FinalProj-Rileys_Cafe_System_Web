<?php
session_start();
require_once 'php/db_connect.php';
require_once 'php/business_config.php';

$is_logged_in = isset($_SESSION['customer_id']);
$user_name = '';

if ($is_logged_in) {
    // Fetch user's name for the modal
    $customer_id = $_SESSION['customer_id'];
    $stmt = $conn->prepare("SELECT first_name, last_name FROM customer WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $user_name = $row['first_name'] . ' ' . $row['last_name'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reviews — <?php echo get_business('business_name'); ?></title>
  <meta name="description" content="See what our customers are saying about <?php echo get_business('business_name'); ?>." />
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>" />
  <link rel="stylesheet" href="css/reviews.css?v=<?php echo filemtime('css/reviews.css'); ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">
</head>

<body>

  <!-- HEADER / NAVIGATION -->
  <header class="header">
    <div class="container header-inner">
      <a href="index.php" class="logo">
        <img src="<?php echo get_business('business_logo'); ?>" alt="<?php echo get_business('business_name'); ?> Logo" width="180" height="60">
      </a>

      <nav class="nav">
        <ul class="nav-list">
          <li><a href="index.php" class="nav-link">Home</a></li>
          <li><a href="menu.php" class="nav-link">Menu</a></li>
          <li><a href="reviews.php" class="nav-link active">Reviews</a></li>
          <li><a href="login.php" class="nav-link">Login</a></li>
          <li>
            <a href="order.php" class="nav-link btn-order">Order Now</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- PAGE HERO -->
  <section class="page-header section-padding">
    <div class="container">
      <h1 class="page-title">Reviews</h1>
      <p class="section-subtitle">What our community says about us</p>
    </div>
  </section>

  <!-- STATS SECTION -->
  <section class="reviews-stats-section">
    <div class="container">
      <div class="stats-container">
        <div class="stat-item">
          <span class="stat-number" id="total-reviews">0</span>
          <span class="stat-label">Total Reviews</span>
        </div>
        <div class="stat-item">
          <span class="stat-number" id="average-rating">0.0</span>
          <span class="stat-label">Average Rating</span>
          <div class="stars" id="average-stars">★★★★★</div>
        </div>
        <div class="stat-action">
          <button class="btn btn-primary" id="writeReviewBtn">Write a Review</button>
        </div>
      </div>
    </div>
  </section>

  <!-- REVIEWS GRID -->
  <section class="reviews-grid-section section-padding">
    <div class="container">
      <div class="reviews-grid" id="reviews-container">
        <!-- Reviews will be loaded here dynamically via JS -->
      </div>
      
      <!-- Pagination Controls -->
      <div id="pagination-container" class="pagination-container" style="display: flex; justify-content: center; gap: 10px; margin-top: 40px;">
          <!-- Buttons injected by JS -->
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-grid">

      <div class="footer-col">
        <h4>Visit Us</h4>
        <p><?php echo get_business_nl('business_address'); ?></p>
      </div>

      <div class="footer-col">
        <h4>Contact Us</h4>
        <p><?php echo get_business('contact_number'); ?></p>
        <p><?php echo get_business('email'); ?></p>
      </div>

      <div class="footer-col">
        <h4>Hours</h4>
        <p><?php echo get_business_nl('business_hours'); ?></p>
      </div>

      <div class="footer-col">
        <h4>Follow Us</h4>
        <div class="social-icons">
          <a href="<?php echo get_business('facebook_link'); ?>" aria-label="Facebook" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10.05 10.05 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z" />
            </svg>
          </a>
          <a href="<?php echo get_business('instagram_link'); ?>" aria-label="Instagram" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 3.6 7.6v8.8C3.6 18.4 5.6 20 7.6 20h8.8a3.6 3.6 0 0 0 4-3.6V7.6C20.4 5.6 18.8 4 16.8 4H7.6m4.4 3.6a4.4 4.4 0 1 1 0 8.8 4.4 4.4 0 0 1 0-8.8m0 1.6a2.8 2.8 0 1 0 0 5.6 2.8 2.8 0 0 0 0-5.6m5.8-5.6a1.4 1.4 0 1 1 0 2.8 1.4 1.4 0 0 1 0-2.8" />
            </svg>
          </a>
          <a href="<?php echo get_business('tiktok_link'); ?>" aria-label="TikTok" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© <?php echo date("Y"); ?> <?php echo get_business('business_name'); ?>. All rights reserved.</p>
    </div>
  </footer>

  <!-- REVIEW MODAL -->
  <div class="modal-overlay" id="review-modal">
    <div class="modal-container review-modal-container">
      <div class="modal-header">
        <h2>What can you say about us?</h2>
        <button class="close-modal" id="close-review-modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="review-form">
          <div class="form-group">
            <label for="review-name">Name</label>
            <input type="text" id="review-name" value="<?php echo htmlspecialchars($user_name); ?>" readonly>
          </div>

          <div class="form-group">
            <label for="review-date">Date & Time</label>
            <input type="text" id="review-date" readonly>
          </div>

          <div class="form-group">
            <label>Rating</label>
            <div class="star-rating" id="star-rating">
              <span data-value="1">★</span>
              <span data-value="2">★</span>
              <span data-value="3">★</span>
              <span data-value="4">★</span>
              <span data-value="5">★</span>
            </div>
            <input type="hidden" id="rating-value" value="5">
          </div>

          <div class="form-group">
            <label for="review-message">Message</label>
            <textarea id="review-message" rows="4" placeholder="Share your experience..." required></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-danger" id="cancel-review-btn">Cancel</button>
        <button class="btn btn-primary" id="upload-review-btn">Upload</button>
      </div>
    </div>
  </div>

  <!-- Pass PHP variables to JS -->
  <script>
    const EXPECT_LOGIN = <?php echo $is_logged_in ? 'true' : 'false'; ?>;
    const USER_FULLNAME = "<?php echo htmlspecialchars($user_name); ?>";
  </script>

  <script src="js/reviews.js?v=<?php echo filemtime('js/reviews.js'); ?>"></script>
  <script src="js/auth.js?v=<?php echo filemtime('js/auth.js'); ?>"></script>
</body>

</html>
