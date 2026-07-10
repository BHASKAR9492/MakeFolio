<?php
session_start();
include('../db.php');

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password,$user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];

        header("Location: ../dashboard.php");

    } else {
        echo "Invalid Password";
    }

} else {
    echo "User Not Found";
}
?>