<!DOCTYPE html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <title>BombaySalon&Spa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('website/images/favicon.png')}}">

    <!-- Jquery Toast css -->
    <link href="{{asset('panel/assets/libs/jquery-toast/jquery.toast.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Plugins css -->
    <link href="{{asset('panel/assets/libs/flatpickr/flatpickr.min.css')}}"  rel="stylesheet" type="text/css" />
    <!-- Footable css -->
    <link href="{{asset('panel/assets/libs/footable/footable.core.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{asset('panel/assets/css/bootstrap.min.css')}}"  rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/icons.min.css')}}"  rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/app.min.css')}}"  rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/css/fontawesome-all.min.css')}}"  rel="stylesheet" type="text/css" />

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
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    <div class="logo-box">
                        <a href="{{route('Store.Dashboard')}}" class="logo text-center">
                           <span class="logo-lg">
                                <img src="{{asset('panel/assets/images/logo-light.png')}}" alt="" height="60" loading="lazy">
                            </span>
                            <span class="logo-sm">
                                <img src="{{asset('panel/assets/images/logo-light.png')}}" alt="" height="24" loading="lazy">
                            </span>
                        </a>
                    </div>
                </div>
                <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-center">
                    <div id="navigation">
                        <ul class="navigation-menu">
                            
                            <li class="has-submenu">
                                    <a href="{{route('Store.Dashboard')}}">
                                        <i class="fe-airplay"></i>Home <div class="arrow-down"></div>
                                    </a>
                                    
                                </li>

                            <?php $stylist = Session::get('StoreLogin')['role']; ?>
                            <!-------------- Stylist -------------------->
                            @if($stylist == 'Stylist')

                                <li class="has-submenu">
                                    <a href="#">
                                        <i class="fe-airplay"></i>Appointment <div class="arrow-down"></div>
                                    </a>
                                    <ul class="submenu">
                                        <li> <a href="{{route('reservation.index')}}">Appointment</a> </li>
                                    </ul>
                                </li>

                             @elseif($stylist == 'StoreAdmin')

                                <!-------------- Store Admin -------------------->
                                   <?php
                                   $userId = Session::get('StoreLogin')['id'];
                                   $modules = \App\DaxitHelper\helper::cust_modules($userId);
                                   if(count($modules)>0){
                                       $hmenu = json_decode($modules[0]->modules);
                                   ?>
                                    @foreach($hmenu as $hm)
                                    <?php
                                        $hname = \App\DaxitHelper\helper::head_menu($hm);
                                        $smenu = \App\DaxitHelper\helper::sub_menus($hm);
                                    ?>
                                    <li class="has-submenu">
                                        <a href="<?php if(empty($hname[0]->web_url)){?> javascript:void(0); <?php }else{ ?> {{ URL($hname[0]->web_url) }} <?php } ?>">
                                            <i class="fe-airplay"></i> <?php echo $hname[0]->mname; ?> <div class="arrow-down"></div>
                                        </a>
                                        <?php
                                        if(count($smenu)>0){
                                        ?>
                                        <ul class="submenu">
                                            @foreach($smenu as $sm)
                                            <?php
                                                $usub_menu = json_decode($modules[0]->sub_modules);
                                                if(in_array($sm->id,$usub_menu)){

                                            ?>
                                            <li> <a href="{{ URL("/".$sm->web_url) }}">{{ $sm->mname }}</a></li>
                                                <?php } ?>
                                            @endforeach
                                        </ul>
                                        <?php } ?>
                                    </li>
                                    @endforeach
                                    <?php }

                                   ?>
                                  
                                    

                             @endif
                              <li class="has-submenu">
                                        <a href="itms-services://?action=download-manifest&url=http://bombaysalonspa.test/application/signin.plist">
                                            <i class="fa fa-download" aria-hidden="true"></i>SignIn App </div>
                                        </a>
                            </li>


                        </ul>
                        <div class="clearfix"></div>
                    </div>
                
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 text-right">
                    <div id="navigation float-right">
                        <ul class="navigation-menu">

                            <li class="dropdown notification-list">
                                <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <img src="{{asset('uploads/user')}}/{{Session::get('StoreLogin')['image']}}" class="rounded-circle" loading="lazy">
                                    <span class="pro-user-name ml-1">
                                        {{Session::get('StoreLogin')['username']}}<i class="mdi mdi-chevron-down"></i>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                    <!-- item-->
                                    <div class="dropdown-header noti-title">
                                        <h6 class="text-overflow m-0">Welcome !</h6>
                                    </div>

                                    <!-- item-->
                                    <a href="{{route('store.profile')}}" class="dropdown-item notify-item">
                                        <i class="fe-user"></i>
                                        <span>My Account</span>
                                    </a>

                                    <a href="{{ route('store.settings') }}"  class="dropdown-item notify-item">
                                        <i class="fe-settings"></i><span>Settings</span>
                                    </a>

                                    <div class="dropdown-divider"></div>

                                    <!-- item-->
                                    <a href="{{route('store.Logout')}}" class="dropdown-item notify-item">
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
<?php

