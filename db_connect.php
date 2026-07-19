<?php
// =======================================
// Database Connection
// =======================================

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "portfolio_db";

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Set Character Encoding
$conn->set_charset("utf8mb4");
?>
