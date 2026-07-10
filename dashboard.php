<?php
require 'includes/auth_check.php';
require 'db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Get logged-in user's details
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

// Get portfolios of logged-in user
$portfolioQuery = mysqli_query($conn, "SELECT * FROM portfolios WHERE user_id='$user_id'");
?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?> 👋</h2>
            <p class="text-muted">Manage your portfolios here.</p>
        </div>

        <div>
            <a href="portfolio/create_portfolio.php" class="btn btn-primary">
                + Create Portfolio
            </a>
        </div>
    </div>

    <hr>

    <?php if(mysqli_num_rows($portfolioQuery) > 0){ ?>

        <div class="row">

        <?php while($portfolio = mysqli_fetch_assoc($portfolioQuery)){ ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <?php
                    $imagePath = "uploads/profile/" . $portfolio['image'];

                    if(!empty($portfolio['image']) && file_exists($imagePath)){
                    ?>

                        <img src="<?php echo $imagePath; ?>"
                             class="card-img-top"
                             style="height:250px;object-fit:cover;">

                    <?php } else { ?>

                        <img src="assets/default-profile.png"
                             class="card-img-top"
                             style="height:250px;object-fit:cover;">

                    <?php } ?>

                    <div class="card-body">

                        <h4><?php echo htmlspecialchars($portfolio['name']); ?></h4>

                        <p>
                            <?php
                            echo substr(strip_tags($portfolio['about']),0,100);
                            ?>...
                        </p>

                    </div>

                    <div class="card-footer bg-white">

                        <a href="portfolio/view_portfolio.php?id=<?php echo $portfolio['id']; ?>"
                           class="btn btn-success btn-sm">
                            View
                        </a>

                        <a href="portfolio/edit_portfolio.php?id=<?php echo $portfolio['id']; ?>"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="portfolio/delete_portfolio.php?id=<?php echo $portfolio['id']; ?>"
                           onclick="return confirm('Delete this portfolio?');"
                           class="btn btn-danger btn-sm">
                            Delete
                        </a>

                    </div>

                </div>

            </div>

        <?php } ?>

        </div>

    <?php } else { ?>

        <div class="alert alert-info text-center">

            <h4>No Portfolio Found</h4>

            <p>Create your first portfolio.</p>

            <a href="portfolio/create_portfolio.php"
               class="btn btn-primary">

                Create Portfolio

            </a>

        </div>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>