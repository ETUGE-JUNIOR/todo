<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;

    }   
    h2 {
        color: #333;
    }
    .header {
        display: flex;
        justify-content: start;
        align-items: center;
        text-align: center;
        background-color: #222;
        color: white;
        padding: 10px;
        width: 100%;
        height: 70px;
    }
    .task {
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        color: white;
    }
    .done {
        background-color: rgb(37, 184, 241);
    }
    .not-done {
        background-color: rgba(255, 166, 0, 0.801);
    }
    form {
        margin: 20px 0;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        max-width: 600px;
    }
    input[type="text"] {
        padding: 10px;
        width: 70%;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        outline: none;

    }
    button {
        margin-left: 10px;
        padding: 10px 15px;
        border: none;
        background: linear-gradient(45deg, #28a745, #218838);
        color: white;
        border-radius: 5px;
        cursor: pointer;
        box-shadow: 0 2px 10px #218838;
    }
    button:hover {
        background-color: #218838;
    }
    .error {
        color: red;
        margin: 20px;
    }
    .task-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        max-width: 600px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin: 0 auto;
        margin-top: 40px;
        background-color: white;
    }

</style>
<body>
    <h2 class='header'>My Todo List</h2>
    <form action="add.php" method="POST">
        <input type="text" name="title" placeholder="Enter task" required>
        <button type="submit">Add</button>
    </form>
    <hr>
    <div class="task-container"></div>
    <?php
    $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
    if (!$result) {
        echo "<div class='error'>DB error: " . htmlspecialchars($conn->error) . "</div>";
    } else {
        while ($row = $result->fetch_assoc()) 
        {
        $class = $row['done'] ? "done" : "not-done";
        echo "<div class='task $class'>";
        echo htmlspecialchars($row['title']);
        if ($row['done']) {
            echo " <a href='update.php?id=" . $row['id'] . "&done=0'><button>Undo</button></a> ";
        } else {
            echo " <a href='update.php?id=" . $row['id'] . "&done=1'><button>Done</button></a>";
        }
        echo " <a href='delete.php?id=" . $row['id'] . "'><button>Delete</button></a>";
        echo "</div>";
        }
    }
    ?>
</body>
</html>
