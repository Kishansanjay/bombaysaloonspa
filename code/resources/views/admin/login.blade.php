<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Bombay Salon &amp; Spa — Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="robots" content="noindex, nofollow" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('website/images/favicon.png') }}">

    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Jquery Toast css -->
    <link href="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{ asset('panel/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="authentication-bg authentication-bg-pattern">

    <div class="account-pages">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5 ">
                    <div class="card bg-pattern">
                        <div class="card-body p-4 p-sm-5">

                            <div class="text-center mb-4">
                                <a href="{{ route('Login') }}" class="d-inline-block mb-3">
                                    <img src="{{ asset('panel/assets/images/logoms.png') }}" alt="Bombay Salon & Spa"
                                        style="max-height: 64px; width: auto;" loading="lazy">
                                </a>
                                <h4 class="mb-1 font-weight-bold">Welcome Back</h4>
                                <p class="text-muted mb-0" style="font-size: 13.5px;">
                                    Sign in to access the Bombay Salon &amp; Spa admin panel.
                                </p>
                            </div>

                            <form id="LOGINFORM">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="emailaddress" class="font-weight-medium">Username</label>
                                    <input class="form-control" type="text" id="emailaddress" name="emailaddress"
                                        placeholder="Enter your username or email" required>
                                </div>

                                <div class="form-group mb-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label for="password" class="font-weight-medium mb-1">Password</label>
                                        <a href="{{ URL('/admin/forgotPassword') }}" class="text-muted"
                                            style="font-size: 12.5px;">
                                            Forgot password?
                                        </a>
                                    </div>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="password" name="password"
                                            placeholder="Enter your password" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-light border toggle-password" type="button"
                                                toggle="#password" aria-label="Toggle password visibility">
                                                <i class="fa fa-fw fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0 text-center">
                                    <button class="btn btn-primary btn-block py-2" type="submit" id="btnSub">
                                        Log In
                                    </button>
                                    <button class="btn btn-primary btn-block py-2" type="button" style="display:none;"
                                        id="btnSub2" disabled>
                                        <i class="fa fa-spinner fa-spin mr-1"></i> Logging you in...
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer footer-alt">
        Bombay Salon &amp; Spa &mdash; Developed by
        <a href="https://www.xirainfotech.com" target="_blank" rel="noopener noreferrer" class="text-white-50">Xira</a>
        &copy; 2014 - {{ date('Y') }}
    </footer>

    <!-- Vendor js -->
    <script src="{{ asset('panel/assets/js/vendor.min.js') }}"></script>
    <!-- Toast -->
    <script src="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.js') }}"></script>
    <!-- Toastr init js -->
    <script src="{{ asset('panel/assets/js/pages/toastr.init.js') }}"></script>
    <!-- App js -->
    <script src="{{ asset('panel/assets/js/app.min.js') }}"></script>

    <script>
        $("#emailaddress").focus();

        $("#LOGINFORM").on('submit', function(e) {
            if (!e.isDefaultPrevented()) {
                $("#btnSub").hide();
                $("#btnSub2").show();
                e.preventDefault();
                $.ajax({
                    url: '{{ route('Login.Check') }}',
                    type: 'post',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        if (data['status']) {
                            $.NotificationApp.send("Congratulation !", data.message, "top-right",
                                "#3b98b5", "success");
                            setTimeout(function() {
                                window.location.href = '{{ route('Dashboard') }}';
                            }, 900);
                        } else {
                            if (data['statusCode'] == '101') {
                                $.NotificationApp.send("Warning !", data.message, "top-right",
                                    "#3b98b5", "warning");
                                $("#emailaddress").focus();
                            } else if (data['statusCode'] == '102') {
                                $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                                    "error");
                            }
                            $("#btnSub").show();
                            $("#btnSub2").hide();
                        }
                    },
                    error: function() {
                        $.NotificationApp.send("Error !", 'Unable to sign in. Please try again.',
                            "top-right", "#3b98b5", "error");
                        $("#btnSub").show();
                        $("#btnSub2").hide();
                    }
                });
            }
        });

        $(".toggle-password").on("click", function() {
            var icon = $(this).find("i");
            icon.toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            input.attr("type", input.attr("type") === "password" ? "text" : "password");
        });
    </script>
</body>

</html>
