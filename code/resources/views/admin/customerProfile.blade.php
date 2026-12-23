@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Customer Details</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('cust_list') }}" class="btn btn-light border waves-effect">
                        <i class="fa fa-reply mr-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-xl-4">
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <h4 class="mb-0"><?php echo ucfirst($data[0]->fname); ?></h4>
                            <p class="text-muted">@<?php echo ucfirst($data[0]->pr_status); ?></p>

                            <div class="text-left mt-3">
                                <p class="text-muted mb-2 font-13"><strong>Salon/Company :</strong> <span class="ml-2"><?php echo ucfirst($data[0]->company_name); ?></span></p>
                                <p class="text-muted mb-2 font-13"><strong>Mobile :</strong><span class="ml-2"><?php echo $data[0]->phone; ?></span></p>
                                <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span class="ml-2"><?php echo $data[0]->email; ?></span></p>
                                <p class="text-muted mb-1 font-13"><strong>Status :</strong> <span class="ml-2">Active</span></p>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="header-title mb-3">Orders</h4>

                            <div class="inbox-widget slimscroll" style="max-height: 310px;">
                                <div class="table-responsive">
                                    <table class="table table-borderless table-hover mb-0" width="100%">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ORDER NO</th>
                                                <th>ORDER DATE</th>
                                                <th class="text-center">ORDER TOTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                             $cOrders = \App\DaxitHelper\helper::user_Total_orders($data[0]->id);
                                            ?>
                                        @foreach($cOrders as $oc)
                                            <?php $orderTot = \App\Helper\Helper::GetOrderTotal($oc->id); ?>
                                            <tr>
                                                <td>#{{str_pad($oc->order_no,4,0,STR_PAD_LEFT)}}</td>
                                                <td><?php echo date("d-m-Y",strtotime($oc->date)); ?></td>
                                                <td class="text-center">$ {{ $orderTot }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div> <!-- end inbox-widget -->
                        </div>
                    </div> <!-- end card-->
                </div>

                <div class="col-lg-8 col-xl-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <ul class="nav nav-pills navtab-bg nav-justified" style="display: none;">
                                <li class="nav-item">
                                    <a href="#aboutme" data-toggle="tab" aria-expanded="false" class="nav-link ">
                                        Professional Details
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#timeline" data-toggle="tab" aria-expanded="true" class="nav-link ">
                                        Billing Details
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#settings" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                        Order Details
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane " id="aboutme">

                                </div> <!-- end tab-pane -->

                                <div class="tab-pane " id="timeline">
                                    <p class="text-muted mb-2 font-13"><strong> Billing Address:</strong>
                                        <span class="ml-2"><?php echo $data[0]->address; ?></span>
                                    </p>
                                    <p class="text-muted mb-2 font-13"><strong>City :</strong> <span class="ml-2 "><?php echo $data[0]->city; ?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>State :</strong> <span class="ml-2 "><?php echo $data[0]->state; ?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Country :</strong> <span class="ml-2 "><?php echo $data[0]->country; ?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Postcode :</strong> <span class="ml-2 "><?php echo $data[0]->postcode; ?></span></p>
                                </div>
                                <!-- end timeline content-->

                                <div class="tab-pane show active" id="settings">
                                    <form>
                                        <h5 class="mb-4 text-uppercase"><i class="mdi mdi-briefcase mr-1"></i> Professional Details</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="firstname">Profession</label>
                                                    <input type="text" readonly class="form-control" id="firstname" placeholder="" value="<?php echo ucfirst($data[0]->pr_status); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <?php
                                                    if($data[0]->pr_status!=""){
                                                    if($data[0]->pr_status=="Student"){
                                                        $label = "Student Id";
                                                        $value = $data[0]->student_id;
                                                    }else if($data[0]->pr_status=="School" || $data[0]->pr_status=="Salon/Spa Manager" || $data[0]->pr_status=="Beauty Store/Distributor"){
                                                        $label = "Tax Id";
                                                        $value = $data[0]->tax_id;
                                                    }else{
                                                        $label = "License No";
                                                        $value = $data[0]->license;
                                                    }
                                                    ?>
                                                    <label for="profession_id_no"><?php echo $label; ?></label>
                                                    <input type="text" readonly class="form-control" id="profession_id_no" placeholder="" value="<?php echo $value; ?>">
                                                   <?php } ?>

                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                        <?php
                                        if($data[0]->pr_status==""||$data[0]->pr_status==null){

                                        }else{
                                        if($data[0]->pr_status=="Student"){
                                        ?>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="graduation_date">Graduation Date</label>
                                                    <input type="text" readonly class="form-control" id="graduation_date" placeholder="" value="<?php echo $data[0]->graduation_date; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="school_phone">School's Contact No</label>
                                                    <input type="text" readonly class="form-control" id="school_phone" placeholder="" value="<?php echo $data[0]->school_phone; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="school_name">School's Name</label>
                                                    <input type="text" readonly class="form-control" id="school_name" placeholder="" value="<?php
                                                            if($data[0]->school_name=="other"){
                                                                echo "Non-Registered School";
                                                            }else{
                                                                $sname = \App\DaxitHelper\helper::getData($data[0]->school_name,"tb_user_register");
                                                                echo $sname[0]->company_name;
                                                            }
                                                            ?>">
                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->

                                        <?php
                                        }else if($data[0]->pr_status=="School" || $data[0]->pr_status=="Salon/Spa Manager" || $data[0]->pr_status=="Beauty Store/Distributor"){
                                        ?>

                                        <?php
                                        }else{
                                        ?>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="licensing_state">Licensing State</label>
                                                    <input type="text" readonly class="form-control" id="licensing_state" placeholder="" value="<?php echo $data[0]->licensing_state; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="expiration_date">License Expiry</label>
                                                    <input type="text" readonly class="form-control" id="expiration_date" placeholder="" value="<?php echo $data[0]->expiration_date; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                        <?php
                                        }
                                        }
                                        ?>

                                        <h5 class="mb-3 text-uppercase bg-light p-2"><i class="mdi mdi-google-maps mr-1"></i> Billing Details</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="address">Billing Address</label>
                                                    <textarea name="address" id="address" class="form-control" readonly><?php echo $data[0]->address; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="billing_city">City</label>
                                                    <input readonly type="text" class="form-control" id="billing_city" placeholder="" value="<?php echo $data[0]->city; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="billing_state">State</label>
                                                    <input readonly type="text" class="form-control" id="billing_state" placeholder="" value="<?php echo $data[0]->state; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="billing_postcode">Postcode</label>
                                                    <input readonly type="text" class="form-control" id="billing_postcode" placeholder="" value="<?php echo $data[0]->postcode; ?>">
                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->

                                        <?php
                                        if($data[0]->pr_status=="School"){
                                        ?>
                                            <h5 class="mb-3 text-uppercase bg-light p-2"><i class="mdi mdi-account-card-details mr-1"></i>Student's Detail</h5>
                                            <div class="table-responsive">
                                               <table class="table table-borderless table-hover mb-0" width="100%">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Student Name</th>
                                                            <th>Student Id</th>
                                                            <th>Average Sale</th>
                                                        </tr>
                                                    </thead>
                                                   <tbody>
                                                        @foreach(\App\DaxitHelper\helper::school_Student($data[0]->id) as $st)
                                                           <tr>
                                                               <td></td>
                                                               <td></td>
                                                               <td></td>
                                                           </tr>
                                                        @endforeach
                                                   </tbody>
                                               </table>
                                            </div>
                                        <?php } ?>
                                    </form>
                                </div>
                                <!-- end settings content-->

                            </div> <!-- end tab-content -->
                        </div>
                    </div> <!-- end card-->

                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- end container -->
    </div>
@endsection


@section('stylesheetsection')
    <!-- Plugins css-->
    {{--    <link href="{{asset('panel/assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />--}}
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{asset('panel/assets/libs/summernote/summernote-bs4.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
    <link href="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />

@endsection

@section('scriptsection')
    <!-- Summernote js -->
    <script src="{{asset('panel/assets/libs/summernote/summernote-bs4.min.js')}}"></script>
    <script src="{{asset('panel/assets/js/pages/form-summernote.init.js')}}"></script>
    <!-- Select2 js-->
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Dropzone file uploads-->
    <script src="{{asset('panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
        <script src="{{ asset('panel/assets/libs/morris-js/morris.min.js') }}"></script>
        <script src="{{ asset('panel/assets/libs/raphael/raphael.min.js') }}"></script>
        <script src="{{ asset('panel/assets/js/pages/morris.init.js') }}"></script>

    <script>

    </script>


    <script>
        $("#SETTINGSFORM").on('submit',(function(e) {
            if(e.isDefaultPrevented()){
            }else{
                $("#btn_save1").hide();
                $("#btn_save2").show();
                $("#Errors").html('');
                e.preventDefault();
                $.ajax({
                    url:'{{ route('admin.changePass') }}', // Url to which the request is send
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
                                // window.location.href = '{{route('purchaseorder.index')}}';
                                location.reload();
                            },1000);
                        }else{
                            if(data['statusCode']=='103'){
                                //$.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                                $("#Errors").html(data.message);
                            }else{
                                $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                                //$("#Errors").html(data.message);
                            }
                            setTimeout(function(){
                                $("#btn_save1").show();
                                $("#btn_save2").hide();
                            },1000);
                        }
                    },
                    error: function(xhr){
                        var msg = (xhr.status == 500) ? 'Internal Server Error' : 'Something went wrong. Please try again.';
                        $.NotificationApp.send("Warning !", msg, "top-right", "#3b98b5", "warning");
                        $("#btn_save1").show();
                        $("#btn_save2").hide();
                    }
                });
            }
        }));
    </script>

@endsection
