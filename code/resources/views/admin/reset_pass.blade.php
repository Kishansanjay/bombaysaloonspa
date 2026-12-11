
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from coderthemes.com/ubold/layouts/light-horizontal/pages-recoverpw.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 02 May 2019 07:24:12 GMT -->
<head>
    <meta charset="utf-8" />
    <title>Meachant Square</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('website/images/favicon.png')}}">

    <!-- App css -->
    <link href="{{ asset('panel/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

</head>

<body class="authentication-bg authentication-bg-pattern">

<div class="account-pages mt-5 mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card bg-pattern">

                    <div class="card-body p-4">

                        <div class="text-center w-75 m-auto">
                            <a href="{{ route('Login') }}">
                                <span><img src="{{asset('panel/assets/images/logoms.png')}}" alt="" height="100%"></span>
                            </a>
                            <p class="text-muted mb-4 mt-3">Enter Your New Password To use Admin panel</p>
                        </div>

                        <form name="CHANGEPASSFORM" id="CHANGEPASSFORM" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="emailaddress">Password</label>
                                <input class="form-control" type="password" id="password" required="" placeholder="Enter Password">
                            </div>
                            <div class="form-group mb-3">
                                <label for="emailaddress">Confirm Password</label>
                                <input class="form-control" type="password" id="conf_pass" required="" placeholder="Enter Confirm Password">
                            </div>

                            <div class="form-group mb-0 text-center">
                                <button class="btn btn-primary btn-block" type="submit"> Reset Password </button>
                            </div>

                        </form>

                    </div> <!-- end card-body -->
                </div>
                <!-- end card -->

                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <p class="text-white-50">Back to <a href="{{ route('Login') }}" class="text-white ml-1"><b>Log in</b></a></p>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->
</div>
<!-- end page -->


<footer class="footer footer-alt">
    Msquare by <a href="https://www.xirainfotech.com" target="_blank" class="text-white-50">Xira </a> &copy; 2014 - 2019
</footer>

<!-- Vendor js -->
<script src="{{ asset('panel/assets/js/vendor.min.js') }}"></script>

!-- Tost-->
<script src="{{asset('panel/assets/libs/jquery-toast/jquery.toast.min.js')}}"></script>

<!-- toastr init js-->
<script src="{{asset('panel/assets/js/pages/toastr.init.js')}}"></script>

<!-- App js -->
<script src="{{asset('panel/assets/js/app.min.js')}}"></script>
<script>
    $("#email").focus();
    $("#FORGOTPASSFORM").on('submit',function(e){
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url : '{{route('Login.Check')}}',
                type : 'post',
                data : new FormData(this),
                contentType : false,
                cache : false,
                processData : false,
                success : function (data) {
                    if(data['status']){
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        setTimeout(function(e){
                            window.location.href = '{{route('Dashboard')}}';
                        },1000);
                    }else{
                        if(data['statusCode']=='101'){
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                            $("#emailaddress").focus();
                        }else if(data['statusCode']=='102'){
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        }
                    }
                }
            });
        }
    });
</script>
</body>

<!-- Mirrored from coderthemes.com/ubold/layouts/light-horizontal/pages-recoverpw.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 02 May 2019 07:24:12 GMT -->
</html>