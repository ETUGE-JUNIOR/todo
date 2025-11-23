<?php
include 'db.php';
$id = $_GET['id'];
$done = $_GET['done'];
$conn->query("UPDATE tasks SET done=$done WHERE id=$id");
header("Location: index.php");
?>
