<?php
// Registration Handler
// This file processes user registration requests

session_start();

// Include database configuration
require_once '../config/db.php';

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize user input
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Initialize error array
    $errors = [];

    // Validate input fields
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // If no validation errors, proceed with registration
    if (empty($errors)) {
        try {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Prepare SQL insert statement to add new user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);

            // Set success message and redirect to login
            $_SESSION['success'] = "Registration successful! Please log in.";
            header("Location: ../index.php");
            exit;

        } catch (PDOException $e) {
            // Handle duplicate username or email error
            if (strpos($e->getMessage(), 'username') !== false) {
                $errors[] = "Username already exists";
            } elseif (strpos($e->getMessage(), 'email') !== false) {
                $errors[] = "Email already registered";
            } else {
                $errors[] = "Registration failed. Please try again.";
            }
        }
    }

    // Store errors in session and redirect back to login page
    $_SESSION['errors'] = $errors;
    header("Location: ../index.php");
    exit;

} else {
    // If not POST request, redirect to index
    header("Location: ../index.php");
    exit;
}
?>
