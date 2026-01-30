<?php
$host = "localhost";   // Database host
$user = "root";        // MySQL username
$pass = "";            // MySQL password (set yours here)
$db   = "foodsite";    // Database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
