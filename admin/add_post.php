<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$cat_query = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['submit'])){
    $user_id      = $_SESSION['admin_id'];
    $category_id  = $_POST['category'];
    $title        = $_POST['title'];
    $description  = $_POST['description'];
    $level        = $_POST['level'];
    $content_type = $_POST['content_type'];
    $status       = $_POST['status'];

    $image_name = $_FILES['image']['name'];
    $temp_name  = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "../uploads/" . $image_name);

    $query = "INSERT INTO posts 
    (user_id, category_id, title, description, image, level, content_type, status)
    VALUES 
    ('$user_id','$category_id','$title','$description','$image_name','$level','$content_type','$status')";

    mysqli_query($conn, $query);
    header("Location: manage_posts.php");
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h2 class="fw-bold">➕ Add New Article</h2>
<hr>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-bold">Category</label>
<select name="category" class="form-control" required>
<?php while($cat = mysqli_fetch_assoc($cat_query)) { ?>
<option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Title</label>
<input type="text" name="title" class="form-control" placeholder="Article title..." required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Content / Description</label>
<textarea name="description" class="form-control" rows="8" placeholder="Write your article content here..." required></textarea>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Level</label>
<select name="level" class="form-control">
<option>Beginner</option>
<option>Intermediate</option>
<option>Advanced</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Content Type</label>
<select name="content_type" class="form-control">
<option>Tutorial</option>
<option>News</option>
<option>Review</option>
<option>Opinion</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Status</label>
<select name="status" class="form-control">
<option value="published">Published</option>
<option value="draft">Draft</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Thumbnail Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<button type="submit" name="submit" class="btn mt-3 mb-5 fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
Publish Article
</button>

</form>

</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
