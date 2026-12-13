<?php
$host = "localhost";
$username = "root";
$password = ""; // Change this if your local mysql has a password
$database = "aapna_dezyn";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
