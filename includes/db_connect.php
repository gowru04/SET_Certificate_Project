<?php
// Enable error reporting for debugging (remove or comment in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$username = "root";
$password = "";
$dbname = "certificate_db";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Optionally log $conn->connect_error to a file or error log
    die("Something went wrong. Please try again later.");
}
?>