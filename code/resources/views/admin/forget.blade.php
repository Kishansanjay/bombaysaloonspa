<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>Haikawa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('panel/assets/images/favicon.ico')}}">

    <!-- App css -->
    <link href="{{asset('panel/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />

</head>

<body class="authentication-bg authentication-bg-pattern">

<div class="account-pages mt-5 mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card bg-pattern">



                    <div class="card-body">
                        <div class="text-center w-75 m-auto p-2">
                            <a href="{{route('Dashboard')}}">
                                <span><img src="{{asset('panel/assets/images/logo-dark.png')}}" alt="" height="100%"></span>
                            </a>
                            <h4 class="text-muted mb-1 mt-2">Reset password</h4>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Send Password Reset Link') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <!-- end card -->

                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <p class="text-white-50">Back to <a href="{{route('Login')}}" class="text-white ml-1"><b>Log in</b></a></p>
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
    Haikawa by <a href="https://www.xirainfotech.com" target="_blank" class="text-white-50">Xira </a> &copy; 2014 - 2019
</footer>

<!-- Vendor js -->
<script src="{{asset('panel/assets/js/vendor.min.js')}}"></script>

<!-- App js -->
<script src="{{asset('panel/assets/js/app.min.js')}}"></script>

<script>
    $("#emailaddress").focus();
    $("#SUBMITFORM").on('submit',function(e){
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url : '{{route('password.email')}}',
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

</html>
