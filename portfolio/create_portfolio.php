<?php include('../includes/auth_check.php'); ?>
<?php include('../includes/header.php'); ?>

<div class="container mt-5">
    <div class="card shadow p-5">

        <h2>Create Portfolio</h2>

        <form action="save_portfolio.php" method="POST" enctype="multipart/form-data">

            <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>

            <textarea name="about" class="form-control mb-3" placeholder="About"></textarea>

            <textarea name="purpose" class="form-control mb-3" placeholder="Purpose"></textarea>

            <textarea name="projects" class="form-control mb-3" placeholder="Projects"></textarea>

            <textarea name="skills" class="form-control mb-3" placeholder="Skills"></textarea>

            <textarea name="education" class="form-control mb-3" placeholder="Education"></textarea>

            <input type="text" name="contact" class="form-control mb-3" placeholder="Contact">

            <input type="color" name="theme_color" class="form-control mb-3">

            <input type="file" name="image" class="form-control mb-3" required>

            <button type="submit" class="btn btn-primary w-100">
                Create Portfolio
            </button>

        </form>

    </div>
</div>

<?php include('../includes/footer.php'); ?>