<?php
include('../db.php');

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$contact = $_POST['contact'];
$gender = $_POST['gender'];

$query = "INSERT INTO users(fullname,email,password,contact,gender)
VALUES('$fullname','$email','$password','$contact','$gender')";

if(mysqli_query($conn,$query)) {
    header("Location: login.php");
} else {
    echo "Signup Failed";
}
?>