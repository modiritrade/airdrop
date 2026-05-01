<?php
$servername = "localhost";
$username = "your user name";
$password = "your password";
$dbname = "your DB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
