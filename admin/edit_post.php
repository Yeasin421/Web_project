<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$post_id   = $_GET['id'];
$post_query = mysqli_query($conn, "SELECT * FROM posts WHERE id='$post_id'");
$post      = mysqli_fetch_assoc($post_query);
$cat_query = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['submit'])){
    $category_id  = $_POST['category'];
    $title        = $_POST['title'];
    $description  = $_POST['description'];
    $level        = $_POST['level'];
    $content_type = $_POST['content_type'];
    $status       = $_POST['status'];

    $image_name = $_FILES['image']['name'];
    $temp_name  = $_FILES['image']['tmp_name'];

    if(!empty($image_name)){
        move_uploaded_file($temp_name, "../uploads/" . $image_name);
    } else {
        $image_name = $post['image'];
    }

    $query = "UPDATE posts SET
              category_id='$category_id',
              title='$title',
              description='$description',
              image='$image_name',
              level='$level',
              content_type='$content_type',
              status='$status'
              WHERE id='$post_id'";

    mysqli_query($conn, $query);
    header("Location: manage_posts.php");
    exit();
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h2 class="fw-bold">✏️ Edit Article</h2>
<hr>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-bold">Category</label>
<select name="category" class="form-control" required>
<?php while($cat = mysqli_fetch_assoc($cat_query)) { ?>
<option value="<?php echo $cat['id']; ?>"
<?php if($cat['id']==$post['category_id']) echo 'selected'; ?>>
<?php echo $cat['category_name']; ?>
</option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Title</label>
<input type="text" name="title" class="form-control" value="<?php echo $post['title']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Content / Description</label>
<textarea name="description" class="form-control" rows="8" required><?php echo $post['description']; ?></textarea>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Level</label>
<select name="level" class="form-control">
<option <?php if($post['level']=='Beginner') echo 'selected'; ?>>Beginner</option>
<option <?php if($post['level']=='Intermediate') echo 'selected'; ?>>Intermediate</option>
<option <?php if($post['level']=='Advanced') echo 'selected'; ?>>Advanced</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Content Type</label>
<select name="content_type" class="form-control">
<option <?php if($post['content_type']=='Tutorial') echo 'selected'; ?>>Tutorial</option>
<option <?php if($post['content_type']=='News') echo 'selected'; ?>>News</option>
<option <?php if($post['content_type']=='Review') echo 'selected'; ?>>Review</option>
<option <?php if($post['content_type']=='Opinion') echo 'selected'; ?>>Opinion</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Status</label>
<select name="status" class="form-control">
<option value="published" <?php if($post['status']=='published') echo 'selected'; ?>>Published</option>
<option value="draft" <?php if($post['status']=='draft') echo 'selected'; ?>>Draft</option>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Current Thumbnail</label><br>
<img src="../uploads/<?php echo $post['image']; ?>" width="150" style="border-radius:8px;">
</div>

<div class="mb-3">
<label class="form-label fw-bold">Change Thumbnail</label>
<input type="file" name="image" class="form-control">
</div>

<button type="submit" name="submit" class="btn fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
Update Article
</button>

</form>

</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
