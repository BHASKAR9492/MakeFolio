<?php
require '../includes/auth_check.php';
require '../db.php';

if(!isset($_GET['id'])){
    header("Location: ../dashboard.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,
"SELECT * FROM portfolios
WHERE id='$id'
AND user_id='$user_id'");

if(mysqli_num_rows($query)==0){
    die("Portfolio not found.");
}

$row = mysqli_fetch_assoc($query);

include('../includes/header.php');
?>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header text-white"
style="background:<?php echo $row['color']; ?>">

<h2 class="text-center">
<?php echo htmlspecialchars($row['name']); ?>
</h2>

</div>

<div class="card-body">

<div class="text-center mb-4">

<?php
$image="../uploads/profile/".$row['image'];

if(!empty($row['image']) && file_exists($image)){
?>

<img src="<?php echo $image; ?>"
class="rounded-circle shadow"
width="220"
height="220"
style="object-fit:cover;">

<?php
}else{
?>

<img src="../assets/default-profile.png"
class="rounded-circle shadow"
width="220"
height="220">

<?php
}
?>

</div>

<h3>About</h3>
<p><?php echo nl2br(htmlspecialchars($row['about'])); ?></p>

<hr>

<h3>Purpose</h3>
<p><?php echo nl2br(htmlspecialchars($row['purpose'])); ?></p>

<hr>

<h3>Projects</h3>
<p><?php echo nl2br(htmlspecialchars($row['projects'])); ?></p>

<hr>

<h3>Skills</h3>
<p><?php echo nl2br(htmlspecialchars($row['skills'])); ?></p>

<hr>

<h3>Education</h3>
<p><?php echo nl2br(htmlspecialchars($row['education'])); ?></p>

<hr>

<h3>Contact</h3>
<p><?php echo htmlspecialchars($row['contact']); ?></p>

<div class="mt-4">

<a href="../dashboard.php"
class="btn btn-secondary">

Back

</a>

<a href="edit_portfolio.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning">

Edit

</a>

</div>

</div>

</div>

</div>

<?php include('../includes/footer.php'); ?>