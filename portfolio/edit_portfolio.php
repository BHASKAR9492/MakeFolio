<?php

require '../includes/auth_check.php';
require '../db.php';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT * FROM portfolios
    WHERE user_id=?
");

$stmt->execute([$userId]);

$portfolio = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h2>Edit Portfolio</h2>

    <form action="update_portfolio.php"
          method="POST">

        <input type="hidden"
               name="id"
               value="<?php echo $portfolio['id']; ?>">

        <input type="text"
               name="title"
               class="form-control mb-3"
               value="<?php echo $portfolio['title']; ?>">

        <textarea name="bio"
                  class="form-control mb-3"><?php echo $portfolio['bio']; ?></textarea>

        <textarea name="skills"
                  class="form-control mb-3"><?php echo $portfolio['skills']; ?></textarea>

        <textarea name="projects"
                  class="form-control mb-3"><?php echo $portfolio['projects']; ?></textarea>

        <textarea name="education"
                  class="form-control mb-3"><?php echo $portfolio['education']; ?></textarea>

        <button class="btn btn-primary">

            Update Portfolio

        </button>

    </form>

</div>

</body>
</html>