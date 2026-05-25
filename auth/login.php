<?php
// Login Handler
// This file processes user login requests

session_start();

// Include database configuration
require_once '../config/db.php';

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize user input
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Initialize error array
    $errors = [];

    // Validate input fields
    if (empty($email)) {
        $errors[] = "Email is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    // If input validation passes, check database for user
    if (empty($errors)) {
        try {
            // Prepare SQL query to find user by email
            $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify user exists and password is correct
            if ($user && password_verify($password, $user['password'])) {
                // Authentication successful - set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $email;

                // Redirect to dashboard
                header("Location: ../dashboard.php");
                exit;

            } else {
                // Authentication failed
                $errors[] = "Invalid email or password";
            }

        } catch (PDOException $e) {
            $errors[] = "Login failed. Please try again.";
        }
    }

    // Store errors in session and redirect back to index
    $_SESSION['errors'] = $errors;
    header("Location: ../index.php");
    exit;

} else {
    // If not POST request, redirect to index
    header("Location: ../index.php");
    exit;
}
?>
