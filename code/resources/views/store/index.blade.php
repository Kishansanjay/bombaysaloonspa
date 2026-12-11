@extends('store.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row">

                <?php $stylist = Session::get('StoreLogin')['role']; ?>

                @if($stylist == 'StoreAdmin')

                    <div class="col-md-6 col-xl-3">
                        <div class="widget-rounded-circle card-box">
                            <a href="{{ route('todaystore.signlist') }}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-info border-info border">
                                            <i class="fe-user font-22 avatar-title text-info"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$today_signin}}</span></h3>
                                            <p class="text-muted mb-1 text-truncate">Today Sign IN</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="widget-rounded-circle card-box">
                            <a href="{{route('signstore.index')}}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                            <i class="fas fa-boxes font-22 avatar-title text-warning"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                                {{$total_signin}}
                                            </span></h3>
                                            <p class="text-muted mb-1 text-truncate">Total SignIn</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">

                        <div class="widget-rounded-circle card-box">
                            <a href="{{route('reservation.index')}}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                            <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <blink><h3 class="text-dark mt-1"><span data-plugin="counterup">
                                               {{$today_appt}}
                                            </span></h3></blink>
                                            <p class="text-muted mb-1 text-truncate">Reservation</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>

                    <div class="col-md-6 col-xl-3">

                        <div class="widget-rounded-circle card-box">
                            <a href="{{route('storestyl.index')}}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                            <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <blink><h3 class="text-dark mt-1"><span data-plugin="counterup">
                                                {{$stylist}}
                                            </span></h3></blink>
                                            <p class="text-muted mb-1 text-truncate">Stylist</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>

                @elseif($stylist == 'Stylist')

                    <div class="col-md-6 col-xl-3">
                        <div class="widget-rounded-circle card-box">
                            <a href="javascript:void(0);">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-info border-info border">
                                            <i class="fe-user font-22 avatar-title text-info"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$today_signin}}</span></h3>
                                            <p class="text-muted mb-1 text-truncate">Today Sign IN</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">

                        <div class="widget-rounded-circle card-box">
                            <a href="{{route('reservation.index')}}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                            <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="text-right">
                                            <blink><h3 class="text-dark mt-1"><span data-plugin="counterup">
                                       {{$today_appt}}
                                    </span></h3></blink>
                                            <p class="text-muted mb-1 text-truncate">Reservation</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>

                @endif

            </div>
            <!-- end row-->



            <div class="row">
                <div class="col-xl-12">
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today SignIn Users</h4>

                        <div class="mb-2">
                            <div class="row">
                                <div class="col-12 text-sm-center form-inline">
                                    <div class="form-group mr-2">
                                        <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                            <option value="">Show all</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="height: 300px; overflow: scroll;">
                            <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="10">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>CHECKIN DATE</th>
                                    <th>NAME</th>
                                    <th>APPT</th>
                                    <th>SERVICES</th>
                                    <th>STORE</th>
                                    <th>REQUESTED STYLIST</th>
                                    <th>Res. From</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1;?>
                                @if(isset($sign))
                                    @foreach($sign as $sg)
                                        <tr>
                                            <td width="5%" class="text-center">{{$i}}</td>
                                            <td width="10%" class="text-center">{{$sg->date.' '.$sg->time}}</td>
                                             <td width="10%" class="text-center">{{$sg->f_name.' '.$sg->l_name}}</td>
                                            <td width="5%" class="text-center">{{$sg->appointment}}</td>
                                             <td width="15%" class="text-center">
                                                @if($sg->new_services == null || $sg->new_services == '')
                                                    {{$sg->services}}
                                                @else
                                                    @foreach(json_decode($sg->new_services, true) as $st)
                                                        <?php
                                                                     $stname = \App\Helper\Helper::getServicesName($st);
                                                     if(count($stname)>0){
                                                      echo $stname[0]->title." ,";        
                                                        } 
                                                        ?>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td width="10%" class="text-center">{{\App\Helper\Helper::getStoreName($sg->store)->store_no}}</td>
                                            <td width="10%" class="text-center">{{$sg->stylist}}</td>
                                            <td width="5%" class="text-center"></td>
                                            <td width="3%" class="text-center">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input signstatus" id="status{{$sg->id}}" value="{{$sg->id}}" @if($sg->done_by==1) checked @endif>
                                                    <label class="custom-control-label" for="status{{$sg->id}}"></label>
                                                </div>
                                            </td>
                                            <td width="10%" class="text-center">
                                                <a href="{{route('signstore.edit',[$sg->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>
                                                @if($stylist == 'StoreAdmin')
                                                <form class="DELETEFORM" style="display:inline-block;">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="url" value="{{URL::route('signstore.destroy',$sg->id)}}">
                                                    <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                     <?php $i++; ?>   
                                    @endforeach
                                @endif
                                </tbody>
                                <tfoot>
                                <tr class="active">
                                    <td colspan="10">
                                        <div class="text-right">
                                            <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                        </div>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div> <!-- end col -->





                <div class="col-xl-12">
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today's Appointment</h4>

                        <div class="table-responsive" style="height: 300px; overflow: scroll;">
                            <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="10">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>SCHEDULE PLAN TIME</th>
                                    <th>NAME</th>
                                    @if($stylist == 'StoreAdmin')
                                    <th>MOBILE</th>
                                    @endif
                                    <th>SERVICES</th>
                                    <th>REQUESTED STYLIST</th>
                                    <th>TYPE</th>
                                    <th>Status</th>
                                    <th>Mail</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1;?>
                                @if(isset($appt))
                                    @foreach($appt as $appt)
                                        <tr>
                                            <td width="2%" class="text-center">{{$i}}</td>
                                            <td width="5%" class="text-center">{{$appt->res_date1.' '.$appt->res_time}}</td>
                                            <td width="10%" class="text-center">{{$appt->name.' '.$appt->l_name}}</td>
                                            @if($stylist == 'StoreAdmin')
                                            <td width="5%" class="text-center">{{$appt->phone_number}}</td>
                                            @endif
                                            <td width="15%" class="text-center">
                                                @if($appt->new_services == null || $appt->new_services == '')
                                                    {{$appt->services}}
                                                @else
                                                    @foreach(json_decode($appt->new_services, true) as $st)
                                                        <?php
                            $stname = \App\Helper\Helper::getServicesName($st);
                            if(count($stname)>0){
                                echo $stname[0]->title." ,";        
                            } 
                        ?>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td width="10%" class="text-center">{{\App\Helper\Helper::getStylistName($appt->stylist)}}</td>
                                            <td width="5%" class="text-center">{{$appt->user_type}}</td>
                                            <td width="5%" class="text-center">
                                                <!--<div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input status" id="status{{$appt->id}}" value="{{$appt->id}}" @if($appt->status==1) checked @endif>
                                                    <label class="custom-control-label" for="status{{$appt->id}}"></label>
                                                </div> -->
                                                    @if($appt->status==1)
                                                        <span class="badge bg-soft-success text-success">Confirm</span>
                                                    @else
                                                        <span class="badge bg-soft-danger text-danger">Pending</span>
                                                    @endif
                                            </td>
                                            <td width="5%" class="text-center">@if($appt->status != 1)
                                                    <button type="button" class="btn btn-info waves-effect waves-light AppEdit" link="{{route('reservation.edit',[$appt->id])}}">Mail</button>@endif
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                @endif

                                </tbody>
                                <tfoot>
                                <tr class="active">
                                    <td colspan="6">
                                        <div class="text-right">
                                            <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                        </div>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div> <!-- end card-box-->
                </div> <!-- end col -->
            </div>

        </div> <!-- end container -->
    </div>

    {{----------------------------------------Category Modal---------------------------------}}
    <a href="#app-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="app-modal" class="modal-demo">

    </div>

@endsection

@section('stylesheetsection')
        <style>
            .card-box{
                min-height: unset !important;
            }
        </style>

        <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
        <link href="{{asset('/panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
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

    <!-- Dashboar 1 init js-->
    <script src="{{asset('panel/assets/js/pages/dashboard-1.init.js')}}"></script>

    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{asset('/panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
    <!-- Plugin js-->
    <script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
    <!-- Validation init js-->
    <script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>

    <script>
        $(".signstatus").on('change',function(e){
            $.post('{{route('signstore.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        $(".status").on('change',function(e){
            $.post('{{route('reservation.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        $(".AppEdit").click(function (e) { //alert();
            var url = ($(this).attr('link'));
            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#app-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

        setTimeout(function(){
            location.reload();
        },1000*20);

    </script>

@endsection
