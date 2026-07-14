<?php
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    die("Access Denied");
}
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
$content = trim($_POST["content"]);

if (empty($title) || empty($content)) {
    die("Title and Content cannot be empty.");
}
    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
$stmt->bind_param("ss", $title, $content);

if ($stmt->execute()) {
        echo "Post Added Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add New Post</h2>

<form method="POST">
    Title:<br>
    <input type="text" name="title" required><br><br>

    Content:<br>
    <textarea name="content" required></textarea><br><br>

    <input type="submit" value="Add Post">
</form>