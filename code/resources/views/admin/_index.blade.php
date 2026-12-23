@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <!--<div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <form class="form-inline">
                                <div class="form-group">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control border-white" id="dash-daterange">
                                        <div class="input-group-append">
                                                <span class="input-group-text bg-blue border-blue text-white">
                                                    <i class="mdi mdi-calendar-range font-13"></i>
                                                </span>
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript: void(0);" class="btn btn-blue btn-sm ml-2">
                                    <i class="mdi mdi-autorenew"></i>
                                </a>
                                <a href="javascript: void(0);" class="btn btn-blue btn-sm ml-1">
                                    <i class="mdi mdi-filter-variant"></i>
                                </a>
                            </form>
                        </div>
                        <h4 class="page-title">Dashboard</h4>
                    </div>
                </div>-->
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-info border-info border">
                                    <i class="fe-user font-22 avatar-title text-info"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                           <?php $totCust = \App\Helper\helper::tot_cust(); echo $totCust; ?>
                                        </span></h3>
                                    <p class="text-muted mb-1 text-truncate">Total Customers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                    <i class="fe- font-22 avatar-title text-warning"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                            <?php $totProd = \App\Helper\helper::tot_Products(); echo $totProd; ?>
                                        </span></h3>
                                    <p class="text-muted mb-1 text-truncate">Total Products</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                    <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                            <?php $totPen = \App\Helper\helper::pending_order(); echo $totPen; ?>
                                        </span></h3>
                                    <p class="text-muted mb-1 text-truncate">Pending Orders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                    <i class="fe-briefcase font-22 avatar-title text-success"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                            <?php $totCom = \App\Helper\helper::completed_order(); echo $totCom; ?>
                                        </span></h3>
                                    <p class="text-muted mb-1 text-truncate">Completed Orders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <!-- end row-->


            <div class="row">
                <div class="col-12">
                    <div class="card-box">
                        <h4 class="header-title">Website Orders</h4>
                        <p class="sub-header">
                            You Can See Website Orders From Here.
                        </p>
                        <div class="mb-2">
                            <div class="row">
                                <div class="col-12 text-sm-center form-inline">
                                    <div class="form-group mr-2">
                                        <!--<select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                            <option value="">Show all</option>
                                            <option value="active">Active</option>
                                            <option value="disabled">Disabled</option>
                                        </select>-->
                                    </div>
                                    <div class="form-group">
                                        <!--<input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">-->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="" class="table table-bordered toggle-circle mb-0" data-page-size="7">
                                <thead>
                                <tr>
                                    <th>ORDER NUMBER</th>
                                    <th>ORDER DATE</th>
                                    <th>CUSTOMER</th>
                                    <th>DELIVERY ADDRESS</th>
                                    <th>PRODUCTS</th>
                                    <th>ORDER AMOUNT</th>
                                    <th>ORDER FROM</th>
                                    <th align="center">#</th>
                                </tr>
                                </thead>
                                <tbody id="LoadOrder">
                                    <img src="{{ asset('panel/assets/images/order_loader.png') }}" id="loadimg" loading="lazy" />
                                </tbody>
                            </table>
                        </div> <!-- end .table-responsive-->
                    </div> <!-- end card-box -->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card-box" id="UserNewReg">

                    </div> <!-- end card-box -->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

            {{--<div class="row">--}}
                {{--<div class="col-xl-4">--}}
                    {{--<div class="card-box">--}}
                        {{--<h4 class="header-title mb-3">Total Revenue</h4>--}}

                        {{--<div class="widget-chart text-center" dir="ltr">--}}
                            {{--<input data-plugin="knob" data-width="160" data-height="160" data-linecap=round data-fgColor="#f1556c" value="60" data-skin="tron" data-angleOffset="180" data-readOnly=true data-thickness=".12"/>--}}
                            {{--<h5 class="text-muted mt-3">Total sales made today</h5>--}}
                            {{--<h2>$178</h2>--}}

                            {{--<p class="text-muted w-75 mx-auto sp-line-2">Traditional heading elements are designed to work best in the meat of your page content.</p>--}}

                            {{--<div class="row mt-3">--}}
                                {{--<div class="col-4">--}}
                                    {{--<p class="text-muted font-15 mb-1 text-truncate">Target</p>--}}
                                    {{--<h4><i class="fe-arrow-down text-danger mr-1"></i>$7.8k</h4>--}}
                                {{--</div>--}}
                                {{--<div class="col-4">--}}
                                    {{--<p class="text-muted font-15 mb-1 text-truncate">Last week</p>--}}
                                    {{--<h4><i class="fe-arrow-up text-success mr-1"></i>$1.4k</h4>--}}
                                {{--</div>--}}
                                {{--<div class="col-4">--}}
                                    {{--<p class="text-muted font-15 mb-1 text-truncate">Last Month</p>--}}
                                    {{--<h4><i class="fe-arrow-down text-danger mr-1"></i>$15k</h4>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                        {{--</div>--}}
                    {{--</div> <!-- end card-box -->--}}
                {{--</div> <!-- end col-->--}}

                {{--<div class="col-xl-8">--}}
                    {{--<div class="card-box">--}}
                        {{--<h4 class="header-title mb-3">Sales Analytics</h4>--}}

                        {{--<div id="sales-analytics" class="flot-chart mt-4 pt-1" style="height: 375px;"></div>--}}
                    {{--</div> <!-- end card-box -->--}}
                {{--</div> <!-- end col-->--}}
            {{--</div>--}}
            {{--<!-- end row -->--}}

        </div> <!-- end container -->
    </div>
@endsection

@section('stylesheetsection')
        <style>
            .card-box{
                min-height: unset !important;
            }
        </style>
@endsection

@section('scriptsection')
    <!-- Plugins js-->
    <script src="{{asset('panel/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/jquery-knob/jquery.knob.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/jquery-sparkline/jquery.sparkline.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.resize.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.time.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.tooltip.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.selection.js')}}"></script>
    <script src="{{asset('panel/assets/libs/flot-charts/jquery.flot.crosshair.js')}}"></script>
    <!-- Dashboar 1 init js-->
    <script src="{{asset('panel/assets/js/pages/dashboard-1.init.js')}}"></script>

    <script>

        


        function loadNewUsers(){
            $.post('{{ route('newRegUsers') }}',{_token:"{{ csrf_token() }}"},function(data){
                $("#UserNewReg").html(data);
            });
        }

        function loadOrder(){
            $.post("{{ route('WebsiteDashorder') }}",{_token: "{{ csrf_token() }}"},function(data){
                $("#LoadOrder").html(data);
                $("#loadimg").hide();
            });
        }

        loadOrder();
        loadNewUsers();
        setInterval(function(){
           loadOrder();
            loadNewUsers();
        },2000);

        
    </script>
@endsection
