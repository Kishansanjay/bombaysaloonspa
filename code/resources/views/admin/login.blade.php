<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <title>Bombay Salon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('website/images/favicon.png')}}">

    <!-- Jquery Toast css -->
    <link href="{{asset('panel/assets/libs/jquery-toast/jquery.toast.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{asset('panel/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <meta name='robots' content='noindex, nofollow' />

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
                            <p class="text-muted mb-2 mt-2">Enter your username and password to access admin panel.</p>
                        </div>

                        <form id="LOGINFORM">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="emailaddress">Username </label>
                                <input class="form-control" type="text" id="emailaddress" name="emailaddress" placeholder="Enter your username/email">
                            </div>

                            <div class="form-group mb-3">
                                <label for="password">Password</label>
                                <input class="form-control" type="password" id="password" name="password" placeholder="Enter your password">
                                <span toggle="#password" style=" cursor: pointer; float: right; right: 42px; margin-left: 0px;    margin-top: -24px; position: absolute; z-index: 2;" class="fa fa-fw fa-eye  toggle-password"></span>
                            </div>

                            {{--<div class="form-group mb-3">--}}
                                {{--<div class="custom-control custom-checkbox">--}}
                                    {{--<input type="checkbox" class="custom-control-input" id="checkbox-signin" checked name="remember">--}}
                                    {{--<label class="custom-control-label" for="checkbox-signin">Remember me</label>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                            <div class="form-group mb-0 text-center">
                                <button class="btn btn-primary btn-block" type="submit" id="btnSub"> Log In </button>
                                <button class="btn btn-primary btn-block" type="button" style="display:none;" id="btnSub2" disabled>
                                    <i class="fa fa-spinner fa-spin"></i>
                                    Logged You in..Please Wait....
                                </button>
                            </div>

                        </form>

                        {{--<div class="text-center">--}}
                            {{--<h5 class="mt-3 text-muted">Sign in with</h5>--}}
                            {{--<ul class="social-list list-inline mt-3 mb-0">--}}
                                {{--<li class="list-inline-item">--}}
                                    {{--<a href="javascript: void(0);" class="social-list-item border-primary text-primary"><i class="mdi mdi-facebook"></i></a>--}}
                                {{--</li>--}}
                                {{--<li class="list-inline-item">--}}
                                    {{--<a href="javascript: void(0);" class="social-list-item border-danger text-danger"><i class="mdi mdi-google"></i></a>--}}
                                {{--</li>--}}
                                {{--<li class="list-inline-item">--}}
                                    {{--<a href="javascript: void(0);" class="social-list-item border-info text-info"><i class="mdi mdi-twitter"></i></a>--}}
                                {{--</li>--}}
                                {{--<li class="list-inline-item">--}}
                                    {{--<a href="javascript: void(0);" class="social-list-item border-secondary text-secondary"><i class="mdi mdi-github-circle"></i></a>--}}
                                {{--</li>--}}
                            {{--</ul>--}}
                        {{--</div>--}}

                    </div> <!-- end card-body -->
                </div>
                <!-- end card -->

                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <p> <a href="{{ URL('/admin/forgotPassword')}}" class="text-white-50 ml-1">Forgot your password?</a></p>
                           {{--<p class="text-white-50">Don't have an account? <a href="pages-register.html" class="text-white ml-1"><b>Sign Up</b></a></p>--}}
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
    Bombay Salon by <a href="https://www.xirainfotech.com" target="_blank" class="text-white-50">Xira </a> &copy; 2014 - 2019
</footer>

<!-- Vendor js -->
<script src="{{asset('panel/assets/js/vendor.min.js')}}"></script>

<!-- Tost-->
<script src="{{asset('panel/assets/libs/jquery-toast/jquery.toast.min.js')}}"></script>

<!-- toastr init js-->
<script src="{{asset('panel/assets/js/pages/toastr.init.js')}}"></script>

<!-- App js -->
<script src="{{asset('panel/assets/js/app.min.js')}}"></script>

<script>
    $("#emailaddress").focus();
    $("#LOGINFORM").on('submit',function(e){
        if(e.isDefaultPrevented()){
        }else{
            $("#btnSub").hide();
            $("#btnSub2").show();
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
                        setTimeout(function(e){
                           $("#btnSub").show();
                           $("#btnSub2").hide();
                        });
                    }
                },
                error : function(xhr){
                    if(xhr.status==500){
                        $.NotificationApp.send("Error !", 'Internal Server Error! Please Try Again.', "top-right", "#3b98b5", "error");
                        $("#btnSub").show();
                        $("#btnSub2").hide();
                    }
                }
            });
        }
    });
    
     $(".toggle-password").click(function() {

                    $(this).toggleClass("fa-eye fa-eye-slash");
                    var input = $($(this).attr("toggle"));
                    if (input.attr("type") == "password") {
                        input.attr("type", "text");
                    } else {
                        input.attr("type", "password");
                    }
                });


</script>

</body>

</html>
