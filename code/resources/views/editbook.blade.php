@extends('layouts.app')

@section('title') Edit Reservation  | Bombay Salon Spa @endsection

@section('metatag')

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
@endsection

@section('content')

    <!-- header close -->

    <!-- subheader -->
    <section id="subheader" class="subh-center" data-stellar-background-ratio=".2">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Reservation</h1>
                    <h4>Edit Reservation</h4>
                </div>
            </div>
        </div>
    </section>
    <!-- subheader close -->

    <!-- content begin -->
    <div id="content" class="no-top">



        <div class="container">

            <div class="row">

            </div>

            <hr>



        </div>

    </div>

    <div class="modal fade bd-example-modal-lg reserv-form Reform" tabindex="-1" role="dialog" id="mymodaledit" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center">Edit Reservation</h5>
                    <button type="button" class="close"  aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form name="reservationForm" id="reservation_form" class="deform-1" method="post">
                    <div class="modal-body col-xs-12 col-sm-12 col-lg-12">
                        @if(count($error)>0)
                            <p style="color: red;"><h4>
                                @foreach($error as $err)
                                    {{$err}}
                                @endforeach
                            </h4></p>
                        @else
                        <input type="hidden" name="reservid" id="reservid" value="{{$data[0]->id}}">
                        @csrf
                        {{--                    <input type="hidden" name="action" value="INSERT"  />--}}
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label>First Name</label>
                            <input type="text" class="form-control" placeholder="Enter First Name" name="fname" id="fname" required value="{{$data[0]->name}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label>Last Name</label>
                            <input type="text" class="form-control" placeholder="Enter Last Name" name="lname" required value="{{$data[0]->l_name}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label>Email Address</label>
                            <input class="form-control" type="email" placeholder="Enter Email Address" name="email" required value="{{$data[0]->email}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label>Phone Number</label>
                            <input class="form-control" type="tel" placeholder="Enter Contact Number" name="mobile" required value="{{$data[0]->phone_number}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label>Select Date</label>
                            <!-- <input class="form-control" type="date" placeholder="YYYY-MM-DD" name="date"> -->
                            <input class="form-control" placeholder="DAY, MM-DD-YYYY" name="res_date" type="text" id="datepicker" readonly="readonly" required value="{{$data[0]->res_date1}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-6">
                            <label for="example-date-input">Select Time</label>
                            <input id="disableTimeRangesExample" type="text" class="time" name="res_time" required value="{{$data[0]->res_time}}">
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-12">
                            <label for="example-date-input">Select Services</label>
                            <div class="row">
                                <!-- <div class="accordion sersv-ser" id="accordion" role="tablist" aria-multiselectable="true"> -->
                                <div class="panel-group sersv-ser" id="accordion" role="tablist" aria-multiselectable="true">

                                    <?php
                                    $service = \App\Helper\Helper::getMainCategoryList(); $i=1;
                                    $r_serv = json_decode($data[0]->new_services);

                                    ?>
                                    @if(isset($service))
                                        @foreach($service as $st)
                                        <?php
                                        $s_status = false;
                                        foreach (\App\Helper\Helper::getServicesList($st->id) as $sr1){
                                            if(in_array($sr1->id,$r_serv)){
                                                $s_status=true;
//                                                echo $sr1->id;
                                            }
                                        }

                                        ?>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 panel panel-default">
                                                <div class="panel-heading" role="tab" id="services{{$i}}">
                                                    <h4 class="panel-title">
                                                        <a role="button" data-toggle="collapse" id="" class="serchk{{$i}}"  data-parent="#accordion" href="#ser{{$i}}" aria-expanded="false" aria-controls="ser{{$i}}">
                                                            {{$st->title}}<i class="fa fa-angle-down rotate-icon "></i>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ser{{$i}}" class="panel-collapse collapse @if($s_status==true) in @endif " role="tabpanel" aria-labelledby="services{{$i}}">
                                                    <div class="panel-body">
                                                        <ul>
                                                            @foreach(\App\Helper\Helper::getServicesList($st->id) as $sr)
                                                                <li><fieldset class="form-group">
                                                                        <input type="checkbox" class="filled-in" id="thread{{$sr->id}}" name="services[]" value="{{$sr->id}}" <?php if(in_array($sr->id,$r_serv)) echo "checked"; ?>>
                                                                        <label for="thread{{$sr->id}}">{{$sr->title}}</label>
                                                                    </fieldset>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php $i++; ?>
                                        @endforeach
                                    @endif

                                </div>
                            </div>

                        </div>

                        <div class="form-group col-xs-12 col-sm-12 col-md-12">
                            <label for="exampleSelect1">Select Store</label>
                            <select class="form-control storeSel" id="store" name="store" required>
                                <option selected value="">----- Select Store -----</option>
                                @foreach(\App\Helper\Helper::getStoreList() as $lt)
                                    <option value="{{$lt->id}}" <?php if($data[0]->store==$lt->id) echo "selected"; ?>>{{$lt->title}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-xs-12 col-sm-12 col-md-12">
                            <label>Special Service Request</label>
                            <select class="form-control" id="stylist" name="stylist" >
                                <option selected value="">----- Select Stylist -----</option>

                            </select>
                            <!-- <textarea  class="form-control" placeholder="Special Service Request" name="specialReq" rows="3"></textarea>
                             <input type="text" class="form-control" placeholder="Enter First Name" name="name" id="name"> -->
                        </div>
                        @endif
                    </div>


                    <div class="modal-footer">
                        @if(count($error)>0)
                            <button type="submit" class="btn btn-primary" onclick="window.location.href='{{ URL('/') }}'">Back To Home</button>
                        @else
                        <button type="submit" class="btn btn-primary" id="btn_sub1">Submit</button>
                        <button type="button" disabled="" style="display: none;" id="btn_sub2" class="btn btn-primary">
                            <i class="fa fa-spinner fa-spin"></i>
                            Sending....
                        </button>
                        @endif
                        <a  class="btn btn-secondary" href="{{ URL('/') }}">Close</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@section('stylecontent')

@endsection

@section('scriptcontent')

    <script>
       $("#mymodaledit").modal({
           show:true,
           backdrop:'static',
       });

       $("#reservation_form").on('submit',function(e){
            if(e.isDefaultPrevented()){
            }else{
                $("#btn_sub1").hide();
                $("#btn_sub2").show();
                e.preventDefault();
                $.ajax({
                   url:'{{ route('UpdateBooking') }}',
                   type:'POST',
                   data:new FormData(this),
                   contentType:false,
                   cache:false,
                   processData:false,
                   success:function(data){
                       if(data['status']){
                           $.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                           setTimeout(function () {
                               window.location.href='{{ URL('/') }}';
                           },1000);
                       }else{
                           if(data['statusCode']=='101'){
                               $.NotificationApp.send("Warning !", data.message, "top-right", "#937d69", "warning");
                           }else if(data['statusCode']=='102'){
                               $.NotificationApp.send("Error !", data.message, "top-right", "#937d69", "error");
                           }else{
                               $.NotificationApp.send("Warning !", data.message, "top-right", "#937d69", "warning");
                           }
                       }
                       $("#btn_sub1").show();
                       $("#btn_sub2").hide();
                   },
                   error:function(xhr){
                       if(xhr.status==500){
                           $.NotificationApp.send("Error !", 'Internal Server Error! Please Try Again', "top-right", "#937d69", "error");
                           $("#btn_sub1").show();
                           $("#btn_sub2").hide();
                       }
                   }
                });
            }
       });
    </script>

@endsection
