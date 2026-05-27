<?php
include 'php/db_connect.php';
require_once 'php/business_config.php';

// Fetch Featured Products (Best Sellers)
try {
    $query = "SELECT mp.*, ps.price, ps.size 
              FROM menu_product mp 
              LEFT JOIN product_size ps ON mp.product_id = ps.product_id 
              WHERE mp.best_product = 1 AND mp.is_featured = 1 AND ps.size = 'Medium'
              GROUP BY mp.product_id
              ORDER BY mp.date_added DESC
              LIMIT 3";
    $result = $conn->query($query);
    $featuredProducts = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $featuredProducts[] = $row;
        }
    }
} catch (Exception $e) {
    error_log("Error fetching featured products: " . $e->getMessage());
    $featuredProducts = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo get_business('business_name'); ?> — <?php echo get_business('business_tagline'); ?></title>
  <meta name="description"
    content="<?php echo get_business('business_name'); ?> – <?php echo get_business('business_tagline'); ?>" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>" />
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
          <li><a href="index.php" class="nav-link active">Home</a></li>
          <li><a href="menu.php" class="nav-link">Menu</a></li>
          <li><a href="reviews.php" class="nav-link">Reviews</a></li>
          <li><a href="login.php" class="nav-link">Login</a></li>
          <li>
            <a href="order.php" class="nav-link btn-order">Order Now</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="container hero-content">
      <h1><?php echo get_business('business_name'); ?></h1>
      <p class="hero-subtitle"><?php echo get_business('business_tagline'); ?></p>

      <div class="hero-cta">
        <a href="menu.php" class="btn btn-primary">View Menu</a>
        <a href="order.php" class="btn btn-outline">Order Now</a>
      </div>
    </div>
  </section>

  <!-- FEATURED ITEMS -->
   <!-- Update this part in the Super Admin's Config Page -->
  <section class="featured section-padding">
    <div class="container">
      <h2 class="section-title">Our Best Sellers</h2>
      <p class="section-subtitle">Loved by our community, every single day</p>

      <div class="featured-grid">
        <?php if (!empty($featuredProducts)): ?>
          <?php foreach ($featuredProducts as $product): ?>
            <a href="order.php?id=<?php echo $product['product_id']; ?>" class="featured-card" style="text-decoration: none; color: inherit;">
              <?php 
                $img = htmlspecialchars($product['image_url']);
                // If it doesn't start with http or /, and doesn't contain 'images/', it might be a relative path that needs fixing
                if (!empty($img) && strpos($img, 'http') !== 0 && strpos($img, '/') !== 0) {
                    $img = '/' . $img;
                }
              ?>
              <div class="featured-img" style="background-image: url('<?php echo $img; ?>');">
              </div>
              <div class="featured-info">
                <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                <p class="price">₱ <?php echo number_format($product['price'], 2); ?></p>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
              </div>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="grid-column: 1/-1; text-align: center; color: #777;">Stay tuned for our best sellers!</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- QUICK INFO / MOOD SECTION -->
  <section class="mood-section section-padding">
    <div class="container">
      <div class="mood-grid">
        <div class="mood-text">
          <h2>A place that feels like home</h2>
          <p>Whether you're here for your morning flat white, a quiet place to work, or an afternoon catch-up with
            friends — Riley's is always ready to welcome you.</p>
          <a href="menu.php" class="btn btn-outline">Our Story →</a>
        </div>
        <div class="mood-image" style="background-image: url(image/quicksec.jpg);"></div>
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

  <script src="js/auth.js?v=<?php echo filemtime('js/auth.js'); ?>"></script>
</body>

</html>
