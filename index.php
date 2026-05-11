<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>MakeFolio</title>

    <?php include 'includes/header.php'; ?>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<?php include 'includes/modals.php'; ?>

<!-- HERO SECTION -->
<?php include 'sections/hero.php'; ?>

<!-- PORTFOLIO -->
<?php include 'sections/portfolio.php'; ?>

<!-- ABOUT -->
<?php include 'sections/about.php'; ?>

<!-- CONTACT -->
<?php include 'sections/contact.php'; ?>

<!-- FOOTER -->
<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/portfolio.js"></script>

</body>
</html>