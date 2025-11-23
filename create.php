<?php include 'db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("INSERT INTO notes (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Create Note</h1>
    <form method="POST">
        <input type="text" name="title" placeholder="Title"><br><br>
        <textarea name="content" placeholder="Your note..."></textarea><br><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
