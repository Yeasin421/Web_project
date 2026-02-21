<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$query = "
SELECT posts.*, categories.category_name AS category_name 
FROM posts 
JOIN categories ON posts.category_id = categories.id
ORDER BY posts.id DESC
";
$result = mysqli_query($conn, $query);
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">📰 Manage Articles</h2>
    <a href="add_post.php" class="btn fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">➕ Add New</a>
</div>
<hr>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Level</th>
<th>Type</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category_name']; ?></td>
<td><?php echo $row['level']; ?></td>
<td><?php echo $row['content_type']; ?></td>
<td>
    <span class="badge <?php echo $row['status']=='published' ? 'bg-success' : 'bg-secondary'; ?>">
        <?php echo $row['status']; ?>
    </span>
</td>
<td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
<td>
    <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
    <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Delete this article?')">Delete</a>
</td>
</tr>
<?php } ?>

</tbody>
</table>

</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
