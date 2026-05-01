<?php
session_start();

// Database connection details
$db_host = "localhost"; // Replace with your host
$db_user = "your user name"; // Replace with your database username
$db_pass = "your password"; // Replace with your database password
$db_name = "your DB"; // Replace with your database name

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to create a new user in the database
function create_new_user($conn) {
    // Sample function to simulate user creation, replace with your actual logic
    // For demonstration purposes, we assume user data is received via POST
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    // Example query to insert new user into database
    $query = "INSERT INTO users (username, email) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $email);
    
    if ($stmt->execute()) {
        // If user creation is successful, set a session variable
        $_SESSION['new_user_id'] = $stmt->insert_id;
        return true;
    } else {
        return false;
    }
}

// Function to fetch airdrop information
function fetchAirdropInfo($conn) {
    $query = "SELECT * FROM airdrop_table"; // Replace with your actual table name
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Output data of each row
        echo "<h2>Airdrop Information</h2>";
        while ($row = $result->fetch_assoc()) {
            echo "<p>Participant: " . htmlspecialchars($row["participant_name"]) . "</p>";
            echo "<p>Email: " . htmlspecialchars($row["email"]) . "</p>";
            echo "<p>Amount: " . htmlspecialchars($row["airdrop_amount"]) . "</p>";
            // Add more fields as necessary
        }
    } else {
        echo "No airdrop information found.";
    }
}

// Handle form submission for creating new user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    if (create_new_user($conn)) {
        // Redirect to homepage after user creation (to avoid form resubmission)
        header("Location: index.php");
        exit();
    } else {
        echo "Error creating user.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Our Website</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="email"], input[type="submit"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        h1, h2 {
            color: #333;
        }
    </style>
    <!-- Include any JavaScript files here if needed -->
    <script>
        // JavaScript code goes here
    </script>
</head>
<body>
    <h1>Welcome to Our Website</h1>
    
    <!-- Display new user creation message -->
    <?php
    if (isset($_SESSION['new_user_id'])) {
        echo "<p>New user created with ID: " . $_SESSION['new_user_id'] . "</p>";
        // Clear the session variable once displayed
        unset($_SESSION['new_user_id']);
    }
    ?>
    
    <!-- Airdrop information section -->
    <?php fetchAirdropInfo($conn); ?>
    
    <!-- Form to create new user -->
    <h2>Create New User</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <input type="submit" name="submit" value="Create User">
    </form>

    <footer>
        <!-- Footer content -->
    </footer>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>
