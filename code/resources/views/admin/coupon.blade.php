@extends('admin.layout.app')

@section('content')

    <div class="wrapper">
        <div class="container-fluid">
            <form id="COUPONFORM" class="needs-validation" novalidate>
                @csrf
                @if(isset($data))@method('PUT')@endif
                <br>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                            <div class="form-group mb-3">
                                <label for="product-name">Coupon Name <span class="text-danger">*</span></label>
                                <input type="text" name="coupon_name" id="coupon_name" class="form-control" placeholder="Coupon Name" value="@if(isset($data)){{$data->coupon_name}}@endif" required>
                                <div class="invalid-feedback">
                                    Please enter Coupon name !!
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-8">
                                    <label for="product-name">Coupon Code <span class="text-danger">*</span></label>
                                    <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Coupon Code" value="@if(isset($data)){{$data->coupon_code}}@endif" required>
                                    <div class="invalid-feedback">
                                        Please enter Coupon Code !!
                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="product-name">No. of time use Code </label>
                                    <input type="number" name="use_code" id="use_code" class="form-control" placeholder="Use No of time Code" value="@if(isset($data)){{$data->use_code}}@endif" required>
                                    <div class="invalid-feedback">
                                        Please enter Coupon Code !!
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-price">Coupon On <span class="text-danger">*</span></label>
                                <select class="form-control" name="coupon_on" id="coupon_on" required>
                                    <option value="">--Select Type--</option>
                                    <option value="Per" @if(isset($data)) @if($data->coupon_on=='Per') selected @endif @endif>Percentage</option>
                                    <option value="Fix" @if(isset($data)) @if($data->coupon_on=='Fix') selected @endif @endif>Fix Amount</option>
                                </select>

                            </div>

                            <div id="ptype"
                                 @if(isset($data))
                                 @if($data->coupon_on !='Per')
                                 style="display:none;"
                                 @endif
                                 @else
                                 style="display:none;"
                                 @endif
                                 class="form-group mb-3">
                                <label for="per">Per% Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="per_amt" name="per_amt" placeholder="Per Amt" value="@if(isset($data)){{$data->discount}}@endif">
                            </div>

                            <div id="ftype"
                                 @if(isset($data))
                                 @if($data->coupon_on !='Fix')
                                 style="display:none;"
                                 @endif
                                 @else
                                 style="display:none;"
                                 @endif
                                 class="form-group mb-3">
                                <label for="fix">Fix Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="fix_amt" name="fix_amt" placeholder="Fix Amt" value="@if(isset($data)){{$data->discount}}@endif">
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="product-price">Date Start <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="sdate"  value="@if(isset($data)){{$data->sdate}}@endif" required>
                                    <div class="invalid-feedback">
                                        Please Select Start Date !!
                                    </div>
                                </div>

                                <div class="form-group col-md-2"></div>

                                <div class="form-group col-md-4">
                                    <label class="mb-2">Date End <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="edate" value="@if(isset($data)){{$data->edate}}@endif" required>
                                    <div class="invalid-feedback">
                                        Please Select End Date !!
                                    </div>
                                </div>
                            </div>



                            <div class="form-group mb-3">
                                <label for="product-description">Coupon Description </label>
                                <textarea class="form-control" id="product-description" name="description" rows="5" placeholder="Please enter description">@if(isset($data)){{$data->description}}@endif</textarea>
                            </div>

                        </div> <!-- end card-box -->

                    </div> <!-- end col -->

                    <div class="col-lg-6">

                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Images</h5>

                            <div class="form-group">
                                <label for="category">Image</label>
                                <input type="file" class="dropify" name="files" data-default-file="{{asset('/uploads/offer')}}/@if(isset($data)){{$data->image}}@else{{'default.png'}}@endif"  />
                            </div>

                            <div class="form-group mb-3">
                                <label class="mb-2">Status </label>
                                <br/>
                                <div class="radio form-check-inline">
                                    <input type="radio" id="status1" value="1" name="status" @if(isset($data)) @if($data->status == 1) checked @endif @endif>
                                    <label for="status1"> Active </label>
                                </div>
                                <div class="radio form-check-inline">
                                    <input type="radio" id="status2" value="0" name="status" @if(isset($data)) @if($data->status == 0) checked @endif @else checked @endif>
                                    <label for="status2"> Deactive </label>
                                </div>
                            </div>

                        </div> <!-- end col-->



                    </div> <!-- end col-->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{route('coupon.index')}}" class="btn w-sm btn-primary waves-effect waves-light">Back</a>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </form>
        </div> <!-- end container -->
    </div>

@endsection


@section('stylesheetsection')
    <!-- Plugins css-->
    <link href="{{asset('panel/assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/summernote/summernote-bs4.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
    {{--<link href='https://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>--}}
    <!-- Footable css -->
    <link href="{{asset('panel/assets/libs/footable/footable.core.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
@endsection

@section('scriptsection')

    <!-- Summernote js -->
    <script src="{{asset('panel/assets/libs/summernote/summernote-bs4.min.js')}}"></script>
    <!-- Select2 js-->
    <script src="{{asset('panel/assets/libs/select2/select2.min.js')}}"></script>
    <!-- Dropzone file uploads-->
    <script src="{{asset('panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>

    <script src="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Footable js -->
    <script src="{{asset('panel/assets/libs/footable/footable.all.min.js')}}"></script>
    <!-- Init js -->
    <script src="{{asset('panel/assets/js/pages/add-product.init.js')}}"></script>
    <script src="{{asset('panel/assets/js/pages/foo-tables.init.js')}}"></script>
    <script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>



    <script>
        var keys={};
        $(document).keydown(function (e) {
            //alert(e.which);
            if(e.which==27){ location.href='{{route('coupon.index')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                {{--location.href='{{route('coupon.create')}}';--}}
                {{--delete keys[78];--}}
                {{--delete keys[18];--}}
            }
        });

        $("#COUPONFORM").on('submit',(function(e) { //alert();
            if(e.isDefaultPrevented()){
            }else{
                e.preventDefault();
                $.ajax({
                    url:@if(isset($data))'{{URL::route('coupon.update',$data->id)}}'@else'{{URL::route('coupon.store')}}'@endif, // Url to which the request is send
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
                                window.location.href = '{{route('coupon.index')}}';
                            },1000);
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

        $('#coupon_on').on('change', function() {
            // alert( this.value );
            if(this.value == "Per") {
                $('#ptype').show();
                $('#ftype').hide();
            } else {
                $('#ptype').hide();
                $('#ftype').show();
            }
        });
    </script>

@endsection
