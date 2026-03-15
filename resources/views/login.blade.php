<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Login</title>

    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="/css/all.css" rel="stylesheet">

</head>

<body style="background-color:#000">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                    </div>
                                    <form class="user" name="form-login" method="POST" onsubmit="return false" autocomplete="off">
                                        <div class="form-group has-danger">
                                            <input name="email" type="text" class="form-control form-control-user" aria-describedby="emailHelp" placeholder="Enter Email Address..." autocomplete="off">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <!-- <div class="form-group has-danger">
                                            <input name="password" type="password" class="form-control form-control-user" placeholder="Password" autocomplete="off">
                                            <div class="invalid-feedback"></div>
                                        </div> -->
                                        <div class="form-group has-danger position-relative">
                                            <input name="password" type="password" class="form-control form-control-user password-field"
                                                placeholder="Password" autocomplete="off">
                                            <span class="  toggle-password position-absolute d-flex align-items-center"
                                                style="top:0; bottom:0; right:16px; cursor:pointer">
                                                <i class="fas fa-eye text-secondary"></i>
                                            </span>
                                            <div class="invalid-feedback"></div>
                                        </div>

                                        <div id="errorMessage" style="display: none;" class="alert text-danger"></div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Login
                                        </button>
                                        <input name="_token" type="hidden" value="{{ csrf_token() }}">
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <!-- <a class="small" href="forgot-password">Forgot Password?</a> -->
                                        <div class="text-center">
                                            <button type="button" id="forgotPasswordBtn" class="small btn btn-link">Forgot Password?</button>
                                        </div>

                                    </div>
                                    <div id="otpSection" style="display:none;">
                                        <input type="text" id="otp" class="form-control" placeholder="Enter OTP">
                                        <button id="verifyOtpBtn" class="btn btn-success mt-2">Verify OTP</button>
                                    </div>

                                    <div id="resetPasswordSection" style="display:none;">

                                        <!-- New Password -->
                                        <div class="position-relative">
                                            <input type="password"
                                                id="new_password"
                                                class="form-control mt-2 password-field pr-5"
                                                placeholder="New Password">

                                            <span class="toggle-password position-absolute d-flex align-items-center"
                                                style="top:0; bottom:0; right:16px; cursor:pointer; z-index:10;">
                                                <i class="fas fa-eye text-secondary"></i>
                                            </span>
                                        </div>

                                        <!-- Confirm New Password -->
                                        <div class="position-relative mt-2">
                                            <input type="password"
                                                id="new_password_confirmation"
                                                class="form-control password-field pr-5"
                                                placeholder="Confirm New Password">

                                            <span class="toggle-password position-absolute d-flex align-items-center"
                                                style="top:0; bottom:0; right:16px; cursor:pointer; z-index:10;">
                                                <i class="fas fa-eye text-secondary"></i>
                                            </span>
                                        </div>

                                        <button id="resetPasswordBtn" class="btn btn-primary mt-3">
                                            Update Password
                                        </button>

                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="/js/app.js"></script>
    <script>
        $('form[name="form-login"]').submit(function(e) {
            e.preventDefault();
            const _this = this;
            const bodyFormData = new FormData(_this);
            $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
            $(_this).find('.is-invalid').removeClass('is-invalid');
            axios({
                method: 'post',
                url: '/ajax/login',
                data: bodyFormData,
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                //handle success
                window.location.href = '/candidates';
                $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            }).catch(function(error) {
                //handle error
                console.log('Catch', error.response.data.message);
                if (error.response.data.errors) {
                    for (const key in error.response.data.errors) {
                        if (error.response.data.errors.hasOwnProperty(key)) {
                            $(_this).find('input[name="' + key + '"]').addClass('is-invalid');
                            $(_this).find('input[name="' + key + '"]').parent().find('.invalid-feedback').html(error.response.data.errors[key][0]);
                        }
                    }
                } else {
                    $(_this).find('#errorMessage').show().html(error.response.data.message);
                }
                $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            });
        });



        $('#forgotPasswordBtn').click(function() {
            // Grab the email from the login form
            const email = $('input[name="email"]').val().trim();

            if (!email) {
                alert('Please enter your email before requesting password reset.');
                return;
            }

            // Disable button while processing
            $(this).prop('disabled', true).text('Sending OTP...');

            // Send POST request to forgetPassword route
            axios.post('/forgot-password', {
                    email: email,
                    _token: $('input[name="_token"]').val() // CSRF token
                })
                .then(function(response) {
                    alert(response.data.message || 'OTP sent.');
                    $('#otpSection').show(); // 👈 show OTP input
                    $('#forgotPasswordBtn').prop('disabled', false).text('Forgot Password?');
                })
                .catch(function(error) {
                    console.log(error.response.data);
                    alert(error.response.data.message || 'Something went wrong.');
                    $('#forgotPasswordBtn').prop('disabled', false).text('Forgot Password?');
                });
        });


        $('#verifyOtpBtn').click(function() {
            const otp = $('#otp').val().trim();

            if (!otp) {
                alert('Please enter OTP');
                return;
            }

            axios.post('/verify-otp', {
                    otp: otp,
                    _token: $('input[name="_token"]').val()
                })
                .then(function(response) {
                    alert(response.data.message || 'OTP verified');
                    $('#otpSection').hide();
                    $('#resetPasswordSection').show(); // 
                })
                .catch(function(error) {
                    alert(error.response.data.error || 'OTP verification failed');
                });
        });



        $('#resetPasswordBtn').click(function() {
            const email = $('input[name="email"]').val().trim();
            const newPassword = $('#new_password').val();
            const confirmPassword = $('#new_password_confirmation').val();

            if (!newPassword || !confirmPassword) {
                alert('Please fill all fields');
                return;
            }

            axios.post('/update-password', {
                    email: email,
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword,
                    _token: $('input[name="_token"]').val()
                })
                .then(function(response) {
                    alert(response.data.message);
                    window.location.href = '/login';
                })
                .catch(function(error) {
                    alert(error.response.data.message || 'Password update failed');
                });
        });



        $(document).on('click', '.toggle-password', function() {
            const input = $(this).siblings('input');
            const icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    </script>

</body>

</html>