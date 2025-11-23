<?php
include 'db.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);
    $stmt = $conn->prepare('UPDATE tasks SET status = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('ii', $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

header('Location: index.php');
exit;
?>
