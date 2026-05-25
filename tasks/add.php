<?php
// Add Task Handler
// This file processes the creation of new tasks

session_start();

// Include database configuration
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize task input
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate task title
    if (empty($title)) {
        $_SESSION['error'] = "Task title is required";
        header("Location: ../dashboard.php");
        exit;
    }

    if (strlen($title) > 255) {
        $_SESSION['error'] = "Task title is too long";
        header("Location: ../dashboard.php");
        exit;
    }

    // Try to insert the new task into the database
    try {
        // Prepare SQL insert statement
        $stmt = $conn->prepare(
            "INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)"
        );
        
        // Execute the statement with sanitized values
        $stmt->execute([$user_id, $title, $description]);

        // Set success message and redirect back to dashboard
        $_SESSION['success'] = "Task added successfully!";
        header("Location: ../dashboard.php");
        exit;

    } catch (PDOException $e) {
        // Handle database error
        $_SESSION['error'] = "Failed to add task. Please try again.";
        header("Location: ../dashboard.php");
        exit;
    }

} else {
    // If not POST request, redirect to dashboard
    header("Location: ../dashboard.php");
    exit;
}
?>
