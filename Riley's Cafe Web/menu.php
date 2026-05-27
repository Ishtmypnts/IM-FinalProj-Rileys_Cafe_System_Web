<?php
include 'php/db_connect.php';
require_once 'php/business_config.php';

// Get category from URL, default to empty (Featured)
$category = isset($_GET['category']) ? $_GET['category'] : '';
$categoryTitle = 'Featured Menu';

if ($category) {
    // Filter by sub_category
    try {
        $stmt = $conn->prepare("SELECT mp.*, ps.price, ps.size, ps.calories, ps.size_id as actual_size_id 
                                FROM menu_product mp 
                                LEFT JOIN product_size ps ON mp.product_id = ps.product_id 
                                WHERE mp.sub_category = ? AND mp.is_featured = 1 
                                ORDER BY mp.date_added DESC, ps.price ASC");
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
    } catch (Exception $e) {
        error_log("Error fetching category menu: " . $e->getMessage());
        $result = false;
    }

    // Set display title
    switch (strtolower($category)) {
        case 'hot-drinks': $categoryTitle = 'Hot Drinks'; break;
        case 'affogato': $categoryTitle = 'Affogato Series'; break;
        case 'iced-coffee': $categoryTitle = 'Iced Coffee'; break;
        case 'milky-series': $categoryTitle = 'Milky Series'; break;
        case 'frappe': $categoryTitle = 'Frappe'; break;
        default: $categoryTitle = ucfirst($category); break;
    }
} else {
    // Default: Show Featured items
    try {
        $sql = "SELECT mp.*, ps.price, ps.size, ps.calories, ps.size_id as actual_size_id 
                FROM menu_product mp 
                LEFT JOIN product_size ps ON mp.product_id = ps.product_id 
                WHERE mp.is_featured = 1 
                ORDER BY mp.date_added DESC, ps.price ASC";
        $result = $conn->query($sql);
    } catch (Exception $e) {
        error_log("Error fetching featured menu: " . $e->getMessage());
        $result = false;
    }
}

// Group products by ID to handle multiple sizes
$groupedProducts = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pid = $row['product_id'];
        if (!isset($groupedProducts[$pid])) {
            $groupedProducts[$pid] = [
                'details' => $row,
                'sizes' => []
            ];
        }
        if ($row['actual_size_id']) {
            $groupedProducts[$pid]['sizes'][] = [
                'size' => $row['size'],
                'price' => $row['price']
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Menu — <?php echo get_business('business_name'); ?></title>
  <meta name="description"
    content="Explore our extensive menu at <?php echo get_business('business_name'); ?> including hot drinks, affogatos, iced coffee, milky series, and frappes." />
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>" />
  <link rel="stylesheet" href="css/menu.css?v=<?php echo filemtime('css/menu.css'); ?>" />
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
          <li><a href="menu.php" class="nav-link active">Menu</a></li>
          <li><a href="reviews.php" class="nav-link">Reviews</a></li>
          <li><a href="login.php" class="nav-link">Login</a></li>
          <li>
            <a href="order.php" class="nav-link btn-order">Order Now</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- PAGE HEADER -->
  <section class="page-header section-padding">
    <div class="container">
      <h1 class="page-title">Our Menu</h1>
      <p class="section-subtitle">Crafted with love, served with joy</p>
    </div>
  </section>

  <!-- MENU LAYOUT -->
  <section class="menu-section">
    <div class="container menu-layout">
      <!-- SIDEBAR -->
      <aside class="menu-sidebar">
        <h3>Categories</h3>
        <ul class="category-list">
          <!-- Dynamically active class based on PHP variable $category -->
          <li>
            <a href="menu.php" class="category-btn <?php echo ($category === '') ? 'active' : ''; ?>">
              All Products
            </a>
          </li>
          <li>
            <a href="menu.php?category=affogato" class="category-btn <?php echo ($category === 'affogato') ? 'active' : ''; ?>">
              Affogato Series
            </a>
          </li>
          <li>
            <a href="menu.php?category=frappe" class="category-btn <?php echo ($category === 'frappe') ? 'active' : ''; ?>">
              Frappe
            </a>
          </li>
          <li>
            <a href="menu.php?category=hot-drinks" class="category-btn <?php echo ($category === 'hot-drinks') ? 'active' : ''; ?>">
              Hot Drinks
            </a>
          </li>
          <li>
            <a href="menu.php?category=iced-coffee" class="category-btn <?php echo ($category === 'iced-coffee') ? 'active' : ''; ?>">
              Iced Coffee
            </a>
          </li>
          <li>
            <a href="menu.php?category=milky-series" class="category-btn <?php echo ($category === 'milky-series') ? 'active' : ''; ?>">
              Milky Series
            </a>
          </li>
        </ul>
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #eee;">
          <a href="order.php" class="sidebar-order-btn">Proceed to Order →</a>
        </div>
      </aside>

      <!-- PRODUCT GRID -->
      <div class="menu-content">
        <h2 id="category-title"><?php echo htmlspecialchars($categoryTitle); ?></h2>
        <div class="menu-grid" id="menu-grid">
          <?php
          if (!empty($groupedProducts)) {
            foreach ($groupedProducts as $pid => $data) {
              $row = $data['details'];
              $productName = htmlspecialchars($row['product_name']);
              $subCategory = htmlspecialchars($row['sub_category']);
              $status = $row['status'];
              $description = htmlspecialchars($row['description'] ?? 'No description');
              if (strlen($description) > 100) {
                  $description = substr($description, 0, 100) . '...';
              }
              $imageUrl = '/' . htmlspecialchars($row['image_url']);
              $statusClass = ($status === 'AVAILABLE') ? 'available' : 'out-of-stock';
              $displayStatus = ($status === 'AVAILABLE') ? 'Available' : 'Out of Stock';
              
              echo '
              <div class="menu-card">
                <div class="menu-img" style="background-image: url(\'' . $imageUrl . '\');">
                  <span class="status-badge ' . $statusClass . '">' . $displayStatus . '</span>
                </div>
                <div class="menu-info">
                  <h4>' . $productName . '</h4>
                  <span class="sub-category" style="font-size: 0.85rem; color: #777; display: block; margin-bottom: 8px;">' . ucfirst($subCategory) . '</span>
                  
                  <div class="price-list" style="margin-bottom: 12px; display: flex; flex-direction: column; gap: 4px;">';
                  
                  if (!empty($data['sizes'])) {
                      foreach ($data['sizes'] as $s) {
                          echo '<div style="display: flex; justify-content: space-between; align-items: center;">
                                  <span style="font-size: 0.9rem; color: #555;">' . htmlspecialchars($s['size']) . '</span>
                                  <span style="font-weight: 600; color: #333;">₱ ' . number_format($s['price'], 2) . '</span>
                                </div>';
                      }
                  } else {
                      echo '<p class="menu-price">₱ 0.00</p>';
                  }
                  
              echo '
                  </div>
                  <p class="menu-desc">' . $description . '</p>
                </div>
              </div>';
            }
          } else {
            echo '<p style="grid-column: 1/-1; text-align: center; font-size: 1.2rem; color: #666;">No products found in this category.</p>';
          }
          ?>
        </div>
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

  <!-- Only auth.js is kept. script.js is removed to prevent overwriting the grid. -->
  <script src="js/auth.js?v=<?php echo filemtime('js/auth.js'); ?>"></script>
</body>

</html>
