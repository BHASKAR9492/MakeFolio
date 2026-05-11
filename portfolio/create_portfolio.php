<?php

require '../includes/auth_check.php';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Create Portfolio</h2>

    <form action="save_portfolio.php" method="POST">

        <input type="text"
               name="title"
               class="form-control mb-3"
               placeholder="Portfolio Title"
               required>

        <textarea
            name="bio"
            class="form-control mb-3"
            placeholder="About You"
            required></textarea>

        <textarea
            name="skills"
            class="form-control mb-3"
            placeholder="Skills"
            required></textarea>

        <textarea
            name="projects"
            class="form-control mb-3"
            placeholder="Projects"
            required></textarea>

        <textarea
            name="education"
            class="form-control mb-3"
            placeholder="Education"
            required></textarea>

        <select name="template_name" class="form-control mb-3">

            <option value="template1">
                Template 1
            </option>

            <option value="template2">
                Template 2
            </option>

        </select>

        <button class="btn btn-primary">
            Save Portfolio
        </button>

    </form>

</div>

</body>
</html>