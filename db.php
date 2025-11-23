<?php
$host = "localhost";
$user = "notesuser";
$pass = "MyStrongPassword123!";
$db   = "notesdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
