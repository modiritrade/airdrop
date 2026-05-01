<?php
session_start();
require_once('../db.php');

// Handle multiplier selection
if (isset($_GET['multiplier'])) {
    $multiplier = intval($_GET['multiplier']);
    $_SESSION['multiplier'] = $multiplier;

    $user_id = $_SESSION['user_id'];

    // Update multiplier in database
    $sql = "UPDATE airdrop_users SET multiplier = $multiplier WHERE user_id = '$user_id'";
    if ($conn->query($sql) !== TRUE) {
        echo "Error updating record: " . $conn->error;
    }

    // Redirect back to index.php
    header("Location: ../index.php");
    exit;
}
?>
