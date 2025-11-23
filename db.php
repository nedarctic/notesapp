<?php
$host = "localhost";
$user = "notesuser";
$pass = "VgFPI^,jc&X^2(Ky";
$db   = "notesdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
