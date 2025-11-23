<?php
include 'db.php';

echo "<h2>Database Debug</h2>";

// Test connection
if ($conn->connect_error) {
    echo "<p style='color:red;'><strong>Connection Error:</strong> " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'><strong>Connected successfully to database 'todo'</strong></p>";
}

// Check if tasks table exists
echo "<h3>Table Check</h3>";
$result = $conn->query("SHOW TABLES LIKE 'tasks'");
if ($result->num_rows == 0) {
    echo "<p style='color:red;'><strong>ERROR: 'tasks' table does not exist!</strong></p>";
    echo "<p>Run this SQL to create it:</p>";
    echo "<pre style='background:#f0f0f0; padding:10px; border:1px solid #ccc;'>
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
    </pre>";
} else {
    echo "<p style='color:green;'><strong>'tasks' table exists</strong></p>";
    
    // Show table structure
    echo "<h3>Table Structure</h3>";
    $result = $conn->query("DESCRIBE tasks");
    if ($result) {
        echo "<table border='1' cellpadding='10' style='margin:10px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Show current tasks
    echo "<h3>Current Tasks in Database</h3>";
    $result = $conn->query("SELECT COUNT(*) as count FROM tasks");
    $row = $result->fetch_assoc();
    echo "<p><strong>Total tasks:</strong> " . $row['count'] . "</p>";
    
    $result = $conn->query("SELECT * FROM tasks");
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='10' style='margin:10px 0;'>";
        echo "<tr><th>ID</th><th>Title</th><th>Done</th><th>Created At</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . ($row['done'] ? 'Yes' : 'No') . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p><em>No tasks found.</em></p>";
    }
}

$conn->close();
?>
