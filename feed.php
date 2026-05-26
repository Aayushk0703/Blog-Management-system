<?php
session_start();
require 'config.php'; // this defines $pdo

$limit  = 10; // Posts per page
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total universal posts for pagination
$countSql = "SELECT COUNT(*) FROM posts WHERE scope = 'universal'";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute();
$totalPosts = $countStmt->fetchColumn();
$totalPages = ceil($totalPosts / $limit);

// Fetch universal posts with pagination
$sql = "SELECT * 
        FROM posts
        WHERE scope = 'universal'
        ORDER BY created_at DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Feed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .post-card {
            background: white; border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px; overflow: hidden;
            transition: transform 0.2s;
        }
        .post-card:hover { transform: translateY(-5px); }
        .post-header {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white; padding: 15px;
        }
        .post-body { padding: 20px; }
        .post-footer {
            padding: 10px 20px; background: #f8f9fa;
            font-size: 0.9em; color: #6c757d;
        }
        .navbar {
            background: linear-gradient(to right, #667eea, #764ba2);
            border-radius: 0 0 12px 12px;
        }
        .pagination { justify-content: center; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">📝 Blog Feed</a>
            <div class="d-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-light me-2">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                    <a href="register.php" class="btn btn-outline-light me-2">Register</a>
                    <a href="login.php" class="btn btn-outline-light me-2">Back</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="text-center mb-4">Latest Blog Posts</h1>

        <!-- Publish Universal Blog Form -->
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">Publish a Universal Blog</h4>
                <form method="POST" action="add_universal.php">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="title" class="form-control" placeholder="Blog Title" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="content" class="form-control" placeholder="Write your universal blog..." rows="4" required></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Publish to Feed</button>
                </form>
            </div>
        </div>

        <!-- Universal Posts List -->
        <?php if ($posts): ?>
            <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <div class="post-header">
                        <h5 class="mb-0"><?= htmlspecialchars($post['title']) ?></h5>
                    </div>
                    <div class="post-body">
                        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                    </div>
                    <div class="post-footer d-flex justify-content-between align-items-center">
                        <span>
                            <strong>By:</strong> <?= htmlspecialchars($post['username']) ?> |
                            <strong>Posted:</strong> <?= date('d M Y, h:i A', strtotime($post['created_at'])) ?>
                        </span>
                        <span>
                            <!-- Edit and Delete Buttons -->
                            <a href="edit_universal.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">✏️ Edit</a>
                            <a href="add_universal.php?delete=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this post?')">🗑️ Delete</a>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                No universal posts available yet. Be the first to publish!
            </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination mt-4">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>