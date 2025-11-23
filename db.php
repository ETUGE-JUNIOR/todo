<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db   = "todo";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
