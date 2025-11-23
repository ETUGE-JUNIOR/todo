<?php
include 'db.php';

// Log all requests to a file for debugging
$log = "POST data: " . print_r($_POST, true) . "\n";
file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - " . $log, FILE_APPEND);

if (!isset($_POST['title'])) {
	file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - No title in POST\n", FILE_APPEND);
	header('Location: index.php');
	exit;
}

$title = trim($_POST['title']);
if ($title === '') {
	file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - Title is empty\n", FILE_APPEND);
	header('Location: index.php');
	exit;
}

file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - About to prepare: INSERT INTO tasks (title) VALUES (?)\n", FILE_APPEND);

$stmt = $conn->prepare('INSERT INTO tasks (title) VALUES (?)');
if (!$stmt) {
	$error = 'Prepare failed: ' . $conn->error;
	file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - " . $error . "\n", FILE_APPEND);
	die($error);
}

file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - Prepared. Title: '" . $title . "'\n", FILE_APPEND);

$stmt->bind_param('s', $title);
if (!$stmt->execute()) {
	$error = 'Execute failed: ' . $stmt->error;
	file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - " . $error . "\n", FILE_APPEND);
	die($error);
}

file_put_contents('add_debug.log', date('Y-m-d H:i:s') . " - INSERT successful\n", FILE_APPEND);

$stmt->close();
header('Location: index.php');
exit;
?>
