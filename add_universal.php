<?php
session_start();
require 'config.php';

// If user is logged in, use their ID; otherwise set to NULL or 0
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// ADD new universal post

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $created_at = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO posts (username, title, content, scope, created_at) VALUES (?, ?, ?, 'universal', ?)");
    $stmt->execute([$username, $title, $content, $created_at]);

    header("Location: feed.php");
    exit;
}


// EDIT existing universal post
if (isset($_POST['submit']) && isset($_POST['id'])) {
    $id      = (int)$_POST['id'];
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Update post regardless of login
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ? AND scope = 'universal'");
    $stmt->execute([$title, $content, $id]);

    header("Location: feed.php?updated=1");
    exit();
}

// DELETE universal post
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND scope = 'universal'");
    $stmt->execute([$id]);

    header("Location: feed.php?deleted=1");
    exit();
}

?>