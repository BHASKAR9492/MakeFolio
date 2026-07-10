<?php

require '../includes/auth_check.php';
require '../db.php';

if (!isset($_GET['id'])) {
    header("Location: ../dashboard.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get image name before deleting
$result = mysqli_query($conn,
"SELECT image FROM portfolios
 WHERE id='$id'
 AND user_id='$user_id'");

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    if(!empty($row['image'])){

        $image = "../uploads/profile/".$row['image'];

        if(file_exists($image)){
            unlink($image);
        }
    }

    mysqli_query($conn,
    "DELETE FROM portfolios
     WHERE id='$id'
     AND user_id='$user_id'");
}

header("Location: ../dashboard.php");
exit();

?>