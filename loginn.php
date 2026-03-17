<?php
// Start session to store user data if login is successful
session_start();

// Sample credentials (for demonstration purposes)
$valid_email = "user";
$valid_password = "password123";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user inputs from the form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if credentials are correct
    if ($email == $valid_email && $password == $valid_password) {
        // Store session variable to indicate user is logged in
        $_SESSION['email'] = $email;
        
        // Redirect to a welcome page or dashboard (you can create this page)
        header("Location: welcome.php");
        exit;
    } else {
        // Invalid credentials message
        echo "Invalid username or password. Please try again.<br>";
    }
}
?>

