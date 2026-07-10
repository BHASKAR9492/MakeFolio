<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-5 py-3">
    <a class="navbar-brand text-white fw-bold" href="index.php">
        MakeFolio
    </a>

    <div class="ms-auto">
        <a href="index.php" class="text-white me-4">Home</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="text-white me-4">Dashboard</a>
            <a href="profile.php" class="text-white me-4">Profile</a>
            <a href="logout.php" class="text-white">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="text-white me-4">Login</a>
            <a href="auth/signup.php" class="text-white">Signup</a>
        <?php endif; ?>
    </div>
</nav>