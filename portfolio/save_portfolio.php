<?php

require '../includes/auth_check.php';
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $user_id = $_SESSION['user_id'];

    $name = trim($_POST['name']);
    $about = trim($_POST['about']);
    $purpose = trim($_POST['purpose']);
    $projects = trim($_POST['projects']);
    $skills = trim($_POST['skills']);
    $education = trim($_POST['education']);
    $contact = trim($_POST['contact']);
    $color = trim($_POST['theme_color']);

    $imageName = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png'];

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            die("Only JPG, JPEG and PNG files are allowed.");
        }

        $uploadFolder = "../uploads/profile/";

        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $uploadFolder . $imageName
        );
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO portfolios
        (user_id,name,about,purpose,projects,skills,education,contact,color,image)
        VALUES (?,?,?,?,?,?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "isssssssss",
        $user_id,
        $name,
        $about,
        $purpose,
        $projects,
        $skills,
        $education,
        $contact,
        $color,
        $imageName
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../dashboard.php");
        exit();

    } else {

        die(mysqli_error($conn));

    }

}
?>