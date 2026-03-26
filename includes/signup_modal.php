<!-- Signup Modal -->
<div class="modal fade" id="signup-modal" tabindex="-1" role="dialog"
     aria-labelledby="signup-heading">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="signup-heading">Signup with PGLife</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="signup-form" method="post">

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                        </div>
                        <input type="text" class="form-control"
                               name="full_name" placeholder="Full Name" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-phone-alt"></i>
                            </span>
                        </div>
                        <input type="text" class="form-control"
                               name="phone" placeholder="Phone Number"
                               minlength="10" maxlength="10" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>
                        <input type="email" class="form-control"
                               name="email" placeholder="Email" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                        </div>
                        <input type="password" class="form-control"
                               name="password" placeholder="Password"
                               minlength="6" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-university"></i>
                            </span>
                        </div>
                        <input type="text" class="form-control"
                               name="college_name" placeholder="College Name" required>
                    </div>

                    <div class="form-group">
                        <span>I'm a</span>
                        <input type="radio" name="gender" value="male" class="ml-3" required> Male
                        <input type="radio" name="gender" value="female" class="ml-3"> Female
                    </div>

                    <div class="form-group">
                        <button type="submit"
                                class="btn btn-block btn-primary">
                            Create Account
                        </button>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <span>
                    Already have an account?
                    <a href="#" data-dismiss="modal"
                       data-toggle="modal" data-target="#login-modal">
                        Login
                    </a>
                </span>
            </div>

        </div>
    </div>
</div>


<!-- Signup Success Modal -->
<div class="modal fade" id="signup-success-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">

            <img src="img/user.png" width="80" class="mb-3" />

            <h4 id="success-user-name">Welcome!</h4>

            <p class="text-success">
                Your account has been created successfully 🎉
            </p>

            <!-- UPDATED CONTINUE BUTTON -->
            <a href="index.php?login=true" class="btn btn-success btn-lg">
                Continue
            </a>

        </div>
    </div>
</div>


<!-- Signup JavaScript -->
<script>
document.getElementById("signup-form").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("api/signup_submit.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            $("#signup-modal").modal("hide");

            document.getElementById("success-user-name").innerText =
                "Welcome, " + data.name;

            $("#signup-success-modal").modal("show");

        } else {
            alert(data.message || "Signup failed. Please try again.");
        }
    })
    .catch(() => {
        alert("Server error. Please try again later.");
    });
});
</script>