
<?php
// login.php

// Start session (optional, but commonly required)
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get input values safely
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Server-side validation
    if (empty($username)) {
        die("Username is required.");
    }

    if (strlen($username) < 4) {
        die("Username must be at least 4 characters.");
    }

    if (empty($password)) {
        die("Password is required.");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    /*
        Example authentication logic
        --------------------------------
        In real projects:
        - Fetch user from database
        - Compare hashed password
    */

    // Dummy credentials (for learning/testing)
    $stored_username = "admin";
    $stored_password_hash = password_hash("admin123", PASSWORD_DEFAULT);

    // Verify username
    if ($username !== $stored_username) {
        die("Invalid username or password.");
    }

    // Verify password
    if (!password_verify($password, $stored_password_hash)) {
        die("Invalid username or password.");
    }

    // ✅ Login successful
    $_SESSION["username"] = $username;

    echo "Login successful. Welcome, $username!";
    
    // Redirect (optional)
    // header("Location: dashboard.php");
    // exit();
}
else {
    echo "Invalid request.";
}
?>
