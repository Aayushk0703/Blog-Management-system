<?php
// edit_universal.php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "blog";

$conn = new mysqli("localhost", "root", "", "blog", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} // your database connection file

// Ensure the request has a valid post ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request: Post ID missing.");
}

$post_id = intval($_GET['id']);

// Fetch the existing post
$stmt = $conn->prepare("SELECT title, content, published_by FROM universal_posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $published_by = trim($_POST['published_by']);

    // Basic validation
    if (empty($title) || empty($content) || empty($published_by)) {
        $error = "All fields are required.";
    } else {
        // Update securely
        $update_stmt = $conn->prepare("UPDATE universal_posts SET title = ?, content = ?, published_by = ? WHERE id = ?");
        $update_stmt->bind_param("sssi", $title, $content, $published_by, $post_id);

        if ($update_stmt->execute()) {
            header("Location: feed.php?msg=Post+updated+successfully");
            exit();
        } else {
            $error = "Error updating post. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link rel="stylesheet" href="styles.css"> <!-- optional -->
</head>
<body>
    <h2>Edit Universal Post</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="6" cols="50" required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>

        <label>Published By:</label><br>
        <input type="text" name="published_by" value="<?php echo htmlspecialchars($post['published_by']); ?>" required><br><br>

        <button type="submit">Update Post</button>
    </form>
</body>
</html>