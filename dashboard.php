<?php

require 'includes/auth_check.php';

?>

<!DOCTYPE html>

<html>

<head>

    <title>Dashboard</title>

    <?php include 'includes/header.php'; ?>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

    <div class="container-box">

        <h1>
            Welcome,
            <?php echo $_SESSION['fullname']; ?>
        </h1>

        <hr>

        <a href="portfolio/create_portfolio.php"
           class="btn btn-primary">

            Create Portfolio

        </a>

        <a href="portfolio/view_portfolio.php"
           class="btn btn-success">

            View Portfolio

        </a>

    </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>