<?php
session_start();
require 'config.php';

if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content, scope) VALUES (?, ?, ?, 'personal')");
    $stmt->execute([$user_id, $title, $content]);

    header("Location: index.php");
    exit();
}
?>