<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'No data received.']);
    exit;
}

$host = $input['host'] ?? 'localhost';
$port = (int)($input['port'] ?? 3306);
$user = $input['user'] ?? 'root';
$password = $input['password'] ?? '';
$dbname = $input['dbname'] ?? 'rileys_db';

try {
    mysqli_report(MYSQLI_REPORT_STRICT);
    $test_conn = new mysqli($host, $user, $password, $dbname, $port);
    if ($test_conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Connection failed: ' . $test_conn->connect_error]);
    } else {
        echo json_encode(['success' => true, 'message' => 'Connection successful!']);
        $test_conn->close();
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Connection error: ' . $e->getMessage()]);
}
?>
