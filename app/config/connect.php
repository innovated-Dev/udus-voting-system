<?php
// Database connection settings
// $servername = "localhost";
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "online_voting";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set proper charset
$conn->set_charset("utf8mb4");
?>