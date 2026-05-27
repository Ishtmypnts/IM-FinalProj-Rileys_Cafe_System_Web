<?php
$configFile = __DIR__ . '/db_config.json';

if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true);
    $servername = $config['host'] ?? "localhost";
    $port       = (int)($config['port'] ?? 3306);
    $username   = $config['user'] ?? "root";
    $password   = $config['password'] ?? "";
    $dbname     = $config['dbname'] ?? "rileys_db";
} else {
    // Default fallback values if config file doesn't exist
    $servername = "localhost";
    $port       = 3306;
    $username   = "root";
    $password   = "";
    $dbname     = "rileys_db";
    
    // Auto-create default config to prevent missing file issues later
    file_put_contents($configFile, json_encode([
        'host' => $servername,
        'port' => $port,
        'user' => $username,
        'password' => $password,
        'dbname' => $dbname
    ], JSON_PRETTY_PRINT));
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>