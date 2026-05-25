<?php
// Dashboard - Main Application Page
// This file displays the user's task list and task management interface

session_start();

// Include database configuration
require_once 'config/db.php';

// Check if user is logged in, if not redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch all tasks for the logged-in user
try {
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate task statistics
    $total_tasks = count($tasks);
    $completed_tasks = count(array_filter($tasks, fn($t) => $t['is_complete']));
    $pending_tasks = $total_tasks - $completed_tasks;

} catch (PDOException $e) {
    die("Error fetching tasks: " . $e->getMessage());
}

// Display success message if task was recently added/updated
$success_message = isset($_SESSION['success']) ? $_SESSION['success'] : null;
if ($success_message) {
    unset($_SESSION['success']);
}

// Display error message if any occurred
$error_message = isset($_SESSION['error']) ? $_SESSION['error'] : null;
if ($error_message) {
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - My Tasks</title>
    <!-- Bootstrap CSS for responsive design and styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <!-- Brand/Logo -->
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-tasks me-2"></i>My Tasks
            </a>

            <!-- Responsive toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Welcome message -->
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
                        </span>
                    </li>
                    <!-- Logout button -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light" href="auth/logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-fluid py-4">
        <!-- Display success message if exists -->
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Display error message if exists -->
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Column: Task Statistics and Add New Task -->
            <div class="col-lg-3 mb-4">
                <!-- Statistics Card -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Task Statistics</h5>
                    </div>
                    <div class="card-body">
                        <!-- Total Tasks -->
                        <div class="mb-3">
                            <small class="text-muted">Total Tasks</small>
                            <h3 class="text-primary fw-bold"><?php echo $total_tasks; ?></h3>
                        </div>

                        <!-- Completed Tasks -->
                        <div class="mb-3">
                            <small class="text-muted">Completed</small>
                            <h3 class="text-success fw-bold"><?php echo $completed_tasks; ?></h3>
                        </div>

                        <!-- Pending Tasks -->
                        <div class="mb-0">
                            <small class="text-muted">Pending</small>
                            <h3 class="text-warning fw-bold"><?php echo $pending_tasks; ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Add New Task Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Task</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="tasks/add.php">
                            <!-- Task Title -->
                            <div class="mb-3">
                                <label for="task_title" class="form-label fw-bold">Task Title</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="task_title" 
                                    name="title" 
                                    required
                                    placeholder="Enter task title"
                                >
                            </div>

                            <!-- Task Description -->
                            <div class="mb-3">
                                <label for="task_description" class="form-label fw-bold">Description</label>
                                <textarea 
                                    class="form-control" 
                                    id="task_description" 
                                    name="description" 
                                    rows="3"
                                    placeholder="Enter task description (optional)"
                                ></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-success w-100 fw-bold">
                                <i class="fas fa-plus me-2"></i>Add Task
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Task List -->
            <div class="col-lg-9">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>My Tasks</h5>
                    </div>
                    <div class="card-body">
                        <!-- Check if tasks exist -->
                        <?php if (empty($tasks)): ?>
                            <!-- Empty state message -->
                            <div class="text-center py-5">
                                <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">No tasks yet. Create one to get started!</p>
                            </div>

                        <?php else: ?>
                            <!-- Task list -->
                            <div class="list-group">
                                <?php foreach ($tasks as $task): ?>
                                    <div class="list-group-item border-0 border-bottom py-3">
                                        <div class="row align-items-center">
                                            <!-- Task Title and Description -->
                                            <div class="col-md-6">
                                                <!-- Show title with strikethrough if completed -->
                                                <h6 class="mb-2 <?php echo $task['is_complete'] ? 'text-decoration-line-through text-muted' : 'fw-bold'; ?>">
                                                    <?php echo htmlspecialchars($task['title']); ?>
                                                </h6>
                                                <!-- Show description if exists -->
                                                <?php if (!empty($task['description'])): ?>
                                                    <p class="text-muted small mb-0">
                                                        <?php echo htmlspecialchars($task['description']); ?>
                                                    </p>
                                                <?php endif; ?>
                                                <!-- Show task date -->
                                                <small class="text-muted">
                                                    Created: <?php echo date('M d, Y', strtotime($task['created_at'])); ?>
                                                </small>
                                            </div>

                                            <!-- Task Status Badge -->
                                            <div class="col-md-2 text-center">
                                                <?php if ($task['is_complete']): ?>
                                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Completed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="col-md-4 text-end">
                                                <!-- Mark as Complete/Incomplete button -->
                                                <a 
                                                    href="tasks/complete.php?id=<?php echo $task['id']; ?>" 
                                                    class="btn btn-sm <?php echo $task['is_complete'] ? 'btn-warning' : 'btn-outline-success'; ?>" 
                                                    title="<?php echo $task['is_complete'] ? 'Mark as Pending' : 'Mark as Complete'; ?>"
                                                >
                                                    <i class="fas <?php echo $task['is_complete'] ? 'fa-undo' : 'fa-check'; ?>"></i>
                                                </a>

                                                <!-- Edit button -->
                                                <a 
                                                    href="tasks/edit.php?id=<?php echo $task['id']; ?>" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    title="Edit task"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete button -->
                                                <a 
                                                    href="tasks/delete.php?id=<?php echo $task['id']; ?>" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Delete task"
                                                    onclick="return confirm('Are you sure you want to delete this task?');"
                                                >
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
