@extends('layouts.app')

@section('title')  Reservation  | Bombay Salon Spa @endsection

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
                    <!--<h4>Edit Reservation</h4>-->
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

    <div class="modal fade bd-example-modal-lg reserv-form Reform" tabindex="-1" role="dialog" id="mymodal" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center">Make A Reservation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="col-md-12  text-center">
                <p><strong style="color:#aa0315;">Threading appointments are temporarily unavailable..<br>Clients are requested to walk-in for threading services.</strong></p>
            </div>
            <div class="modal-body col-xs-12 col-sm-12 col-lg-12">
                <form name="reservationForm" id="reservation_form" class="deform-1" method="post">
                    @csrf
{{--                    <input type="hidden" name="action" value="INSERT"  />--}}
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label>First Name</label>
                        <input type="text" class="form-control" placeholder="Enter First Name" name="fname" id="fname" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label>Last Name</label>
                        <input type="text" class="form-control" placeholder="Enter Last Name" name="lname" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label>Email Address</label>
                        <input class="form-control" type="email" placeholder="Enter Email Address" name="email" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label>Phone Number</label>
                        <input class="form-control" type="tel" placeholder="Enter Contact Number" name="mobile" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label>Select Date</label>
                        <!-- <input class="form-control" type="date" placeholder="YYYY-MM-DD" name="date"> -->
                        <input class="form-control" placeholder="DAY, MM-DD-YYYY" name="res_date" type="text" id="datepicker" readonly="readonly" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-6">
                        <label for="example-date-input">Select Time</label>
                        <input id="disableTimeRangesExample" type="text" class="time" name="res_time" required>
                    </div>
                    <div class="form-group col-xs-12 col-sm-12 col-md-12">
                        <label for="example-date-input">Select Services</label>
                        <div class="row">
                            <!-- <div class="accordion sersv-ser" id="accordion" role="tablist" aria-multiselectable="true"> -->
                            <div class="panel-group sersv-ser" id="accordion" role="tablist" aria-multiselectable="true">

                                <?php $service = \App\Helper\Helper::getMainCategoryList(); $i=1; ?>

                                @if(isset($service))
                                    @foreach($service as $st)

                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 panel panel-default">
                                        <div class="panel-heading" role="tab" id="services{{$i}}">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#ser{{$i}}" aria-expanded="false" aria-controls="ser{{$i}}">
                                                    {{$st->title}}<i class="fa fa-angle-down rotate-icon"></i>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="ser{{$i}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="services{{$i}}">
                                            <div class="panel-body">
                                                <ul>
                                                    @foreach(\App\Helper\Helper::getServicesList($st->id) as $sr)
                                                        <li><fieldset class="form-group">

                                                                <input type="checkbox" class="filled-in" id="thread{{$sr->id}}" name="services[]" value="{{$sr->id}}"
                                                                <?php if($st->id=="1"){ echo "disabled"; }else if($sr->id=="3"){ echo "disabled"; }  ?>
                                                                >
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
                        <select class="form-control" id="store" name="store" required>
                            <option selected value="">----- Select Store -----</option>
                            @foreach(\App\Helper\Helper::getStoreList() as $lt)
                                <option value="{{$lt->id}}">{{$lt->title}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!--<div class="form-group col-xs-12 col-sm-12 col-md-12">
                        <label>Select Stylist</label>
                        <select class="form-control" id="stylist" name="stylist" >
                            <option selected value="">----- Select Stylist -----</option>

                        </select>
                        
                         <input type="text" class="form-control" placeholder="Enter First Name" name="name" id="name"> 
                    </div>-->
                    <div class="form-group col-xs-12 col-sm-12 col-md-12">
                        <label>Comments</label>
                        <textarea  class="form-control" placeholder="Comments...." name="comment" rows="3"></textarea>
                    </div>


            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="btn_sub1" >Submit</button>
                <button type="button" disabled="" style="display: none;" id="btn_sub2" class="btn btn-primary">
                    <i class="fa fa-spinner fa-spin"></i>
                    Sending....
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
       $("#mymodal").modal({
           show:true,
           backdrop:'static',
       });

      $("#reservation_form").on('submit',(function(e) {

        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            if(confirm("Please Note: \n Your Appointment request has been sent. Please Wait until you receive a Confirmation Email or text. if you do not receive your Confirmation, please call at your favorite location")){
                            $("#btn_sub1").hide();
                            $("#btn_sub2").show();
                            
                            $.ajax({
                                url:'{{URL::route('reservation.store')}}', // Url to which the request is send
                                type: "POST",             // Type of request to be send, called as method
                                data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                                contentType: false,       // The content type used when sending data to the server.
                                cache:false,             // To unable request pages to be cached
                                processData:false,        // To send DOMDocument or non processed data file it is set to false
                                success: function(data)   // A function to be called if request succeeds
                                {
                                    if(data['status']){
                                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                                        setTimeout(function () {
                                            location.reload();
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
                                }
                            });

            }

        }
    }));
    </script>

@endsection
