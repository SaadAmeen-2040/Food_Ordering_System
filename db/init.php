<?php
// Database initialization script - runs on container startup
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'food_ordering';

try {
    // Create connection to MySQL server (without database first)
    $conn = new mysqli($host, $user, $password);
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        exit(1);
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `" . addslashes($database) . "`";
    if (!$conn->query($sql)) {
        error_log("Error creating database: " . $conn->error);
        exit(1);
    }
    
    // Select the database
    $conn->select_db($database);
    
    // Read and execute the schema file
    $schema_file = __DIR__ . '/init.sql';
    if (file_exists($schema_file)) {
        $schema = file_get_contents($schema_file);
        
        // Split by semicolon and execute each statement
        $statements = array_filter(
            array_map('trim', explode(';', $schema)),
            fn($s) => !empty($s) && !str_starts_with($s, '--')
        );
        
        foreach ($statements as $statement) {
            if (!$conn->query($statement)) {
                error_log("Error executing statement: " . $conn->error);
                error_log("Statement: " . substr($statement, 0, 100));
            }
        }
        
        error_log("Database initialization completed successfully");
    } else {
        error_log("Schema file not found: " . $schema_file);
    }
    
    $conn->close();
} catch (Exception $e) {
    error_log("Database initialization error: " . $e->getMessage());
    exit(1);
}
?>

