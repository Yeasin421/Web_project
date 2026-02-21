<?php include("includes/db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - TechByte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; }
.about-hero { background: linear-gradient(135deg, #0d1b2a, #1a3a5c); color:#fff; border-radius:12px; padding:3rem; }
.feature-icon { font-size:2rem; margin-bottom:1rem; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5">

    <div class="about-hero mb-5 text-center">
        <h1 class="fw-bold">About <span style="color:#00d4ff;">TechByte</span></h1>
        <p class="lead mt-3">Your go-to source for everything in the world of technology.</p>
    </div>

    <div class="row mb-5">
        <div class="col-md-6">
            <h3 class="fw-bold">Who We Are</h3>
            <p>TechByte is a passionate tech blog dedicated to delivering the latest in software development, artificial intelligence, cybersecurity, gadget reviews, and coding tutorials. Our team of writers and developers are enthusiasts who love breaking down complex tech concepts into easy-to-understand articles.</p>
            <p>Whether you are a total beginner just starting to code or a seasoned software engineer looking for the latest trends, TechByte has something for everyone. We cover everything from beginner Python tutorials to advanced machine learning research breakdowns.</p>
        </div>
        <div class="col-md-6">
            <h3 class="fw-bold">What We Cover</h3>
            <div class="row g-3 mt-1">
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="feature-icon">🤖</div>
                        <strong>AI & Machine Learning</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="feature-icon">🔐</div>
                        <strong>Cybersecurity</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="feature-icon">💻</div>
                        <strong>Programming</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="feature-icon">📱</div>
                        <strong>Gadget Reviews</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-5" style="background:#0d1b2a; color:#fff; border-radius:12px;">
        <h4 class="fw-bold" style="color:#00d4ff;">Our Mission</h4>
        <p class="mb-0">We believe that technology should be accessible to everyone. Our mission is to simplify tech for beginners, challenge experts with deep dives, and keep everyone informed about the fast-moving world of technology. We are committed to producing honest, accurate, and insightful content — no fluff, just bytes that matter.</p>
    </div>

</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
