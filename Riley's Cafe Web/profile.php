<?php
session_start();
require_once 'php/db_connect.php';
require_once 'php/business_config.php';

// Authentication Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch detailed customer info
$stmt = $conn->prepare("SELECT * FROM customer WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

if (!$customer) {
    // Should not happen if session is valid, but good to handle
    session_destroy();
    header("Location: login.php");
    exit;
}

// Fetch delivery addresses
$addr_stmt = $conn->prepare("SELECT * FROM delivery_address WHERE customer_id = ? ORDER BY is_default DESC, created_at DESC");
$addr_stmt->bind_param("i", $customer_id);
$addr_stmt->execute();
$addresses = $addr_stmt->get_result();

// Fetch order history
$order_stmt = $conn->prepare("SELECT * FROM `order` WHERE customer_id = ? ORDER BY created_at DESC");
$order_stmt->bind_param("i", $customer_id);
$order_stmt->execute();
$orders = $order_stmt->get_result();

$full_name = $customer['first_name'] . ' ' . $customer['last_name'];
$initials = substr($customer['first_name'], 0, 1) . substr($customer['last_name'], 0, 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — <?php echo get_business('business_name'); ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>">
    <link rel="stylesheet" href="css/profile.css?v=<?php echo filemtime('css/profile.css'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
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
                    <li><a href="login.php" class="nav-link active">Profile</a></li>
                    <li><a href="order.php" class="nav-link btn-order">Order Now</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="page-header section-padding" style="background-image: url('image/register.jpg');">
        <div class="container">
            <h1 class="page-title">My Profile</h1>
            <p class="section-subtitle">Manage your account settings and delivery information</p>
        </div>
    </section>

    <section class="profile-section">
        <div class="container">
            <div class="profile-container">
                <!-- Sidebar -->
                <aside class="profile-sidebar">
                    <div class="user-card">
                        <div class="user-avatar"><?php echo $initials; ?></div>
                        <h2><?php echo htmlspecialchars($full_name); ?></h2>
                        <p>Customer since <?php echo date('M Y', strtotime($customer['created_at'])); ?></p>
                        <p style="margin-top: 5px; font-weight: 600; color: #1f2526;"><?php echo htmlspecialchars($customer['customer_no']); ?></p>
                    </div>

                    <nav class="profile-nav">
                        <a href="#personal" class="profile-nav-item active">Personal Info</a>
                        <a href="#addresses" class="profile-nav-item">Delivery Addresses</a>
                        <a href="#order-history" class="profile-nav-item">Order History</a>
                        <a href="#" id="profile-logout-btn" class="profile-nav-item logout-item">Logout</a>
                    </nav>
                </aside>

                <!-- Content Area -->
                <main class="profile-content">
                    <!-- Personal Info -->
                    <div id="personal" class="profile-card">
                        <div class="card-header">
                            <h3>Personal Information</h3>
                            <button class="edit-btn" id="open-edit-modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                Edit Profile
                            </button>
                        </div>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>First Name</label>
                                <span><?php echo htmlspecialchars($customer['first_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Middle Name</label>
                                <span><?php echo htmlspecialchars($customer['middle_name'] ?? 'N/A'); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Last Name</label>
                                <span><?php echo htmlspecialchars($customer['last_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Email Address</label>
                                <span><?php echo htmlspecialchars($customer['email']); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Phone Number</label>
                                <span><?php echo htmlspecialchars($customer['phone_number']); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Gender</label>
                                <span><?php echo htmlspecialchars($customer['gender'] ?? 'Not specified'); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Birthdate</label>
                                <span><?php echo $customer['birthdate'] ? date('M j, Y', strtotime($customer['birthdate'])) : 'Not specified'; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Addresses -->
                    <div id="addresses" class="profile-card">
                        <h3>Saved Addresses</h3>
                        <div class="address-grid">
                            <?php if ($addresses->num_rows > 0): ?>
                                <?php while($addr = $addresses->fetch_assoc()): ?>
                                    <div class="address-card">
                                        <span class="label <?php echo $addr['is_default'] ? 'badge-default' : ''; ?>">
                                            <?php echo htmlspecialchars($addr['address_label']); ?>
                                            <?php echo $addr['is_default'] ? ' (Default)' : ''; ?>
                                        </span>
                                        <p><?php echo nl2br(htmlspecialchars($addr['full_address'])); ?></p>
                                        <p style="margin-top: 10px; font-size: 0.85rem; color: #888;">
                                            Contact: <?php echo htmlspecialchars($addr['contact_phone']); ?>
                                        </p>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p style="color: #777; grid-column: 1/-1; text-align: center; padding: 20px;">No saved addresses yet. They will appear here after your first order!</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Order History -->
                    <div id="order-history" class="profile-card">
                        <h3>Order History</h3>
                        <div class="history-scroll-container">
                            <?php if ($orders->num_rows > 0): ?>
                                <?php while($order = $orders->fetch_assoc()): ?>
                                    <div class="history-item">
                                        <div class="order-info-meta">
                                            <span class="order-no"><?php echo htmlspecialchars($order['order_no']); ?></span>
                                            <span class="order-date"><?php echo date('M j, Y — g:i A', strtotime($order['created_at'])); ?></span>
                                        </div>
                                        <div style="font-weight: 600; color: #333;">
                                            ₱ <?php echo number_format($order['total_amount'], 2); ?>
                                        </div>
                                        <div>
                                            <?php 
                                                $status = str_replace(' ', '', strtolower($order['order_status']));
                                                echo "<span class='status-tag status-$status'>" . htmlspecialchars($order['order_status']) . "</span>";
                                            ?>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p style="color: #777; text-align: center; padding: 40px;">You haven't placed any orders yet. <a href="order.php" style="color: #1f2526; font-weight: 600;">Order now!</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </section>

    <div class="modal-overlay" id="edit-profile-modal">
        <div class="modal-container" style="max-width: 650px;">
            <div class="modal-header">
                <h2>Edit Personal Information</h2>
                <button class="close-modal" id="close-edit-modal">&times;</button>
            </div>
            <form id="edit-profile-form">
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="edit-first-name">First Name</label>
                            <input type="text" id="edit-first-name" name="first_name" value="<?php echo htmlspecialchars($customer['first_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-middle-name">Middle Name</label>
                            <input type="text" id="edit-middle-name" name="middle_name" value="<?php echo htmlspecialchars($customer['middle_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="edit-last-name">Last Name</label>
                            <input type="text" id="edit-last-name" name="last_name" value="<?php echo htmlspecialchars($customer['last_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-email">Email Address</label>
                            <input type="email" id="edit-email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-phone">Phone Number</label>
                            <input type="tel" id="edit-phone" name="phone_number" value="<?php echo htmlspecialchars($customer['phone_number']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-gender">Gender</label>
                            <select id="edit-gender" name="gender">
                                <option value="MALE" <?php echo $customer['gender'] === 'MALE' ? 'selected' : ''; ?>>MALE</option>
                                <option value="FEMALE" <?php echo $customer['gender'] === 'FEMALE' ? 'selected' : ''; ?>>FEMALE</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit-birthdate">Birthdate</label>
                            <input type="date" id="edit-birthdate" name="birthdate" value="<?php echo $customer['birthdate']; ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark" id="cancel-edit">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="save-profile-btn">Save Changes</button>
                </div>
            </form>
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
        </div>
        <div class="footer-bottom">
            <p>© <?php echo date("Y"); ?> <?php echo get_business('business_name'); ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/auth.js?v=<?php echo filemtime('js/auth.js'); ?>"></script>
    <script>
        // Modal Selectors
        const editModal = document.getElementById('edit-profile-modal');
        const openEditBtn = document.getElementById('open-edit-modal');
        const closeEditBtn = document.getElementById('close-edit-modal');
        const cancelEditBtn = document.getElementById('cancel-edit');
        const editForm = document.getElementById('edit-profile-form');

        // Toggle Modal
        openEditBtn.addEventListener('click', () => editModal.classList.add('active'));
        [closeEditBtn, cancelEditBtn].forEach(btn => {
            btn.addEventListener('click', () => editModal.classList.remove('active'));
        });

        // Handle Form Submission
        editForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(editForm);
            const saveBtn = document.getElementById('save-profile-btn');
            
            saveBtn.disabled = true;
            saveBtn.innerText = "Saving...";

            fetch('php/update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("An error occurred while updating your profile.");
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtn.innerText = "Save Changes";
            });
        });

        // Navigation & Smooth Scroll
        const navItems = document.querySelectorAll('.profile-nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href.startsWith('#')) {
                    e.preventDefault();
                    
                    // Update Active State
                    navItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    // Scroll to Section
                    const target = document.querySelector(href);
                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 120,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        document.getElementById('profile-logout-btn').addEventListener('click', (e) => {
            e.preventDefault();
            if (typeof showLogoutModal === 'function') {
                showLogoutModal('<?php echo addslashes($customer['first_name']); ?>');
            } else {
                window.location.href = 'php/logout.php';
            }
        });
    </script>
</body>
</html>
