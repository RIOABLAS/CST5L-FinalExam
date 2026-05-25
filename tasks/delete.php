<?php
// Delete Task Handler
// This file processes the deletion of tasks

session_start();

// Include database configuration
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get task ID from URL parameter
$task_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$task_id) {
    $_SESSION['error'] = "Invalid task ID";
    header("Location: ../dashboard.php");
    exit;
}

// Try to delete the task from database
try {
    // Prepare SQL delete statement - ensure task belongs to user for security
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $result = $stmt->execute([$task_id, $user_id]);

    // Check if a task was actually deleted
    if ($stmt->rowCount() > 0) {
        // Task deleted successfully
        $_SESSION['success'] = "Task deleted successfully!";
    } else {
        // Task not found or doesn't belong to user
        $_SESSION['error'] = "Task not found";
    }

} catch (PDOException $e) {
    // Handle database error
    $_SESSION['error'] = "Failed to delete task. Please try again.";
}

// Redirect back to dashboard
header("Location: ../dashboard.php");
exit;
?>
