<?php
include("includes/db.php");

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

if($keyword == ''){
    header("Location: index.php");
    exit();
}

$safe_keyword = mysqli_real_escape_string($conn, $keyword);

$query = "
    SELECT posts.*, categories.category_name
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.status='published'
    AND posts.title LIKE '%$safe_keyword%'
    ORDER BY posts.created_at DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search Results - TechByte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; }
.card:hover { transform:scale(1.02); transition:0.3s; }
.badge-category { background:#0d1b2a; color:#00d4ff; font-size:0.75rem; padding:4px 10px; border-radius:20px; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5">
    <h3 class="mb-4 text-center fw-bold">
        Search Results for: "<span style="color:#0d1b2a;"><?php echo htmlspecialchars($keyword); ?></span>"
    </h3>

    <div class="row g-4">
    <?php if(mysqli_num_rows($result) > 0) { ?>
        <?php while($post = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4">
                <div class="card shadow-sm h-100 border-0">
                    <img src="uploads/<?php echo $post['image']; ?>"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;"
                         alt="Article Image">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge-category"><?php echo $post['category_name']; ?></span>
                            <span class="badge bg-secondary ms-1"><?php echo $post['level']; ?></span>
                        </div>
                        <h5><?php echo $post['title']; ?></h5>
                        <a href="single_post.php?id=<?php echo $post['id']; ?>"
                           class="btn mt-auto fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
                           Read Article →
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12 text-center">
            <div class="alert alert-warning">
                No articles found for "<strong><?php echo htmlspecialchars($keyword); ?></strong>".
            </div>
        </div>
    <?php } ?>
    </div>

    <div class="text-center mt-5 mb-5">
        <a href="index.php" class="btn fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
            ← Back to Homepage
        </a>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