?>
<!-- End Navigation Bar-->

@yield('content')

<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                Copyright © 2019 - 2019 MSquare Beauty | Develped by <a href="https://www.xirainfotech.com" target="_blank"><img src="https://www.xirainfotech.com/xlogo.png" width="18" alt="" loading="lazy"></a>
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

<!-- Right Sidebar -->
{{--<div class="right-bar">--}}
    {{--<div class="rightbar-title">--}}
        {{--<a href="javascript:void(0);" class="right-bar-toggle float-right">--}}
            {{--<i class="dripicons-cross noti-icon"></i>--}}
        {{--</a>--}}
        {{--<h5 class="m-0 text-white">Settings</h5>--}}
    {{--</div>--}}
    {{--<div class="slimscroll-menu rightbar-content">--}}
        {{--<!-- User box -->--}}
        {{--<div class="user-box">--}}
            {{--<div class="user-img">--}}
                {{--<img src="{{asset('panel/assets/images/users/user-1.jpg')}}" alt="user-img" title="Mat Helme" class="rounded-circle img-fluid" loading="lazy">--}}
                {{--<a href="javascript:void(0);" class="user-edit"><i class="mdi mdi-pencil"></i></a>--}}
            {{--</div>--}}

            {{--<h5><a href="javascript: void(0);">Geneva Kennedy</a> </h5>--}}
            {{--<p class="text-muted mb-0"><small>Admin Head</small></p>--}}
        {{--</div>--}}

        {{--<!-- Settings -->--}}
        {{--<hr class="mt-0" />--}}
        {{--<h5 class="pl-3">Basic Settings</h5>--}}
        {{--<hr class="mb-0" />--}}

        {{--<div class="p-3">--}}
            {{--<div class="checkbox checkbox-primary mb-2">--}}
                {{--<input id="Rcheckbox1" type="checkbox" checked>--}}
                {{--<label for="Rcheckbox1">--}}
                    {{--Notifications--}}
                {{--</label>--}}
            {{--</div>--}}
            {{--<div class="checkbox checkbox-primary mb-2">--}}
                {{--<input id="Rcheckbox2" type="checkbox" checked>--}}
                {{--<label for="Rcheckbox2">--}}
                    {{--API Access--}}
                {{--</label>--}}
            {{--</div>--}}
            {{--<div class="checkbox checkbox-primary mb-2">--}}
                {{--<input id="Rcheckbox3" type="checkbox">--}}
                {{--<label for="Rcheckbox3">--}}
                    {{--Auto Updates--}}
                {{--</label>--}}
            {{--</div>--}}
            {{--<div class="checkbox checkbox-primary mb-2">--}}
                {{--<input id="Rcheckbox4" type="checkbox" checked>--}}
                {{--<label for="Rcheckbox4">--}}
                    {{--Online Status--}}
                {{--</label>--}}
            {{--</div>--}}
            {{--<div class="checkbox checkbox-primary mb-0">--}}
                {{--<input id="Rcheckbox5" type="checkbox" checked>--}}
                {{--<label for="Rcheckbox5">--}}
                    {{--Auto Payout--}}
                {{--</label>--}}
            {{--</div>--}}
        {{--</div>--}}

        {{--<!-- Timeline -->--}}
        {{--<hr class="mt-0" />--}}
        {{--<h5 class="pl-3 pr-3">Messages <span class="float-right badge badge-pill badge-danger">25</span></h5>--}}
        {{--<hr class="mb-0" />--}}
        {{--<div class="p-3">--}}
            {{--<div class="inbox-widget">--}}
                {{--<div class="inbox-item">--}}
                    {{--<div class="inbox-item-img"><img src="{{asset('panel/assets/images/users/user-2.jpg')}}" class="rounded-circle" alt="" loading="lazy"></div>--}}
                    {{--<p class="inbox-item-author"><a href="javascript: void(0);" class="text-dark">Tomaslau</a></p>--}}
                    {{--<p class="inbox-item-text">I've finished it! See you so...</p>--}}
                {{--</div>--}}
                {{--<div class="inbox-item">--}}
                    {{--<div class="inbox-item-img"><img src="{{asset('panel/assets/images/users/user-3.jpg')}}'" class="rounded-circle" alt="" loading="lazy"></div>--}}
                    {{--<p class="inbox-item-author"><a href="javascript: void(0);" class="text-dark">Stillnotdavid</a></p>--}}
                    {{--<p class="inbox-item-text">This theme is awesome!</p>--}}
                {{--</div>--}}
                {{--<div class="inbox-item">--}}
                    {{--<div class="inbox-item-img"><img src="{{asset('panel/assets/images/users/user-4.jpg')}}" class="rounded-circle" alt="" loading="lazy"></div>--}}
                    {{--<p class="inbox-item-author"><a href="javascript: void(0);" class="text-dark">Kurafire</a></p>--}}
                    {{--<p class="inbox-item-text">Nice to meet you</p>--}}
                {{--</div>--}}

                {{--<div class="inbox-item">--}}
                    {{--<div class="inbox-item-img"><img src="{{asset('panel/assets/images/users/user-5.jpg')}}" class="rounded-circle" alt="" loading="lazy"></div>--}}
                    {{--<p class="inbox-item-author"><a href="javascript: void(0);" class="text-dark">Shahedk</a></p>--}}
                    {{--<p class="inbox-item-text">Hey! there I'm available...</p>--}}
                {{--</div>--}}
                {{--<div class="inbox-item">--}}
                    {{--<div class="inbox-item-img"><img src="{{asset('panel/assets/images/users/user-6.jpg')}}" class="rounded-circle" alt="" loading="lazy"></div>--}}
                    {{--<p class="inbox-item-author"><a href="javascript: void(0);" class="text-dark">Adhamdannaway</a></p>--}}
                    {{--<p class="inbox-item-text">This theme is awesome!</p>--}}
                {{--</div>--}}
            {{--</div> <!-- end inbox-widget -->--}}
        {{--</div> <!-- end .p-3-->--}}

    {{--</div> <!-- end slimscroll-menu-->--}}
{{--</div>--}}
<!-- /Right-bar -->

<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>
<!-- Vendor js -->
<script src="{{asset('panel/assets/js/vendor.min.js')}}"></script>
<!-- Tost-->
<script src="{{asset('panel/assets/libs/jquery-toast/jquery.toast.min.js')}}"></script>
<!-- toastr init js-->
<script src="{{asset('panel/assets/js/pages/toastr.init.js')}}"></script>
<!-- Footable js -->
<script src="{{asset('panel/assets/libs/footable/footable.all.min.js')}}"></script>
<!-- Init js -->
<script src="{{asset('panel/assets/js/pages/foo-tables.init.js')}}"></script>

@yield('scriptsection')
<!-- App js-->
<script src="{{asset('panel/assets/js/app.min.js')}}"></script>

</body>
</html>
