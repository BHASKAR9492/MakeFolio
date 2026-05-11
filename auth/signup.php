<?php

session_start();
require '../db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $contact = trim($_POST['contact']);
    $gender = trim($_POST['gender']);

    if(empty($fullname) || empty($email) || empty($password)) {
        die("All fields required");
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount() > 0) {
        die("Email already exists");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users(fullname,email,password,contact,gender)
        VALUES(?,?,?,?,?)
    ");

    if($stmt->execute([
        $fullname,
        $email,
        $hashedPassword,
        $contact,
        $gender
    ])) {

        header("Location: ../index.php");
        exit;

    } else {
        echo "Signup Failed";
    }
}

?>