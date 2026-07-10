<?php
require '../includes/auth_check.php';
require '../db.php';

$id=(int)$_GET['id'];
$user_id=$_SESSION['user_id'];

$result=mysqli_query($conn,
"SELECT * FROM portfolios
WHERE id='$id'
AND user_id='$user_id'");

if(mysqli_num_rows($result)==0){
die("Portfolio not found.");
}

$row=mysqli_fetch_assoc($result);

include('../includes/header.php');
?>

<div class="container mt-5">

<div class="card shadow p-4">

<h2>Edit Portfolio</h2>

<form action="update_portfolio.php" method="POST">

<input type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<input
type="text"
name="name"
class="form-control mb-3"
value="<?php echo htmlspecialchars($row['name']); ?>"
required>

<textarea
name="about"
class="form-control mb-3"
rows="4"><?php echo htmlspecialchars($row['about']); ?></textarea>

<textarea
name="purpose"
class="form-control mb-3"
rows="4"><?php echo htmlspecialchars($row['purpose']); ?></textarea>

<textarea
name="projects"
class="form-control mb-3"
rows="4"><?php echo htmlspecialchars($row['projects']); ?></textarea>

<textarea
name="skills"
class="form-control mb-3"
rows="4"><?php echo htmlspecialchars($row['skills']); ?></textarea>

<textarea
name="education"
class="form-control mb-3"
rows="4"><?php echo htmlspecialchars($row['education']); ?></textarea>

<input
type="text"
name="contact"
class="form-control mb-3"
value="<?php echo htmlspecialchars($row['contact']); ?>">

<label>Theme Color</label>

<input
type="color"
name="theme_color"
class="form-control mb-4"
value="<?php echo htmlspecialchars($row['color']); ?>">

<button
type="submit"
name="update"
class="btn btn-success">

Update Portfolio

</button>

<a href="../dashboard.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

<?php include('../includes/footer.php'); ?>