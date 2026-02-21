<?php
include("includes/db.php");

// Fetch categories for dropdown
$category_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

// Get filter values
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$level_filter    = isset($_GET['level']) ? $_GET['level'] : '';
$type_filter     = isset($_GET['type']) ? $_GET['type'] : '';

// Dynamic posts query
$query = "
    SELECT posts.*, categories.category_name 
    FROM posts 
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.status='published'
";

if ($category_filter != '') {
    $query .= " AND posts.category_id = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
}
if ($level_filter != '') {
    $query .= " AND posts.level = '" . mysqli_real_escape_string($conn, $level_filter) . "'";
}
if ($type_filter != '') {
    $query .= " AND posts.content_type = '" . mysqli_real_escape_string($conn, $type_filter) . "'";
}

$query .= " ORDER BY posts.created_at DESC";
$posts_query = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechByte - Tech News & Tutorials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }

        .navbar-nav .nav-link:hover { color: #00d4ff !important; }

        .card:hover {
            transform: scale(1.03);
            transition: 0.3s;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }

        .hero {
            background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 50%, #0d1b2a 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 4rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(0,212,255,0.1) 0%, transparent 60%);
        }

        .hero h1 { position: relative; }
        .hero p { position: relative; }

        .accent { color: #00d4ff; }

        .badge-category {
            background: #0d1b2a;
            color: #00d4ff;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .badge-level {
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .btn-read {
            background: #0d1b2a;
            color: #00d4ff;
            border: 1px solid #00d4ff;
        }
        .btn-read:hover {
            background: #00d4ff;
            color: #0d1b2a;
        }

        .filter-card { background: #1a2a3a; border-radius: 10px; }
        .filter-card select, .filter-card .form-select { background:#0d1b2a; color:#fff; border-color:#00d4ff33; }

        footer a { color: #00d4ff; text-decoration: none; }
        footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <?php include("includes/navbar.php"); ?>

    <!-- Search Bar -->
    <div class="container mt-3">
        <form method="GET" action="search.php" class="d-flex justify-content-center">
            <input type="text" name="keyword" class="form-control w-50 me-2"
                placeholder="Search articles, tutorials, reviews..." required>
            <button class="btn" style="background:#00d4ff; color:#0d1b2a; font-weight:bold;">Search</button>
        </form>
    </div>

    <!-- Hero Section -->
    <div class="container mt-3">
        <div class="hero shadow-sm">
            <h1 class="display-4 fw-bold">Stay Ahead in <span class="accent">Tech</span></h1>
            <p class="lead my-3">Explore the latest in programming, AI, gadgets, cybersecurity & more. Learn, build, and grow.</p>
            <a href="#articles" class="btn btn-outline-light mt-2">Browse Articles ↓</a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="container mt-4">
        <div class="filter-card p-3 shadow-sm">
            <form method="GET" action="filter.php">
                <div class="row g-2">

                    <!-- Category -->
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php while ($cat = mysqli_fetch_assoc($category_result)) { ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    <?php if ($category_filter == $cat['id']) echo "selected"; ?>>
                                    <?php echo $cat['category_name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Level -->
                    <div class="col-md-4">
                        <select name="level" class="form-select">
                            <option value="">All Levels</option>
                            <option value="Beginner" <?php if ($level_filter=="Beginner") echo "selected"; ?>>Beginner</option>
                            <option value="Intermediate" <?php if ($level_filter=="Intermediate") echo "selected"; ?>>Intermediate</option>
                            <option value="Advanced" <?php if ($level_filter=="Advanced") echo "selected"; ?>>Advanced</option>
                        </select>
                    </div>

                    <!-- Content Type -->
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="Tutorial" <?php if ($type_filter=="Tutorial") echo "selected"; ?>>Tutorial</option>
                            <option value="News" <?php if ($type_filter=="News") echo "selected"; ?>>News</option>
                            <option value="Review" <?php if ($type_filter=="Review") echo "selected"; ?>>Review</option>
                            <option value="Opinion" <?php if ($type_filter=="Opinion") echo "selected"; ?>>Opinion</option>
                        </select>
                    </div>

                    <!-- Button -->
                    <div class="col-md-1">
                        <button type="submit" class="btn w-100 fw-bold" style="background:#00d4ff; color:#0d1b2a;">Go</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Articles Grid -->
    <div class="container mt-4" id="articles">
        <h2 class="mb-4 text-center fw-bold">Latest <span style="color:#0d1b2a;">Articles</span></h2>
        <div class="row g-4">

            <?php if (mysqli_num_rows($posts_query) > 0) { ?>
                <?php while ($post = mysqli_fetch_assoc($posts_query)) { ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm h-100 border-0">
                            <img src="uploads/<?php echo $post['image']; ?>"
                                class="card-img-top"
                                style="height:200px; object-fit:cover;"
                                alt="Article Image">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge-category"><?php echo $post['category_name']; ?></span>
                                    <?php
                                    $level_colors = ['Beginner'=>'success','Intermediate'=>'warning','Advanced'=>'danger'];
                                    $color = $level_colors[$post['level']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?> badge-level ms-1"><?php echo $post['level']; ?></span>
                                    <span class="badge bg-secondary badge-level ms-1"><?php echo $post['content_type']; ?></span>
                                </div>
                                <h5 class="card-title"><?php echo $post['title']; ?></h5>
                                <p class="card-text text-muted small">
                                    <?php echo substr($post['description'], 0, 110); ?>...
                                </p>
                                <a href="single_post.php?id=<?php echo $post['id']; ?>"
                                    class="btn btn-read mt-auto fw-bold">
                                    Read Article →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No articles found for selected filter.</p>
                </div>
            <?php } ?>

        </div>
    </div>

    <?php include("includes/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
