<?php
session_start();
include 'php/db_connect.php';
require_once 'php/business_config.php';

// Prepare customer data if logged in
$customerId = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : null;
$customerFirstName = $_SESSION['first_name'] ?? '';
$customerMiddleName = $_SESSION['middle_name'] ?? '';
$customerLastName = $_SESSION['last_name'] ?? '';
$customerPhone = $_SESSION['phone_number'] ?? '';

// Format: Last Name, First Name Middle Name
$customerFullName = "";
if ($customerLastName && $customerFirstName) {
    $customerFullName = $customerLastName . ", " . $customerFirstName;
    if ($customerMiddleName) {
        $customerFullName .= " " . $customerMiddleName;
    }
} elseif ($customerFirstName) {
    // Fallback if somehow last name is missing
    $customerFullName = $customerFirstName;
}

// Fetch Categories for Sidebar
$cat_query = "SELECT DISTINCT sub_category FROM menu_product WHERE is_featured = 1 ORDER BY sub_category ASC";
$cat_result = $conn->query($cat_query);
$categories = [];
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row['sub_category'];
    }
}

// Fetch all Available Products and their sizes for JS injection
$prod_query = "SELECT mp.*, ps.price, ps.size, ps.size_id as actual_size_id 
               FROM menu_product mp 
               LEFT JOIN product_size ps ON mp.product_id = ps.product_id 
               WHERE mp.is_featured = 1 
               ORDER BY mp.category ASC, mp.product_name ASC, ps.price ASC";
