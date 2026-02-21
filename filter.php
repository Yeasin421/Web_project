<?php
include("includes/db.php");

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$level_filter    = isset($_GET['level']) ? $_GET['level'] : '';
$type_filter     = isset($_GET['type']) ? $_GET['type'] : '';

$query = "
    SELECT posts.*, categories.category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.status='published'
";

if($category_filter != ''){
    $query .= " AND posts.category_id = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
}
if($level_filter != ''){
    $query .= " AND posts.level = '" . mysqli_real_escape_string($conn, $level_filter) . "'";
}
if($type_filter != ''){
    $query .= " AND posts.content_type = '" . mysqli_real_escape_string($conn, $type_filter) . "'";
}

$query .= " ORDER BY posts.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Filtered Articles - TechByte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; }
.card:hover { transform:scale(1.03); transition:0.3s; }
.badge-category { background:#0d1b2a; color:#00d4ff; font-size:0.75rem; padding:4px 10px; border-radius:20px; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5">
    <h2 class="text-center mb-4 fw-bold">Filtered Articles</h2>

    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0){ ?>
            <?php while($post = mysqli_fetch_assoc($result)){ ?>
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
                                <span class="badge bg-secondary ms-1"><?php echo $post['content_type']; ?></span>
                            </div>
                            <h5><?php echo $post['title']; ?></h5>
                            <p class="text-muted small"><?php echo substr($post['description'], 0, 100); ?>...</p>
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
                <div class="alert alert-warning">No articles found for selected filters.</div>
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
