<?php include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM notes WHERE id=$id");
$note = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];

    $stmt = $conn->prepare("UPDATE notes SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Edit Note</h1>
    <form method="POST">
        <input type="text" name="title" value="<?= $note['title'] ?>"><br><br>
        <textarea name="content"><?= $note['content'] ?></textarea><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
