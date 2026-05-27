// This script verifies the backend logic of place_order.php
// It mocks the input and runs the transaction logic.

$_SESSION['customer_id'] = null; // Test Guest checkout

$input = [
    'customer_name' => 'Automated Test Guest',
    'phone_number' => '09123456789',
    'delivery_address' => '123 Test Street, Test City',
    'order_notes' => 'This is an automated test order.',
    'payment_method' => 'Cash on Delivery',
    'cart' => [
        ['product_id' => 4, 'quantity' => 2], // Latte (Medium)
        ['product_id' => 5, 'quantity' => 1]  // Mocha (Medium)
    ]
];

// Mock the POST body
function mock_input($data) {
    return json_encode($data);
}

// We will use run_command to trigger the script if needed, 
// but for now let's just make it a clean script to run via CLI
require_once 'php/place_order.php';

// The place_order.php will echo JSON result.
?>
