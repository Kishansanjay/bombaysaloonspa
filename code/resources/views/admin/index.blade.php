@extends('admin.layout.app')
@section('content')
    <style>
        blink {
            -webkit-animation: 2s linear infinite condemned_blink_effect; // for Safari 4.0 - 8.0
        animation: 2s linear infinite condemned_blink_effect;
        }
        @-webkit-keyframes condemned_blink_effect { // for Safari 4.0 - 8.0
        0% {
            visibility: hidden;
        }
        50% {
            visibility: hidden;
        }
        100% {
            visibility: visible;
        }
        }
        @keyframes condemned_blink_effect {
            0% {
                visibility: hidden;
            }
            50% {
                visibility: hidden;
            }
            100% {
                visibility: visible;
            }
        }
    </style>
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row">

                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <a href="{{ route('today.signinlist') }}">
                        <div class="row">
                            <div class="col-4">
                                <div class="avatar-lg rounded-circle bg-soft-info border-info border">
                                    <i class="fe-user font-22 avatar-title text-info"></i>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">{{\App\Helper\Helper::getTodaySignin()}}</span></h3>
                                    <p class="text-muted mb-1 text-truncate">Today Sign IN</p>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="widget-rounded-circle card-box">
                        <a href="{{route('signin.index')}}">
                        <div class="row">
                            <div class="col-4">
                                <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                    <i class="fas fa-boxes font-22 avatar-title text-warning"></i>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="text-right">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">
                                            {{\App\Helper\Helper::getTotalSignin()}}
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
                        <a href="{{route('appointment.index')}}">
                            <div class="row">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                        <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <blink><h3 class="text-dark mt-1"><span data-plugin="counterup">
                                           {{\App\Helper\Helper::getTodayAppt()}}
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
                        <a href="{{route('stylist.index')}}">
                            <div class="row">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                        <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <blink><h3 class="text-dark mt-1"><span data-plugin="counterup">
                                            {{\App\Helper\Helper::getTotalStylist()}}
                                        </span></h3></blink>
                                        <p class="text-muted mb-1 text-truncate">Stylist</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>


            </div>
            <!-- end row-->

            <div class="row">
                <div class="col-xl-12" style="display:none">
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today SignIn Users</h4>

                        <div class="table-responsive" style="height: 300px; overflow: scroll;">
                            <table class="table table-centered table-bordered mb-0" >
                            <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>CHECKIN DATE</th>
                                    <th>NAME</th>
                                    <th>APPT</th>
                                    <th>SERVICES</th>
                                    
                                    <th>REQUESTED STYLIST</th>
                                    <th>STATUS</th>
                                {{--<th>ACTION</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1;?>
                                @if(isset($sign))
                                    @foreach($sign as $sg)
                                        <tr>
                                            <td width="5%" class="text-center">{{$i}}</td>
                                            <td width="10%" class="text-center">{{date('d-m-Y', strtotime($sg->date)).' '.$sg->time}}</td>
                                            <td width="10%" class="text-center">{{$sg->f_name.' '.$sg->l_name}}</td>
                                            <td width="5%" class="text-center">{{$sg->appointment}}</td>
                                            <td width="20%" class="text-center">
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
                                            <td width="10%" class="text-center">{{$sg->stylist}}</td>
                                            <td width="3%" class="text-center">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input signstatus" id="status{{$sg->id}}" value="{{$sg->id}}" @if($sg->done_by==1) checked @endif>
                                                    <label class="custom-control-label" for="status{{$sg->id}}"></label>
                                                </div>
                                            </td>

{{--                                            <td width="10%" class="text-center">--}}
{{--                                                <a href="{{route('signin.edit',[$sg->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>--}}
{{--                                                <form class="DELETEFORM" style="display:inline-block;">--}}
{{--                                                    @method('DELETE')--}} 
{{--                                                    @csrf--}}
{{--                                                    <input type="hidden" name="url" value="{{URL::route('signin.destroy',$sg->id)}}">--}}
{{--                                                    <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>--}}
{{--                                                </form>--}}
{{--                                            </td>--}}
                                        </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div> <!-- end col -->

<!-- appoinment code -->

                <div class="col-xl-12" >
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today's Appointment Sign in</h4>

                        <div class="table-responsive" style="height: 300px; overflow: scroll;">
                            <table class="table table-centered table-bordered mb-0" >
                            <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>SCHEDULE PLAN TIME</th>
                                    <th>NAME</th>
                                    <th>MOBILE</th>
                                    <th>SERVICES</th>
                                    <th>STORE</th>
                                    <th>REQUESTED STYLIST</th>
                                    <th>TYPE</th>
                                    <th>Res. From</th>
                                     <th>How's Know</th>
                                    <th>Status</th>
                                    <th>Mail</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1;?>
                                @if(isset($appt1))
                                    @foreach($appt1 as $at)
                                    <tr>
                                        <td width="2%" class="text-center">{{$i}}</td>
                                        <td width="5%" class="text-center">{{date('d-m-Y', strtotime($at->res_date1)).' '.$at->res_time}}</td>
                                        <td width="10%" class="text-center">{{$at->name.' '.$at->l_name}}</td>
                                        <td width="5%" class="text-center">{{$at->phone_number}}</td>
                                        <td width="15%" class="text-center">
                                            @if($at->new_services == null || $at->new_services == '')
                                                {{$at->services}}
                                            @else
                                                @foreach(json_decode($at->new_services, true) as $st)
                                                    <?php
                                                        $stname = \App\Helper\Helper::getServicesName($st);
                                                        if(count($stname)>0){
                                                            echo $stname[0]->title." ,";        
                                                        } 
                                                 ?>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td width="10%" class="text-center">{{\App\Helper\Helper::getStoreName($at->store)->store_no}}</td>
                                        <td width="10%" class="text-center">{{($at->stylist)}}</td>
                                        <td width="5%" class="text-center">{{$at->user_type}}</td>
                                        <td width="5%" class="text-center">{{$at->res_from}}</td>
                                         <td width="10%" class="text-center">{{($at->howknow)}}</td> 
                                        <!--<td width="5%" class="text-center">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input status" id="status{{$at->id}}" value="{{$at->id}}" @if($at->status==1) checked @endif>
                                                <label class="custom-control-label" for="status{{$at->id}}"></label>
                                            </div>
                                        </td> -->
                                        <td width="5%" class="text-center">
                                            @if($at->status==1)
                                                <span class="badge bg-soft-success text-success">Confirm</span>
                                            @else
                                                <span class="badge bg-soft-danger text-danger">Pending</span>
                                            @endif
                                        </td>
                                        <td width="5%" class="text-center">@if($at->status != 1)
                                                <button type="button" class="btn btn-info waves-effect waves-light AppEdit" link="{{route('appointment.edit',[$at->id])}}">Mail</button>@endif
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>

                    </div> <!-- end card-box-->
                </div> <!-- end col -->
                
                  <div class="col-xl-12" >
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today's Appointment Website</h4>

                        <div class="table-responsive" style="height: 300px; overflow: scroll;">
                            <table class="table table-centered table-bordered mb-0" >
                            <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>SCHEDULE PLAN TIME</th>
                                    <th>NAME</th>
                                    <th>MOBILE</th>
                                    <th>SERVICES</th>
                                    <th>STORE</th>
                                   <!-- <th>REQUESTED STYLIST</th>-->
                                    <th>TYPE</th>
                                    <th>Res. From</th>
                                     <th>Comment</th>
                                    <th>Status</th>
                                    <th>Mail</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=1;?>
                                @if(isset($appt))
                                    @foreach($appt as $at)
                                    <tr>
                                        <td width="2%" class="text-center">{{$i}}</td>
                                        <td width="5%" class="text-center">{{date('d-m-Y', strtotime($at->res_date1)).' '.$at->res_time}}</td>
                                        <td width="10%" class="text-center">{{$at->name.' '.$at->l_name}}</td>
                                        <td width="5%" class="text-center">{{$at->phone_number}}</td>
                                        <td width="15%" class="text-center">
                                            @if($at->new_services == null || $at->new_services == '')
                                                {{$at->services}}
                                            @else
                                                @foreach(json_decode($at->new_services, true) as $st)
                                                    <?php
                                                        $stname = \App\Helper\Helper::getServicesName($st);
                                                        if(count($stname)>0){
                                                            echo $stname[0]->title." ,";        
                                                        } 
                                                 ?>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td width="10%" class="text-center">{{\App\Helper\Helper::getStoreName($at->store)->store_no}}</td>
                                      <!--  <td width="10%" class="text-center">{{($at->stylist)}}</td>-->
                                        <td width="5%" class="text-center">{{$at->user_type}}</td>
                                        <td width="5%" class="text-center">{{$at->res_from}}</td>
                                        <td width="5%" class="text-center">{{$at->c_comment}}</td>
                                        <!-- <td width="10%" class="text-center">{{($at->howknow)}}</td> -->
                                        <!--<td width="5%" class="text-center">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input status" id="status{{$at->id}}" value="{{$at->id}}" @if($at->status==1) checked @endif>
                                                <label class="custom-control-label" for="status{{$at->id}}"></label>
                                            </div>
                                        </td> -->
                                        <td width="5%" class="text-center">
                                            @if($at->status==1)
                                                <span class="badge bg-soft-success text-success">Confirm</span>
                                            @else
                                                <span class="badge bg-soft-danger text-danger">Pending</span>
                                            @endif
                                        </td>
                                        <td width="5%" class="text-center">@if($at->status != 1)
                                                <button type="button" class="btn btn-info waves-effect waves-light AppEdit" link="{{route('appointment.edit',[$at->id])}}">Mail</button>@endif
                                        </td>
                                    </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>

                    </div> <!-- end card-box-->
                </div> <!-- end col -->
<!-- appoinment close -->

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
        $(".status").on('change',function(e){
            $.post('{{route('appointment.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        $(".signstatus").on('change',function(e){
            $.post('{{route('signin.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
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

        /////////////////////////////////////// Delete Form ///////////////////////////////////////
        $(".DELETEFORM").on('submit',(function(e) {
            //console.log(e);
            if(e.isDefaultPrevented())
            {}
            else
            {
                if(!confirm('Are sure you want to delete ?')){
                    return false;
                }
                var url = $(this).find("input[name=url]").val();
                e.preventDefault();
                $.ajax({
                    url:url, // Url to which the request is send
                    type: "POST",             // Type of request to be send, called as method
                    data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false,       // The content type used when sending data to the server.
                    cache:false,             // To unable request pages to be cached
                    processData:false,        // To send DOMDocument or non processed data file it is set to false
                    success: function(data)   // A function to be called if request succeeds
                    {
                        if(data['status']){
                            $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                            setTimeout(function(e){
                                window.location.href = '{{route('signin.index')}}';
                            },100000000);
                        }else{
                            if(data['statusCode']=='101'){
                                $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                            }else if(data['statusCode']=='102'){
                                $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                            }else{
                                $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                            }
                        }
                    }
                });
            }
        }));

        setTimeout(function(){
            // location.reload();
        },1000*40);

        window.setTimeout(function () {
          window.location.reload();
        }, 20000);


    </script>

@endsection
