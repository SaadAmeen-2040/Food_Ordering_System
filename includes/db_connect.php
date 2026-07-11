<?php
// Start session for the entire application
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database credentials from Environment Variables (useful for cloud hosts like Render)
// Default to local XAMPP configuration if environment variables are not set
$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : (getenv('DB_PASS') !== false ? getenv('DB_PASS') : "");
$dbname = getenv('DB_NAME') ?: "food_order_db";
$port = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : 3306;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");

// Helper function to sanitize user input to prevent XSS
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}
?>
