<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: manage_contacts.php");
    exit();
}

$id     = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM contact_messages WHERE id=$id");
$message = mysqli_fetch_assoc($result);

if(!$message){
    header("Location: manage_contacts.php");
    exit();
}

if(isset($_POST['submit'])){
    $reply = mysqli_real_escape_string($conn, $_POST['reply']);
    mysqli_query($conn, "UPDATE contact_messages SET reply='$reply', replied_at=NOW() WHERE id=$id");
    header("Location: manage_contacts.php");
    exit();
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h3 class="fw-bold mb-4">📩 Reply to Message</h3>

<div class="card mb-4 border-0 shadow-sm p-4" style="background:#f0f4f8;">
    <p><strong>Name:</strong> <?php echo htmlspecialchars($message['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?></p>
    <p><strong>Message:</strong><br>
       <?php echo nl2br(htmlspecialchars($message['message'])); ?>
    </p>
</div>

<form method="POST">
    <div class="mb-3">
        <label class="form-label fw-bold">Your Reply</label>
        <textarea name="reply" class="form-control" rows="6" required placeholder="Type your reply here..."></textarea>
    </div>
    <button type="submit" name="submit" class="btn fw-bold" style="background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff;">
        Send Reply ✉️
    </button>
    <a href="manage_contacts.php" class="btn btn-secondary ms-2">Back</a>
</form>

</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
