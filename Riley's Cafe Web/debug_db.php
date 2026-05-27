<?php
require_once 'php/db_connect.php';

function runQuery($conn, $sql) {
    echo "Query: $sql\n";
    $result = $conn->query($sql);
    if ($result) {
        if ($result === true) {
            echo "Success\n";
        } else {
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            print_r($rows);
        }
    } else {
        echo "Error: " . $conn->error . "\n";
    }
    echo "\n";
}

runQuery($conn, "SHOW CREATE TABLE `order` ");
runQuery($conn, "DESCRIBE `order` ");
runQuery($conn, "DESCRIBE `order_item` ");
?>
