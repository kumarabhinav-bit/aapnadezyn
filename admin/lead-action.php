<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lead_id = (int)$_POST['lead_id'];
    
    if(isset($_POST['update_lead'])) {
        $status = $conn->real_escape_string($_POST['status']);
        $sql = "UPDATE leads SET status = '$status' WHERE id = $lead_id";
        if($conn->query($sql) === TRUE) {
            header("Location: leads.php?msg=" . urlencode("Lead status updated successfully."));
            exit();
        }
    }
    
    if(isset($_POST['delete_lead'])) {
        $sql = "DELETE FROM leads WHERE id = $lead_id";
        if($conn->query($sql) === TRUE) {
            header("Location: leads.php?msg=" . urlencode("Lead deleted successfully."));
            exit();
        }
    }
}
header("Location: leads.php");
exit();
?>
