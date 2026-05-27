<?php
session_start();
header('Content-Type: application/json');

// Use database configuration from central file
require_once 'db_connect.php';

// Use PDO for transactions and security
$host = $servername;
$db   = $dbname;
$user = $username;
$pass = $password;
// $port is already defined in db_connect.php
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}


// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Empty cart or invalid input.']);
    exit;
}

$customer_name = $input['customer_name'] ?? '';
$phone_number = $input['phone_number'] ?? '';
$delivery_address = $input['delivery_address'] ?? '';
$order_notes = $input['order_notes'] ?? '';
$payment_method = $input['payment_method'] ?? 'Cash on Delivery';
$payment_proof_raw = $input['payment_proof'] ?? null;
$cart = $input['cart'];

if (!$customer_name || !$phone_number || !$delivery_address) {
    echo json_encode(['success' => false, 'message' => 'Required customer details are missing.']);
    exit;
}

// Transaction start
$pdo->beginTransaction();

try {
    // 0. Handle Payment Proof Image if provided
    $payment_proof_path = null;
    if ($payment_proof_raw && strpos($payment_proof_raw, 'data:image') === 0) {
        $img_data = explode(',', $payment_proof_raw);
        if (count($img_data) > 1) {
            $decoded_image = base64_decode($img_data[1]);
            
            // Generate unique filename
            $extension = 'jpg'; // Default
            if (strpos($img_data[0], 'png') !== false) $extension = 'png';
            elseif (strpos($img_data[0], 'jpeg') !== false) $extension = 'jpg';
            elseif (strpos($img_data[0], 'webp') !== false) $extension = 'webp';
            
            $filename = 'proof_' . time() . '_' . uniqid() . '.' . $extension;
            $upload_path = '../image/payments/' . $filename;
            
            if (file_put_contents($upload_path, $decoded_image)) {
                $payment_proof_path = 'image/payments/' . $filename; // Relative path for DB
            }
        }
    }
    $subtotal = 0;
    $order_items_to_insert = [];
    $needed_ingredients = [];

    // 1. Validate items, prices and ingredients
    foreach ($cart as $item) {
        $stmt = $pdo->prepare("
            SELECT mp.product_id, mp.product_name, ps.price, ps.size_id 
            FROM menu_product mp 
            JOIN product_size ps ON mp.product_id = ps.product_id 
            WHERE mp.product_id = ? AND ps.size_id = ? AND mp.is_featured = 1 AND mp.status = 'AVAILABLE'
        ");
        $stmt->execute([$item['product_id'], $item['size_id']]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception("Product ID {$item['product_id']} with specified size is no longer available.");
        }

        $p_name = $product['product_name'];
        $price = (float)$product['price'];
        $qty = (int)$item['quantity'];
        $item_subtotal = $price * $qty;
        $subtotal += $item_subtotal;

        // Fetch linked ingredients
        $stmt_ing = $pdo->prepare("
            SELECT i.inventory_id, i.item_name, i.quantity, i.is_perishable, i.expiry_date, i.status, i.record_status, pi.quantity_needed
            FROM product_ingredient pi
            JOIN inventory i ON pi.inventory_id = i.inventory_id
            WHERE pi.product_id = ?
        ");
        $stmt_ing->execute([$product['product_id']]);
        $ingredients = $stmt_ing->fetchAll();

        foreach ($ingredients as $ing) {
            $inv_id = $ing['inventory_id'];
            $item_name = $ing['item_name'];
            $qty_needed = (float)$ing['quantity_needed'];
            $record_status = $ing['record_status'];
            
            // Check expiry date
            $is_expired = false;
            if ($ing['status'] === 'Expired') {
                $is_expired = true;
            } elseif ((int)$ing['is_perishable'] === 1 && !empty($ing['expiry_date'])) {
                if (strtotime($ing['expiry_date']) < strtotime(date('Y-m-d'))) {
                    $is_expired = true;
                }
            }
            
            if ($is_expired) {
                throw new Exception("Product '{$p_name}' cannot be ordered because its linked ingredient '{$item_name}' is expired.");
            }
            
            if ($record_status === 'Archived') {
                throw new Exception("Product '{$p_name}' cannot be ordered because its linked ingredient '{$item_name}' is unavailable (archived).");
            }
            
            $total_needed_for_item = $qty_needed * $qty;
            
            if (!isset($needed_ingredients[$inv_id])) {
                $needed_ingredients[$inv_id] = [
                    'item_name' => $item_name,
                    'available' => (float)$ing['quantity'],
                    'needed' => 0.0,
                    'products' => []
                ];
            }
            
            $needed_ingredients[$inv_id]['needed'] += $total_needed_for_item;
            if (!in_array($p_name, $needed_ingredients[$inv_id]['products'])) {
                $needed_ingredients[$inv_id]['products'][] = $p_name;
            }
        }

        $order_items_to_insert[] = [
            'product_id' => $product['product_id'],
            'size_id' => $product['size_id'],
            'quantity' => $qty,
            'price_at_order' => $price,
            'subtotal' => $item_subtotal
        ];
    }

    // Check aggregated ingredient limits
    foreach ($needed_ingredients as $inv_id => $data) {
        if ($data['needed'] > $data['available']) {
            $prod_list = implode(', ', $data['products']);
            $needed_formatted = number_format($data['needed'], 3);
            $available_formatted = number_format($data['available'], 3);
            throw new Exception("Insufficient stock for ingredient '{$data['item_name']}' (Needed: {$needed_formatted}, Available: {$available_formatted}) used in: {$prod_list}.");
        }
    }

    // 2. Calculate tax and total
    $tax_amount = $subtotal * 0.12; // 12% VAT
    $total_amount = $subtotal + $tax_amount;

    // 3. Handle Delivery Address
    $customer_id = $_SESSION['customer_id'] ?? null;
    $stmt = $pdo->prepare("INSERT INTO delivery_address (customer_id, full_address, contact_phone, address_label) VALUES (?, ?, ?, 'Order Address')");
    $stmt->execute([$customer_id, $delivery_address, $phone_number]);
    $delivery_address_id = $pdo->lastInsertId();

    // 4. Generate Order Number
    $order_no = "ORD-" . date('Ymd-His') . "-" . strtoupper(substr(md5(uniqid()), 0, 4));

    // 5. Insert Order
    $sql = "INSERT INTO `order` (
        customer_id, customer_name, phone_no, order_no, total_amount, 
        discount_applied, tax_amount, tip_amount, payment_method, 
        payment_proof, order_notes, delivery_address_id, order_status, payment_status
    ) VALUES (
        ?, ?, ?, ?, ?, 
        0.00, ?, 0.00, ?, 
        ?, ?, ?, 'In Progress', 'Unpaid'
    )";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $customer_id, $customer_name, $phone_number, $order_no, $total_amount, 
        $tax_amount, $payment_method, $payment_proof_path, $order_notes, $delivery_address_id
    ]);
    $order_id = $pdo->lastInsertId();

    // 6. Insert Order Items
    // subtotal is a STORED GENERATED column in the database, so we do not insert into it.
    $item_sql = "INSERT INTO order_item (order_id, product_id, size_id, quantity, price_at_order) VALUES (?, ?, ?, ?, ?)";
    $item_stmt = $pdo->prepare($item_sql);
    foreach ($order_items_to_insert as $item) {
        $item_stmt->execute([
            $order_id, $item['product_id'], $item['size_id'], $item['quantity'], $item['price_at_order']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_no' => $order_no, 'total' => $total_amount]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
