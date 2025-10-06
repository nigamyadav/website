<?php
$host = 'localhost';     // Keep this as 'localhost' if running locally
$db   = 'liveiojn_origin';        // Your database name
$user = 'liveiojn_origin';          // Default XAMPP/WAMP username
$pass = '9(BFuwDS4T(]';              // Default XAMPP/WAMP password is empty ('')

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional for debugging
// echo "Connected successfully";
?>
