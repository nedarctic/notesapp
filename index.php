<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Notes App</title>
</head>
<body>
    <h1>Notes</h1>
    <a href="create.php">Create New Note</a>
    <hr>

    <?php
    $result = $conn->query("SELECT * FROM notes ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
        <div>
            <h2><?= $row['title'] ?></h2>
            <p><?= $row['content'] ?></p>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
        </div>
        <hr>
    <?php endwhile; ?>
</body>
</html>
