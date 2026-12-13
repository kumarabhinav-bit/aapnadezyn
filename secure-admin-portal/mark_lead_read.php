<?php
session_start();
require_once '../config/db.php';

if(isset($_POST['lead_id'])) {
    $id = (int)$_POST['lead_id'];
    $conn->query("UPDATE leads SET is_read = 1 WHERE id = $id");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
