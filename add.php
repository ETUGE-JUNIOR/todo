<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    
    if (!empty($title)) {
        $stmt = $conn->prepare('INSERT INTO tasks (title, status) VALUES (?, 0)');
        if ($stmt) {
            $stmt->bind_param('s', $title);
            $stmt->execute();
            $stmt->close();
        }
    }
}

header('Location: index.php');
exit;
?>
