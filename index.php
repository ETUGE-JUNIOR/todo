<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>My Todo List</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 My Todo List</h1>
            <p class="subtitle">Stay organized and productive</p>
        </div>

        <form action="add.php" method="POST" class="add-form">
            <input 
                type="text" 
                name="title" 
                placeholder="Add a new task..." 
                required
                maxlength="255"
            >
            <button type="submit" class="btn-add">
                <span>➕ Add Task</span>
            </button>
        </form>

        <div class="tasks-container">
            <?php
            $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
            
            if (!$result) {
                echo '<div class="error-message">Error loading tasks: ' . htmlspecialchars($conn->error) . '</div>';
            } else {
                $tasks = $result->fetch_all(MYSQLI_ASSOC);
                
                if (empty($tasks)) {
                    echo '<div class="empty-state">
                        <div class="empty-icon">✨</div>
                        <p>No tasks yet. Add one to get started!</p>
                    </div>';
                } else {
                    $completed = 0;
                    $total = count($tasks);
                    
                    foreach ($tasks as $task) {
                        if ($task['status'] == 1) $completed++;
                        $is_done = $task['status'] == 1;
                        $status_class = $is_done ? 'completed' : 'pending';
                        echo '
                        <div class="task-item ' . $status_class . '">
                            <div class="task-content">
                                <div class="task-checkbox">
                                    ' . ($is_done ? '✓' : '○') . '
                                </div>
                                <span class="task-text">' . htmlspecialchars($task['title']) . '</span>
                            </div>
                            <div class="task-actions">
                                <a href="update.php?id=' . intval($task['id']) . '&status=' . ($is_done ? '0' : '1') . '" 
                                   class="btn btn-toggle" 
                                   title="' . ($is_done ? 'Mark incomplete' : 'Mark complete') . '">
                                    ' . ($is_done ? 'Undo' : 'Done') . '
                                </a>
                                <a href="delete.php?id=' . intval($task['id']) . '" 
                                   class="btn btn-delete" 
                                   title="Delete task"
                                   onclick="return confirm(\'Delete this task?\')">
                                    Delete
                                </a>
                            </div>
                        </div>';
                    }
                    
                    echo '<div class="progress-bar">
                        <div class="progress" style="width: ' . ($total > 0 ? ($completed / $total * 100) : 0) . '%"></div>
                    </div>';
                    echo '<p class="progress-text">' . $completed . ' of ' . $total . ' completed</p>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
