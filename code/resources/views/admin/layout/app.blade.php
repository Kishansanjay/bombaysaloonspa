<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Bombay Salon &amp; Spa — Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="robots" content="noindex, nofollow" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('website/images/favicon.png') }}">

    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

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

    @yield('stylesheetsection')
</head>

<body>
    <!-- Navigation Bar -->
    <header id="topnav">
        <div class="navbar-custom">
            <div class="container-fluid">
                <div class="modern-nav-shell">

                    <!-- Brand Logo -->
                    <div class="logo-box">
                        <a href="{{ route('Dashboard') }}" class="logo">
                            <span class="logo-lg">
                                <img src="{{ asset('panel/assets/images/logo-light.png') }}" alt="Bombay Salon & Spa" loading="lazy">
                            </span>
                            <span class="logo-sm">
                                <img src="{{ asset('panel/assets/images/logo-light.png') }}" alt="Bombay Salon & Spa" loading="lazy">
                            </span>
                        </a>
                    </div>

                    <!-- Primary Navigation -->
                    <div id="navigation">
                        <ul class="navigation-menu">
                            <li class="has-submenu">
                                <a href="{{ route('Dashboard') }}" title="Dashboard">
                                    <i class="fe-home" aria-hidden="true"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-grid" aria-hidden="true"></i>
                                    <span>Master</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('stores.index') }}">Stores</a></li>
                                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                                    <li><a href="{{ route('offers.index') }}">Offers</a></li>
                                    <li><a href="{{ route('contact.index') }}">Contact Us</a></li>
                                    <li><a href="{{ route('reward.index') }}">Reward List</a></li>
                                    <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                                    <li><a href="{{ route('subscribe.index') }}">Subscribers</a></li>
                                    <li><a href="{{ route('coupon.index') }}">Coupon</a></li>
                                    <li><a href="{{ route('intro.index') }}">Video</a></li>
                                    <li><a href="{{ route('review.index') }}">Review</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-briefcase" aria-hidden="true"></i>
                                    <span>Vacancy</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('appointment.Vacancy') }}">Create Vacancy</a></li>
                                    <li><a href="{{ route('career.index') }}">Career</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-users" aria-hidden="true"></i>
                                    <span>Employee</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('userlogin.index') }}">Store Admin</a></li>
                                    <li><a href="{{ route('stylist.index') }}">Stylist</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-layers" aria-hidden="true"></i>
                                    <span>Category</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('maincategory.index') }}">Main Category</a></li>
                                    <li><a href="{{ route('service.index') }}">Services</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-calendar" aria-hidden="true"></i>
                                    <span>Reservation</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('appointment.index') }}">Appointment</a></li>
                                    <li><a href="{{ route('admin.consentFormLists') }}">Consent Forms</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-airplay" aria-hidden="true"></i>
                                    <span>Sign In</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('today.signinlist') }}">Today</a></li>
                                    <li><a href="{{ route('signin.index') }}">All List</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="#">
                                    <i class="fe-credit-card" aria-hidden="true"></i>
                                    <span>Wallet</span>
                                    <div class="arrow-down"></div>
                                </a>
                                <ul class="submenu">
                                    <li><a href="{{ route('wallet.index') }}">Wallet</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu">
                                <a href="itms-services://?action=download-manifest&url=http://bombaysalonspa.test/application/signin.plist">
                                    <i class="fe-download" aria-hidden="true"></i>
                                    <span>SignIn App</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Right Actions: Profile + Mobile Menu Toggle -->
                    <div class="nav-right-actions">
                        <div class="dropdown notification-list">
                            @php
                                $authUser = Auth::user();
                                $avatarUrl = ($authUser && !empty($authUser->image))
                                    ? asset('uploads/user/' . $authUser->image)
                                    : asset('panel/assets/images/profile-pic.jpg');
                            @endphp
                            <a class="nav-link dropdown-toggle nav-user nav-user-pill mr-0 waves-effect"
                                data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                                aria-expanded="false">
                                <img src="{{ $avatarUrl }}" alt="{{ $authUser ? $authUser->name : 'Admin' }}" class="rounded-circle" loading="lazy">
                                <span class="nav-user-meta">
                                    <span class="nav-user-name">{{ $authUser ? $authUser->name : 'Admin' }}</span>
                                    <span class="nav-user-role">Administrator</span>
                                </span>
                                <i class="mdi mdi-chevron-down ml-1 text-white-50"></i>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <div class="dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Account</h6>
                                </div>

                                <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                                    <i class="fe-user"></i>
                                    <span>My Account</span>
                                </a>

                                <a href="{{ route('settings') }}" class="dropdown-item notify-item">
                                    <i class="fe-lock"></i>
                                    <span>Password</span>
                                </a>

                                <div class="dropdown-divider my-1"></div>

                                <a href="{{ route('Logout') }}" class="dropdown-item notify-item text-danger">
                                    <i class="fe-log-out"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>

                        <a class="navbar-toggle nav-link" aria-label="Toggle navigation">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </header>
    <!-- End Navigation Bar -->

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-12 text-center">
                    <span>Copyright &copy; 2019 - {{ date('Y') }} <strong>Bombay Salon &amp; Spa</strong>.</span>
                    <span class="ml-1">Developed by</span>
                    <a href="https://www.xirainfotech.com" target="_blank" rel="noopener noreferrer" title="Xira Infotech">
                        <img src="https://www.xirainfotech.com/xlogo.png" width="18" alt="Xira Infotech" loading="lazy">
                    </a>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Right bar overlay -->
    <div class="rightbar-overlay"></div>

    <!-- Vendor js -->
    <script src="{{ asset('panel/assets/js/vendor.min.js') }}"></script>
    <!-- Toast -->
    <script src="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.js') }}"></script>
    <!-- Toastr init js -->
    <script src="{{ asset('panel/assets/js/pages/toastr.init.js') }}"></script>
    <!-- Footable js -->
    <script src="{{ asset('panel/assets/libs/footable/footable.all.min.js') }}"></script>
    <!-- Init js -->
    <script src="{{ asset('panel/assets/js/pages/foo-tables.init.js') }}"></script>

    @yield('scriptsection')

    <!-- App js -->
    <script src="{{ asset('panel/assets/js/app.min.js') }}"></script>
</body>

</html>