$prod_result = $conn->query($prod_query);
$dbProducts = [];
if ($prod_result) {
    while ($row = $prod_result->fetch_assoc()) {
        $pid = (int)$row['product_id'];
        if (!isset($dbProducts[$pid])) {
            $imageUrl = $row['image_url'];
            if (!empty($imageUrl) && strpos($imageUrl, 'http') !== 0 && strpos($imageUrl, '/') !== 0) {
                $imageUrl = '/' . $imageUrl;
            }
            $dbProducts[$pid] = [
                'id' => $pid,
                'name' => $row['product_name'],
                'category' => $row['sub_category'],
                'description' => $row['description'],
                'image' => $imageUrl,
                'status' => $row['status'],
                'sizes' => []
            ];
        }
        if ($row['actual_size_id']) {
            $dbProducts[$pid]['sizes'][] = [
                'size_id' => (int)$row['actual_size_id'],
                'size' => $row['size'],
                'price' => (float)$row['price']
            ];
        }
    }
}
// Convert to indexed array for JS (originally it was an array of objects)
$dbProducts = array_values($dbProducts);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Now — <?php echo get_business('business_name'); ?></title>
  <meta name="description" content="Order your favorites from <?php echo get_business('business_name'); ?> online." />
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>" />
  <link rel="stylesheet" href="css/menu.css?v=<?php echo filemtime('css/menu.css'); ?>" />
  <link rel="stylesheet" href="css/order.css?v=<?php echo filemtime('css/order.css'); ?>" />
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
          <li><a href="reviews.php" class="nav-link">Reviews</a></li>
          <li><a href="login.php" class="nav-link">Login</a></li>
          <li><a href="order.php" class="nav-link btn-order">Order Now</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- PAGE HERO -->
  <section class="page-header section-padding">
    <div class="container">
      <h1 class="page-title">Order Now</h1>
      <p class="section-subtitle">Select your favorites and we'll have them ready for you</p>
    </div>
  </section>

  <!-- ORDER SECTION -->
  <section class="order-section">
    <!-- Layout Wrapper -->
    <div class="container order-layout">
      <!-- SIDEBAR -->
      <aside class="order-sidebar">
        <h3>Categories</h3>
        <ul class="category-list">
          <?php 
          $firstCategory = '';
          if (!empty($categories)): 
            foreach ($categories as $index => $cat): 
              if ($index === 0) $firstCategory = $cat;
          ?>
            <li>
                <button class="category-btn <?php echo ($index === 0) ? 'active' : ''; ?>" 
                        data-category="<?php echo htmlspecialchars($cat); ?>">
                    <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $cat))); ?>
                </button>
            </li>
          <?php 
            endforeach; 
          else:
          ?>
            <li>No categories available.</li>
          <?php endif; ?>
        </ul>
      </aside>

      <!-- CONTENT -->
      <div class="order-content">
        <h2 id="category-title"><?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $firstCategory))); ?></h2>
        <div class="menu-grid" id="order-grid">
          <!-- Products injected by JS -->
        </div>
      </div>
    </div>

    <!-- Order Summary / Cart (Separate Container) -->
    <div class="container">
      <div class="order-summary" id="order-summary">
        <h2>Your Order</h2>
        <div class="cart-items-container">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="cart-items">
              <!-- Cart items injected here -->
              <tr>
                <td colspan="5" style="text-align:center; padding: 20px; color: #777;">Your cart is empty.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="cart-footer">
          <div class="cart-total">
            <span>Total Amount:</span>
            <span class="total-price" id="cart-total-price">₱ 0.00</span>
          </div>
          <button class="btn btn-primary" id="checkout-btn">Proceed to Checkout</button>
        </div>
      </div>

    </div>
  </section>

  <!-- ORDER CONFIRMATION MODAL -->
  <div class="modal-overlay" id="confirmation-modal">
    <div class="modal-container">
      <div class="modal-header">
        <h2>Confirm Your Order</h2>
        <button class="close-modal" id="close-modal-x">&times;</button>
      </div>
      <div class="modal-body">
        <div class="modal-section">
          <h3>Order Summary</h3>
          <div class="modal-order-list" id="modal-order-list"></div>
          <div class="cost-breakdown">
            <div class="cost-row"><span>Subtotal</span><span id="modal-subtotal">₱ 0.00</span></div>
            <div class="cost-row"><span>VAT (12%)</span><span id="modal-tax">₱ 0.00</span></div>
            <div class="cost-row total"><span>Total</span><span id="modal-total">₱ 0.00</span></div>
          </div>
        </div>

        <div class="modal-section">
          <h3>Customer Details</h3>
          <div class="form-group">
            <label for="customer-name">Full Name</label>
            <input type="text" id="customer-name" placeholder="Last Name, First Name Middle Name" value="<?php echo htmlspecialchars($customerFullName); ?>" required>
          </div>
          <div class="form-row">
            <div class="form-group half">
              <label for="customer-phone">Phone Number</label>
              <input type="tel" id="customer-phone" placeholder="e.g.0912 345 6789" value="<?php echo htmlspecialchars($customerPhone); ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label for="customer-address">Delivery Address</label>
            <textarea id="customer-address" rows="2" placeholder="Purok, Barangay, Municipality, Province"
              required></textarea>
          </div>

          <div class="form-group">
            <label for="payment-method">Payment Method</label>
            <select id="payment-method">
              <option value="Cash on Delivery">Cash on Delivery</option>
              <option value="GCash">GCash</option>
            </select>
          </div>

          <div class="form-group">
            <label for="order-notes">Special Requests / Notes</label>
            <textarea id="order-notes" rows="2" placeholder="e.g. Less ice, extra sugar..."></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-danger" id="cancel-order-btn">Cancel</button>
        <button class="btn btn-outline-dark" id="edit-order-btn">Back to Menu</button>
        <button class="btn btn-primary" id="confirm-order-btn">Confirm Order</button>
      </div>
    </div>
  </div>

  <!-- GCASH PAYMENT MODAL -->
  <div class="modal-overlay" id="gcash-modal">
    <div class="modal-container">
      <div class="modal-header">
        <h2>GCash Payment Proof</h2>
        <button class="close-modal" id="close-gcash-modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="modal-section" style="text-align: center;">
          <p style="margin-bottom: 20px; font-weight: 500; color: #333;">
            Please send your payment to:<br>
            <span style="font-size: 1.4rem; color: #007bff; letter-spacing: 1px;"><?php echo get_business('contact_number'); ?></span><br>
            <small style="color: #777;">(<?php echo get_business('business_name'); ?> GCash Account)</small>
          </p>

          <div id="drop-zone" class="upload-window">
            <input type="file" id="proof-input" accept="image/*" hidden>
            <div class="upload-content">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #aaa; margin-bottom: 12px;">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <p>Drag & drop your screenshot here or <span>browse</span></p>
            </div>
            <img id="proof-preview" src="" alt="Proof Preview" style="display: none; max-width: 100%; max-height: 300px; border-radius: 8px;">
          </div>
          
          <div id="upload-status" class="status-label" style="margin-top: 15px; font-size: 0.9rem; font-weight: 500;">
            No image selected.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-dark" id="gcash-cancel-btn">Cancel</button>
        <button class="btn btn-primary" id="gcash-confirm-btn">Confirm Payment Proof</button>
      </div>
    </div>
  </div>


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

  <!-- TOAST NOTIFICATION -->
  <div id="toast-container" class="toast-container">Order has been added to cart</div>

  <script>
    // Inject database products into JS
    const dbProducts = <?php echo json_encode($dbProducts); ?>;
  </script>
  <script src="js/order.js?v=<?php echo filemtime('js/order.js'); ?>"></script>
  <script src="js/auth.js?v=<?php echo filemtime('js/auth.js'); ?>"></script>
</body>

</html>
