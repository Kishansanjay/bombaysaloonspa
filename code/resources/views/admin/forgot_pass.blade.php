<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Bombay Salon &amp; Spa — Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="robots" content="noindex, nofollow" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('website/images/favicon.png') }}">

    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Toast css -->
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
                <div class="col-md-8 col-lg-5 col-xl-4">
                    <div class="card bg-pattern">
                        <div class="card-body p-4 p-sm-5">

                            <div class="text-center mb-4">
                                <a href="{{ route('Login') }}" class="d-inline-block mb-3">
                                    <img src="{{ asset('panel/assets/images/logoms.png') }}" alt="Bombay Salon & Spa" style="max-height: 64px; width: auto;" loading="lazy">
                                </a>
                                <h4 class="mb-1 font-weight-bold">Reset Password</h4>
                                <p class="text-muted mb-0" style="font-size: 13.5px;">
                                    Enter your email address and we'll send instructions to reset your password.
                                </p>
                            </div>

                            <form name="FORGOTPASSFORM" id="FORGOTPASSFORM" method="post">
                                @csrf
                                <div class="form-group mb-4">
                                    <label for="email" class="font-weight-medium">Email Address</label>
                                    <input class="form-control" type="email" id="email" name="email" required
                                        placeholder="Enter your email address">
                                </div>

                                <div class="form-group mb-0 text-center">
                                    <button class="btn btn-primary btn-block py-2" type="submit" id="btnReset">
                                        Reset Password
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <p class="text-white-50">
                                Back to <a href="{{ route('Login') }}" class="text-white ml-1 font-weight-semibold">Log in</a>
                            </p>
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
        $("#email").focus();
        $("#FORGOTPASSFORM").on('submit', function (e) {
            if (!e.isDefaultPrevented()) {
                e.preventDefault();
                var $btn = $("#btnReset").prop('disabled', true);
                $.ajax({
                    url: '{{ route('reset_Pass') }}',
                    type: 'post',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        if (data['status']) {
                            $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                            setTimeout(function () {
                                window.location.href = '{{ route('Dashboard') }}';
                            }, 1000);
                        } else {
                            if (data['statusCode'] == '101') {
                                $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                                $("#email").focus();
                            } else if (data['statusCode'] == '102') {
                                $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                            }
                            $btn.prop('disabled', false);
                        }
                    },
                    error: function () {
                        $.NotificationApp.send("Error !", "Internal Server Error. Please try again.", "top-right", "#3b98b5", "error");
                        $btn.prop('disabled', false);
                    }
                });
            }
        });
    </script>
</body>

</html>
