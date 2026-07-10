<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Login</h5>
            </div>

            <div class="modal-body">
                <form id="loginForm">

                    <input type="email"
                           name="email"
                           class="form-control mb-2"
                           placeholder="Email"
                           required>

                    <input type="password"
                           name="password"
                           class="form-control mb-2"
                           placeholder="Password"
                           required>

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Login
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- SIGNUP MODAL -->
<div class="modal fade" id="signupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Signup</h5>
            </div>

            <div class="modal-body">
                <form id="signupForm">

                    <input type="text"
                           name="fullname"
                           class="form-control mb-2"
                           placeholder="Full Name"
                           required>

                    <input type="email"
                           name="email"
                           class="form-control mb-2"
                           placeholder="Email"
                           required>

                    <input type="password"
                           name="password"
                           class="form-control mb-2"
                           placeholder="Password"
                           required>

                    <input type="text"
                           name="contact"
                           class="form-control mb-2"
                           placeholder="Contact"
                           required>

                    <select name="gender"
                            class="form-control mb-3"
                            required>

                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>

                    </select>

                    <button type="submit"
                            class="btn btn-success w-100">
                        Signup
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>