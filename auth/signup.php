<?php include('../includes/header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Signup</h2>

                <form action="process_signup.php" method="POST">
                    <input type="text" name="fullname" class="form-control mb-3" placeholder="Full Name" required>

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <input type="text" name="contact" class="form-control mb-3" placeholder="Contact" required>

                    <select name="gender" class="form-control mb-3">
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>

                    <button class="btn btn-danger w-100">Signup</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>