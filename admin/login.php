<?php
session_start();
include '../includes/db.php';

if(isset($_POST['login'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "Email Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - TechByte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0d1b2a, #1a3a5c); min-height:100vh; display:flex; align-items:center; }
        .login-card { background:#fff; border-radius:12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .btn-login { background:#0d1b2a; color:#00d4ff; border:1px solid #00d4ff; font-weight:bold; }
        .btn-login:hover { background:#00d4ff; color:#0d1b2a; }
        .brand { color:#0d1b2a; font-weight:bold; font-size:1.5rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="col-md-4 mx-auto login-card p-4">
        <h4 class="text-center mb-1 brand">💻 TechByte</h4>
        <p class="text-center text-muted mb-4">Admin Panel Login</p>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-login w-100 mt-2">
                Login to Admin
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="../index.php" class="btn btn-sm btn-outline-secondary">← Back to Website</a>
        </div>
    </div>
</div>

</body>
</html>
