<?php
// Edit Task Page and Handler
// This file displays the edit form and processes task updates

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

// Fetch the task from database
try {
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    // If task doesn't exist or doesn't belong to user, redirect
    if (!$task) {
        $_SESSION['error'] = "Task not found";
        header("Location: ../dashboard.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['error'] = "Error fetching task";
    header("Location: ../dashboard.php");
    exit;
}

// Check if form was submitted via POST (update task)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize updated task input
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate task title
    if (empty($title)) {
        $error = "Task title is required";
    } elseif (strlen($title) > 255) {
        $error = "Task title is too long";
    } else {
        // Try to update the task in the database
        try {
            // Prepare SQL update statement
            $stmt = $conn->prepare(
                "UPDATE tasks SET title = ?, description = ? WHERE id = ? AND user_id = ?"
            );
            
            // Execute the statement with sanitized values
            $stmt->execute([$title, $description, $task_id, $user_id]);

            // Set success message and redirect back to dashboard
            $_SESSION['success'] = "Task updated successfully!";
            header("Location: ../dashboard.php");
            exit;

        } catch (PDOException $e) {
            $error = "Failed to update task. Please try again.";
        }
    }
}

// Get current error if any
$error = isset($error) ? $error : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - My Tasks</title>
    <!-- Bootstrap CSS for responsive design and styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 col-lg-6 mx-auto">
                <!-- Back to Dashboard Link -->
                <a href="../dashboard.php" class="btn btn-secondary mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>

                <!-- Edit Task Form Card -->
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Task</h4>
                    </div>

                    <div class="card-body p-4">
                        <!-- Display error if any -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Edit Task Form -->
                        <form method="POST">
                            <!-- Task Title -->
                            <div class="mb-3">
                                <label for="task_title" class="form-label fw-bold">Task Title</label>
                                <input 
                                    type="text" 
                                    class="form-control form-control-lg" 
                                    id="task_title" 
                                    name="title" 
                                    value="<?php echo htmlspecialchars($task['title']); ?>"
                                    required
                                >
                            </div>

                            <!-- Task Description -->
                            <div class="mb-4">
                                <label for="task_description" class="form-label fw-bold">Description</label>
                                <textarea 
                                    class="form-control" 
                                    id="task_description" 
                                    name="description" 
                                    rows="5"
                                ><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
                            </div>

                            <!-- Form Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                                <a href="../dashboard.php" class="btn btn-secondary btn-lg fw-bold">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
