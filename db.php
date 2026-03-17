<?php
// Database credentials
$servername = "localhost";  // Hostname (usually localhost)
$username = "root";         // Database username (default is root in many setups)
$password = "";             // Database password (empty for local setups)
$dbname = "mydb";           // Name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
