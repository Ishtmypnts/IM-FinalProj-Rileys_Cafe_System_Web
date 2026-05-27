<?php
header('Content-Type: application/json');
$configFile = __DIR__ . '/db_config.json';

if (file_exists($configFile)) {
    echo file_get_contents($configFile);
} else {
    // Default fallback values
    echo json_encode([
        'host' => 'localhost',
        'port' => 3306,
        'user' => 'root',
        'password' => '',
        'dbname' => 'rileys_db'
    ]);
}
?>
