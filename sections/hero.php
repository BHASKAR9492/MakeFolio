<section class="hero-section text-center">
    <div class="container">
        <h1>Welcome to MakeFolio</h1>
        <p>Create Professional Portfolio Easily</p>

        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="auth/signup.php" class="btn btn-danger">Get Started</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</section>