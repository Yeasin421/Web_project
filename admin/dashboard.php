<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$post_count     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts"));
$category_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM categories"));
$comment_count  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM comments"));
$contact_count  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM contact_messages"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - TechByte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f7fa; }
        .stat-card { border-radius:12px; border:none; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark sticky-top" style="background:#0d1b2a;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">💻 TechByte Admin</a>
        <div class="ms-auto text-white">
            Welcome, <?php echo $_SESSION['admin_name']; ?>
            <a href="logout.php" class="btn btn-sm btn-danger ms-3">Logout</a>
            <a href="../index.php" target="_blank" class="btn btn-sm btn-secondary ms-2">View Site</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Dashboard Overview</h2>

    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card stat-card text-center shadow-sm p-3" style="border-top:4px solid #0d1b2a;">
                <div style="font-size:2rem;">📰</div>
                <h5 class="mt-2">Total Articles</h5>
                <h2 class="fw-bold" style="color:#0d1b2a;"><?php echo $post_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center shadow-sm p-3" style="border-top:4px solid #00d4ff;">
                <div style="font-size:2rem;">🗂️</div>
                <h5 class="mt-2">Categories</h5>
                <h2 class="fw-bold" style="color:#00d4ff;"><?php echo $category_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center shadow-sm p-3" style="border-top:4px solid #28a745;">
                <div style="font-size:2rem;">💬</div>
                <h5 class="mt-2">Comments</h5>
                <h2 class="fw-bold text-success"><?php echo $comment_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center shadow-sm p-3" style="border-top:4px solid #ffc107;">
                <div style="font-size:2rem;">📩</div>
                <h5 class="mt-2">Messages</h5>
                <h2 class="fw-bold text-warning"><?php echo $contact_count; ?></h2>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <!-- Quick Actions -->
    <h5 class="fw-bold mb-3">Quick Actions</h5>
    <div class="row g-3">
        <div class="col-md-3">
            <a href="add_post.php" class="btn w-100 fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
                ➕ Add New Article
            </a>
        </div>
        <div class="col-md-3">
            <a href="manage_posts.php" class="btn btn-primary w-100 fw-bold">📰 Manage Articles</a>
        </div>
        <div class="col-md-3">
            <a href="manage_categories.php" class="btn btn-info w-100 fw-bold">🗂️ Manage Categories</a>
        </div>
        <div class="col-md-3">
            <a href="manage_comments.php" class="btn btn-success w-100 fw-bold">💬 Manage Comments</a>
        </div>
        <div class="col-md-3">
            <a href="manage_contacts.php" class="btn btn-warning w-100 fw-bold">📩 Contact Messages</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
