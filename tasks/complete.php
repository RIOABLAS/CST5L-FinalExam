<?php
// Toggle Task Completion Handler
// This file processes marking tasks as complete or incomplete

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

// Try to toggle the task completion status in database
try {
    // First fetch the current task to get its is_complete status
    $stmt = $conn->prepare("SELECT is_complete FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        $_SESSION['error'] = "Task not found";
        header("Location: ../dashboard.php");
        exit;
    }

    // Toggle the completion status (1 becomes 0, 0 becomes 1)
    $new_status = !$task['is_complete'];

    // Prepare SQL update statement to toggle completion status
    $stmt = $conn->prepare("UPDATE tasks SET is_complete = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$new_status, $task_id, $user_id]);

    // Set appropriate success message based on new status
    if ($new_status) {
        $_SESSION['success'] = "Task marked as complete!";
    } else {
        $_SESSION['success'] = "Task marked as pending!";
    }

} catch (PDOException $e) {
    // Handle database error
    $_SESSION['error'] = "Failed to update task status. Please try again.";
}

// Redirect back to dashboard
header("Location: ../dashboard.php");
exit;
?>
