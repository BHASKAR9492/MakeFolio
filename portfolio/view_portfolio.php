<?php

require '../includes/auth_check.php';
require '../db.php';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT * FROM portfolios WHERE user_id=?
");

$stmt->execute([$userId]);

$portfolio = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>
        <?php echo htmlspecialchars($portfolio['title']); ?>
    </h1>

    <hr>

    <h3>About Me</h3>

    <p>
        <?php echo nl2br(htmlspecialchars($portfolio['bio'])); ?>
    </p>

    <h3>Skills</h3>

    <p>
        <?php echo nl2br(htmlspecialchars($portfolio['skills'])); ?>
    </p>

    <h3>Projects</h3>

    <p>
        <?php echo nl2br(htmlspecialchars($portfolio['projects'])); ?>
    </p>

    <h3>Education</h3>

    <p>
        <?php echo nl2br(htmlspecialchars($portfolio['education'])); ?>
    </p>

</div>

</body>
</html>