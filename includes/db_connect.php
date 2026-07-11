<?php
// Start session for the entire application
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database credentials from Environment Variables (useful for cloud hosts like Render/Railway)
// Check both standard DB_* variables and Railway's auto-generated MYSQL* variables
$servername = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: "localhost");
$username = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: "root");

$password = "";
if (getenv('DB_PASSWORD') !== false) {
    $password = getenv('DB_PASSWORD');
} elseif (getenv('MYSQLPASSWORD') !== false) {
    $password = getenv('MYSQLPASSWORD');
} elseif (getenv('DB_PASS') !== false) {
    $password = getenv('DB_PASS');
}

$dbname = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: "food_order_db");
$port = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : (getenv('MYSQLPORT') ? intval(getenv('MYSQLPORT')) : 3306);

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
