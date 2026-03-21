<?php
// Show all PHP errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database credentials
$host = "localhost";
$user = "root";
$pass = "";   // default XAMPP MySQL root password is empty
$db   = "survey_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    // Stop execution and return JSON error
    die(json_encode(['success' => false, 'message' => 'DB connection error: ' . mysqli_connect_error()]));
}
?>
