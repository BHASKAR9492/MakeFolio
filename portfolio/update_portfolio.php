<?php

require '../includes/auth_check.php';
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $id = (int)$_POST['id'];
    $user_id = $_SESSION['user_id'];

    $name = $_POST['name'];
    $about = $_POST['about'];
    $purpose = $_POST['purpose'];
    $projects = $_POST['projects'];
    $skills = $_POST['skills'];
    $education = $_POST['education'];
    $contact = $_POST['contact'];
    $color = $_POST['theme_color'];

    $query = "UPDATE portfolios SET

    name='$name',
    about='$about',
    purpose='$purpose',
    projects='$projects',
    skills='$skills',
    education='$education',
    contact='$contact',
    color='$color'

    WHERE id='$id'
    AND user_id='$user_id'";

    mysqli_query($conn, $query);

    header("Location: ../dashboard.php");
    exit();

}
?>