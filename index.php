<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Students Management System | Login</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="bootstrap.css" rel="stylesheet">
        <script src="jquery-3.7.1.min.js"></script>
        <script src="bootstrap.js"></script>
        <script src="sweetalert.js"></script>
        <link rel="stylesheet" href="sweetalert.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <style>
            html, body {
                height: 100%;
                margin: 0;
                overflow: hidden; /* Prevent scrollbar */
            }

            body {
                display: flex;
                flex-direction: column;
            }

            .h-custom {
                flex: 1 0 auto;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            footer {
                flex-shrink: 0;
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
            }

            .card-login {
                background: #fff;
                border-radius: 12px;
                padding: 2rem;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            @media (max-width: 768px) {
                .row {
                    flex-direction: column;
                    text-align: center;
                }

                img {
                    width: 70%;
                    margin: 0 auto 20px;
                }

                .card-login {
                    width: 90%;
                    margin: 0 auto;
                }
            }
        </style>
    </head>

    <body>
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center w-100">
                <h1 class="text-center mb-4 text-primary">Student Management System</h1>
                <div class="col-md-9 col-lg-6 col-xl-5 text-center">
                    <img src="draw2.webp" class="img-fluid" alt="Sample image">
                </div>

                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 card-login">
                    <h3 class="text-center mb-3">Sign In</h3>
                    <form id="loginForm" autocomplete="off" class="has-validation">
                        <div class="form-floating mb-3 position-relative">
                            <input type="email" class="form-control" id="login_email" placeholder="Enter email" required>
                            <label for="login_email">Email</label>
                            <button type="button"
                                class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                                id="emailIcon" tabindex="-1" style="background:none; border:none;">
                                <i class="bi bi-envelope"></i>
                            </button>
                        </div>

                        <div class="form-floating mb-3 position-relative">
                            <input type="password" class="form-control" id="login_password" placeholder="Enter password" required>
                            <label for="login_password">Password</label>
                            <button type="button"
                                class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                                id="togglePassword" tabindex="-1" style="background:none; border:none;">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check mb-0">
                                <input class="form-check-input me-2" type="checkbox" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalForgot">Forgot password?</a>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
                            <p class="small mt-3 mb-0">
                                Don't have an account?
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalRegister">Register</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer class="bg-secondary text-white text-center py-3">
            <div class="container">
            <h6 class="mb-1">Rebie Software Development Company</h6>
            <small><i>Copyright © 2025. All rights reserved.</i></small>
            </div>
        </footer>

        <!-- Registration Modal -->
        <div class="modal fade" id="modalRegister" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <form id="registrationForm" autocomplete="off">
                        <div class="modal-header">
                            <h5 class="modal-title">New User Registration</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="fname" placeholder="First Name" required>
                                <label for="fname">First Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="lname" placeholder="Last Name" required>
                                <label for="lname">Last Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="reg_email" placeholder="Email" required>
                                <label for="reg_email">Email</label>
                            </div>
                            <div class="form-floating mb-3 position-relative">
                                <input type="password" class="form-control" id="reg_password" placeholder="Password" required>
                                <label for="reg_password">Password</label>
                                <button type="button"
                                    class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                                    id="toggleRegPassword" tabindex="-1" style="background:none; border:none;">
                                    <i class="bi bi-eye-slash" id="togglePassIcon"></i>
                                </button>
                            </div>
                            <div class="form-floating mb-3 position-relative">
                                <input type="password" class="form-control" id="confirm_password" placeholder="Confirm Password" required>
                                <label for="confirm_password">Confirm Password</label>
                                <button type="button"
                                    class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                                    id="toggleRegConfirmPassword" tabindex="-1" style="background:none; border:none;">
                                    <i class="bi bi-eye-slash" id="toggleCPassIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Register</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Forgot Password Modal -->
        <div class="modal fade" id="modalForgot" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <form id="forgotPasswordForm" autocomplete="off">
                        <div class="modal-header">
                            <h5 class="modal-title">Forgot Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Enter your email and we'll send a reset link.</p>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="forgot_email" placeholder="Email" required>
                                <label for="forgot_email">Email</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Send Reset Link</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function() {
                // Set email when Remember Me was previously checked
                const savedEmail = getCookie("remembered_email");
                if (savedEmail) {
                    $("#login_email").val(savedEmail);
                    $("#rememberMe").prop("checked", true);
                }

                // Login
                $("#loginForm").on("submit", function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: "login.php",
                        type: "POST",
                        data: {
                            email: $("#login_email").val(),
                            password: $("#login_password").val()
                        },
                        success: function(response) {
                            if (response.trim() === "success") {
                                Swal.fire({
                                    icon: 'success', 
                                    title: 'Welcome!', 
                                    text: 'Login successful!', 
                                    timer: 2000, 
                                    showConfirmButton: false
                                }).then(() => {
                                    if ($("#rememberMe").is(":checked")) {
                                        setCookie("remembered_email", $("#login_email").val(), 30); // 30 days
                                    } else {
                                        deleteCookie("remembered_email");
                                    }
                                    window.location = "dashboard.php"; //load main page
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error', 
                                    title: 'Login Error', 
                                    text: response 
                                });
                            }
                        }
                    });
                });

                // Toggle Login Password
                $('#togglePassword').on('click', function () {
                    const password = $('#login_password');
                    const icon = $('#toggleIcon');

                    if (password.attr('type') === 'password') {
                        password.attr('type', 'text');
                        icon.removeClass('bi-eye-slash').addClass('bi-eye');
                    } else {
                        password.attr('type', 'password');
                        icon.removeClass('bi-eye').addClass('bi-eye-slash');
                    }
                });

                // Registration
                $("#registrationForm").on("submit", function(e) {
                    e.preventDefault();
                    const pass = $("#reg_password").val();
                    const cpass = $("#confirm_password").val();

                    if (pass !== cpass) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Error', 
                            text: 'Passwords do not match!', 
                            timer: 2000, 
                            showConfirmButton: false
                        });
                        return;
                    }

                    $.ajax({
                        url: "register.php",
                        type: "POST",
                        data: {
                            fname: $("#fname").val(),
                            lname: $("#lname").val(),
                            email: $("#reg_email").val(),
                            password: pass
                        },
                        success: function(response) {
                            if (response.trim() === "success") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Registered', 
                                    text: 'Account registered successfully!', 
                                    timer: 2000, 
                                    showConfirmButton: false
                                });
                                $("#registrationForm")[0].reset();
                                $("#modalRegister").modal("hide");
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error', 
                                    text: response, 
                                    timer: 2000, 
                                    showConfirmButton: false
                                });
                            }
                        }
                    });
                });

                // TOGGLE REGISTRATION PASSWORD
                $('#toggleRegPassword').on('click', function () {
                    const password = $('#reg_password');
                    const icon = $('#togglePassIcon');

                    if (password.attr('type') === 'password') {
                        password.attr('type', 'text');
                        icon.removeClass('bi-eye-slash').addClass('bi-eye');
                    } else {
                        password.attr('type', 'password');
                        icon.removeClass('bi-eye').addClass('bi-eye-slash');
                    }
                });

                // TOGGLE REGISTRATION CONFIRM PASSWORD
                $('#toggleRegConfirmPassword').on('click', function () {
                    const password = $('#confirm_password');
                    const icon = $('#toggleCPassIcon');

                    if (password.attr('type') === 'password') {
                        password.attr('type', 'text');
                        icon.removeClass('bi-eye-slash').addClass('bi-eye');
                    } else {
                        password.attr('type', 'password');
                        icon.removeClass('bi-eye').addClass('bi-eye-slash');
                    }
                });

                // Cookie helper functions
                function setCookie(name, value, days) { // SET THE NAME OF THE COOKIE
                    let expires = "";
                    if (days) {
                        const date = new Date();
                        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
                        expires = "; expires=" + date.toUTCString();
                    }
                    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
                }

                function getCookie(name) { //GET THE NAME OF THE COOKIE
                    const cookies = document.cookie.split("; ");
                    for (let c of cookies) {
                        const [key, value] = c.split("=");
                        if (key === name) return decodeURIComponent(value);
                    }
                    return null;
                }

                function deleteCookie(name) { //DELETE COOKIE
                    document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
                }
            });
        </script>
    </body>
</html>
