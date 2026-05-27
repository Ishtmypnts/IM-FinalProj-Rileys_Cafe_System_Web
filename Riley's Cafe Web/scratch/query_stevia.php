<?php
require_once dirname(__DIR__) . '/php/db_connect.php';

$q = "SELECT inventory_id, item_name, quantity, status, record_status, is_perishable, expiry_date 
      FROM inventory 
      WHERE item_name LIKE '%Stevia%' OR inventory_id = 11023";
$res = $conn->query($q);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "ID: {$row['inventory_id']}, Name: {$row['item_name']}, Qty: {$row['quantity']}, Status: {$row['status']}, Record Status: {$row['record_status']}, Perishable: {$row['is_perishable']}, Expiry: {$row['expiry_date']}\n";
    }
} else {
    echo "No matching ingredient found.\n";
}
?>
