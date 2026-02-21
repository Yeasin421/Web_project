<?php
include("includes/db.php");

$success = "";
$error   = "";

if(isset($_POST['submit'])){
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if(!empty($name) && !empty($email) && !empty($message)){
        $insert_query = "INSERT INTO contact_messages (name,email,message) VALUES ('$name','$email','$message')";
        if(mysqli_query($conn, $insert_query)){
            $success = "Your message has been sent successfully! We'll get back to you soon.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - TechByte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; }
.contact-card { max-width:600px; margin:auto; }
.btn-send { background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff; font-weight:bold; }
.btn-send:hover { background:#00d4ff; color:#0d1b2a; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5">
    <div class="contact-card">
        <h2 class="mb-1 fw-bold">Contact <span style="color:#0d1b2a;">Us</span></h2>
        <p class="text-muted mb-4">Have a question, suggestion or tip? Drop us a message!</p>

        <?php if($success != "") { ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>
        <?php if($error != "") { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <div class="card border-0 shadow-sm p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Your Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Your Email</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-send w-100">
                    Send Message 📨
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
