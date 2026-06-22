<?php
require_once 'config/db.php';
$res = $conn->query('SELECT * FROM options');
if ($res) {
    while($row = $res->fetch_assoc()) {
        echo $row['option_name'] . ": " . $row['option_value'] . "\n";
    }
} else {
    echo "Query failed: " . $conn->error . "\n";
}
?>
