<?php
include("includes/db.php");

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$post_id = $_GET['id'];

$post_query = mysqli_query($conn, "
    SELECT posts.*, categories.category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.id='$post_id' AND posts.status='published'
");
$post = mysqli_fetch_assoc($post_query);

if (!$post) {
    echo "<h3 class='text-center mt-5'>Article not found!</h3>";
    exit();
}

// Handle comment submission
if(isset($_POST['submit_comment'])){
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "INSERT INTO comments (post_id, name, email, message, status) 
        VALUES ('$post_id','$name','$email','$message','pending')");

    $comment_success = "Comment submitted! It will appear after approval.";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $post['title']; ?> - TechByte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f5f7fa; }
.card-img-top { height: 420px; object-fit: cover; }
.comment-box { border:1px solid #dee2e6; padding:12px; border-radius:8px; margin-bottom:15px; background:#fff; }
.card:hover { transform: scale(1.01); transition: 0.3s; }
.meta-badge { background:#0d1b2a; color:#00d4ff; padding:4px 12px; border-radius:20px; font-size:0.8rem; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm border-0">
        <img src="uploads/<?php echo $post['image']; ?>" class="card-img-top" alt="Article Image">
        <div class="card-body">
            <div class="mb-3">
                <span class="meta-badge"><?php echo $post['category_name']; ?></span>
                <?php
                $level_colors = ['Beginner'=>'success','Intermediate'=>'warning','Advanced'=>'danger'];
                $color = $level_colors[$post['level']] ?? 'secondary';
                ?>
                <span class="badge bg-<?php echo $color; ?> ms-2"><?php echo $post['level']; ?></span>
                <span class="badge bg-secondary ms-1"><?php echo $post['content_type']; ?></span>
            </div>
            <h2 class="card-title fw-bold"><?php echo $post['title']; ?></h2>
            <p class="text-muted small">Published: <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
            <hr>
            <div class="card-text" style="line-height:1.8; font-size:1.05rem;">
                <?php echo nl2br($post['description']); ?>
            </div>
            <a href="index.php" class="btn mt-4" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">← Back to Articles</a>
        </div>
    </div>

    <!-- Comment Form -->
    <div class="mt-5 card p-4 shadow-sm border-0">
        <h4 class="fw-bold mb-3">💬 Leave a Comment</h4>
        <?php if(isset($comment_success)){ ?>
            <div class="alert alert-success"><?php echo $comment_success; ?></div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Comment</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="submit_comment" class="btn fw-bold" style="background:#0d1b2a; color:#00d4ff;">
                Post Comment
            </button>
        </form>
    </div>

    <!-- Approved Comments -->
    <div class="mt-5">
        <h4 class="fw-bold">Comments</h4>
        <?php
        $comments_query = mysqli_query($conn, "SELECT * FROM comments WHERE post_id='$post_id' AND status='approved' ORDER BY created_at DESC");
        if(mysqli_num_rows($comments_query) == 0){
            echo "<p class='text-muted'>No comments yet. Be the first!</p>";
        }
        while($comment = mysqli_fetch_assoc($comments_query)){ ?>
            <div class="comment-box">
                <strong><?php echo htmlspecialchars($comment['name']); ?></strong>
                <small class="text-muted ms-2"><?php echo $comment['created_at']; ?></small>
                <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($comment['message'])); ?></p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
