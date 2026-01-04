<?php
// Database credentials
$host = "localhost";
$user = "root";
$password = "";
$db = "decor_nest"; // Make sure this is the database name in phpMyAdmin

// Create connection
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
