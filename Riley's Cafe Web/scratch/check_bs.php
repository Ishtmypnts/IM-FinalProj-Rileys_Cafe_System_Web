<?php
require_once 'php/db_connect.php';
$result = $conn->query("DESCRIBE business_settings");
while($row = $result->fetch_assoc()) {
    print_r($row);
}
?>
