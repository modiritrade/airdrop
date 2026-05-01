<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set up error logging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log'); // Logs will be written to 'error.log' in the 'register' directory

require_once 'user_helpers.php';

// Database connection details
$host = 'localhost';
$username = 'your username';
$password = 'your password';
$database = 'your DB';

// Connect to the database
$db_connection = new mysqli($host, $username, $password, $database);

// Check the connection
if ($db_connection->connect_error) {
    error_log("Connection failed: " . $db_connection->connect_error);
    die("Connection failed: " . $db_connection->connect_error);
}

// Function to create a new user
function create_new_user($db_connection) {
    // Generate a unique user ID
    $user_id = generate_unique_user_id();
    
    // Initialize new user in the database with the generated user ID
    initialize_new_user_in_database($db_connection, $user_id);
    
    return $user_id;
}

// Function to initialize new user in the database
function initialize_new_user_in_database($db_connection, $user_id) {
    // Example logic to initialize a new user
    $balance = 0;
    $remaining_clicks = 0;
    $multiplier = 1;

    // Insert the new user data into the database
    $stmt = $db_connection->prepare("INSERT INTO users (user_id, balance, remaining_clicks, multiplier) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        error_log("Prepare failed: " . $db_connection->error);
        die("Prepare failed: " . $db_connection->error);
    }

    $stmt->bind_param("iiii", $user_id, $balance, $remaining_clicks, $multiplier);
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        die("Execute failed: " . $stmt->error);
    }
    $stmt->close();
}

// Example usage
$new_user_id = create_new_user($db_connection);
echo "New user created with ID: " . $new_user_id;

// Close the database connection
$db_connection->close();

?>
