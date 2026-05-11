<?php

require '../includes/auth_check.php';
require '../db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $userId = $_SESSION['user_id'];

    $title = $_POST['title'];
    $bio = $_POST['bio'];
    $skills = $_POST['skills'];
    $projects = $_POST['projects'];
    $education = $_POST['education'];
    $template = $_POST['template_name'];

    $stmt = $conn->prepare("
        INSERT INTO portfolios
        (user_id,title,bio,skills,projects,education,template_name)
        VALUES(?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $userId,
        $title,
        $bio,
        $skills,
        $projects,
        $education,
        $template
    ]);

    header("Location: view_portfolio.php");
    exit;
}

?>