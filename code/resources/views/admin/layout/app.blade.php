<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <title>BombaySalon&Spa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('website/images/favicon.png') }}">
    <!-- Jquery Toast css -->
    <link href="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="{{ asset('panel/assets/libs/flatpickr/flatpickr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Footable css -->
    <link href="{{ asset('panel/assets/libs/footable/footable.core.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App css -->
    <link href="{{ asset('panel/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/fontawesome-all.min.css') }}" rel="stylesheet" type="text/css" />
    <meta name='robots' content='noindex, nofollow' />
    @yield('stylesheetsection')

</head>

<body>
    <header id="topnav">
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-0">
                <li class="dropdown notification-list">
                    <a class="navbar-toggle nav-link">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                        <div class="logo-box">
                            <a href="{{ route('Dashboard') }}" class="logo text-center">
                                <span class="logo-lg">
                                    <img src="{{ asset('panel/assets/images/logo-light.png') }}" alt="" height="60">
                                </span>
                                <span class="logo-sm">
                                    <img src="{{ asset('panel/assets/images/logo-light.png') }}" alt="" height="24">
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9 ">
                        <div id="navigation">
                            <ul class="navigation-menu">

                                <li class="has-submenu">
                                    <a href="{{ route('Dashboard') }}">
                                        <i class="fa fa-home" aria-hidden="true"></i>
                                        <div class=""></div>
                                    </a>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">
                                        Master <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('stores.index') }}">Stores</a></li>
                                        <li> <a href="{{ route('blog.index') }}">Blog</a></li>

                                        <li> <a href="{{ route('offers.index') }}">Offers</a></li>
                                        <li> <a href="{{ route('contact.index') }}">Contact Us</a></li>
                                        <li> <a href="{{ route('reward.index') }}">Reward List</a></li>
                                        <li> <a href="{{ route('gallery.index') }}">Gallery</a></li>
                                        <li> <a href="{{ route('subscribe.index') }}">Subscribers</a></li>
                                        <li> <a href="{{ route('coupon.index') }}">Coupon</a></li>
                                        <li> <a href="{{ route('intro.index') }}">Video</a></li>
                                        <li> <a href="{{ route('review.index') }}">Review</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">
                                        Vacancy <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('appointment.Vacancy') }}">Create Vacancy</a></li>
                                        <li> <a href="{{ route('career.index') }}">Career</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">
                                        Employee <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('userlogin.index') }}">Store Admin</a></li>
                                        <li> <a href="{{ route('stylist.index') }}">Stylist</a></li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">
                                        Category <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('maincategory.index') }}">Main Category</a> </li>
                                        <li><a href="{{ route('service.index') }}">Services</a></li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">
                                        Reservation <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('appointment.index') }}">Appointment</a> </li>
                                        <li> <a href="{{ route('admin.consentFormLists') }}">Consent Forms</a> </li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">
                                        <i class="fe-airplay"></i>Sign In <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('today.signinlist') }}">Today</a> </li>
                                        <li> <a href="{{ route('signin.index') }}">All List</a> </li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">
                                        Wallet <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{ route('wallet.index') }}">Wallet</a> </li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a
                                        href="itms-services://?action=download-manifest&url=https://bombaysalonspa.com/application/signin.plist">
                                        <i class="fa fa-download" aria-hidden="true"></i>SignIn App
                        </div>
                        </a>


                        </li>

                        <!--<li class="has-submenu">
                                <a href="#">
                                    <i class="fe-layers"></i>Product<div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    {{-- <li><a href="{{route('coupon.index')}}">Apply Coupon</a></li> --}}
                                    {{-- <li> <a href="{{route('ledger.index')}}">Ledger</a> </li> --}}
                                </ul>
                            </li>-->


                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <!--</div>-->

                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 ">
                        <div id="navigation float-right">
                            <ul class="navigation-menu">

                                <li class="dropdown notification-list">
                                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect"
                                        data-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                        aria-expanded="false" style="margin-left: -66px;">
                                        <img src="{{ asset('uploads/user') }}/{{ Auth::user()->image }}" alt=""
                                            class="rounded-circle">
                                        <span class="pro-user-name ml-1" style="color: #fff;">
                                            @if (!is_null($user = Auth::user()))
                                                {{ Auth::user()->name }} @endif <i class="mdi mdi-chevron-down"></i>
                                        </span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                        <!-- item-->
                                        <div class="dropdown-header noti-title">
                                            <h6 class="text-overflow m-0">Welcome !</h6>
                                        </div>

                                        <!-- item-->
                                        <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                                            <i class="fe-user"></i>
                                            <span>My Account</span>
                                        </a>

                                        <!-- item-->
                                        <a href="javascript:void(0);"
                                            onclick="window.location.href='{{ route('settings') }}'"
                                            class="dropdown-item notify-item">
                                            <i class="fe-lock"></i>
                                            <span>Password</span>
                                        </a>

                                        <!-- item-->
                                        <!--<a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="fe-lock"></i>
                                        <span>Lock Screen</span>
                                    </a>-->

                                        <div class="dropdown-divider"></div>

                                        <!-- item-->
                                        <a href="{{ route('Logout') }}" class="dropdown-item notify-item">
                                            <i class="fe-log-out"></i>
                                            <span>Logout</span>
                                        </a>

                                    </div>
                                </li>

                            </ul>
                            <!-- End navigation menu -->

                            <div class="clearfix"></div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </header>
    <!-- End Navigation Bar-->

    @yield('content')

    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 text-center" >
                    Copyright © 2019 - 2019 Bombay Salon | Develped by <a href="https://www.xirainfotech.com"
                        target="_blank"><img src="https://www.xirainfotech.com/xlogo.png" width="18" alt=""></a>
                </div>
                <!--<div class="col-md-6">
                <div class="text-md-right footer-links d-none d-sm-block">
                    <a href="javascript:void(0);">About Us</a>
                    <a href="javascript:void(0);">Help</a>
                    <a href="javascript:void(0);">Contact Us</a>
                </div>
            </div> -->
            </div>
        </div>
    </footer>
    <!-- end Footer -->


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>
    <!-- Vendor js -->
    <script src="{{ asset('panel/assets/js/vendor.min.js') }}"></script>
    <!-- Tost-->
    <script src="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.js') }}"></script>
    <!-- toastr init js-->
    <script src="{{ asset('panel/assets/js/pages/toastr.init.js') }}"></script>
    <!-- Footable js -->
    <script src="{{ asset('panel/assets/libs/footable/footable.all.min.js') }}"></script>
    <!-- Init js -->
    <script src="{{ asset('panel/assets/js/pages/foo-tables.init.js') }}"></script>

    @yield('scriptsection')
    <!-- App js-->
    <script src="{{ asset('panel/assets/js/app.min.js') }}"></script>



</body>

</html>
