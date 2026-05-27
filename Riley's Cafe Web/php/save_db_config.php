<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'No data received.']);
    exit;
}

$configFile = __DIR__ . '/db_config.json';
$config = [
    'host' => $input['host'] ?? 'localhost',
    'port' => (int)($input['port'] ?? 3306),
    'user' => $input['user'] ?? 'root',
    'password' => $input['password'] ?? '',
    'dbname' => $input['dbname'] ?? 'rileys_db'
];

if (file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT))) {
    echo json_encode(['success' => true, 'message' => 'Connection saved successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save configuration.']);
}
?>
