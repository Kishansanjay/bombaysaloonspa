@extends('store.layout.app')

@section('content')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card-box">
                        <div class="header-section mb-0">
                            <h4 class="">My Account</h4>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-3" id="Errors" style="color: red;"></div>
                        </div>
                        <form id="SETTINGSFORM" class="needs-validation">
                            @csrf
                            <div class="form-group row">
                                <div class="form-group col-md-3">
                                    <label for="inputCity" class="col-form-label">Name<span style="color:red;">*</span></label>
                                    <input type="hidden" name="login_id" id="login_id" value="<?php echo $data[0]->id; ?>">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="name" value="@if(isset($data)){{$data[0]->name}}@endif" required>
                                </div>
                                
                                <div class="form-group col-md-3">
                                    <label for="inputZip" class="col-form-label">Email ID<span style="color:red;">*</span></label>
                                    <input type="text" name="email" id="email" class="form-control" placeholder="email" required value="@if(isset($data)){{$data[0]->email}}@endif">
                                </div>

                            </div>

                            <div class="form-group row">
                                <div class="form-group col-md-3">
                                    <label for="inputZip" class="col-form-label">Mobile</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" placeholder="mobile"  value="@if(isset($data)){{$data[0]->mobile}}@endif">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="inputZip" class="col-form-label">Role</label>
                                    <input type="text" name="role" id="role" class="form-control" placeholder="role" value="@if(isset($data)){{$data[0]->role}}@endif" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="inputZip" class="col-form-label">Address</label>
                                    <textarea name="address" id="address" class="form-control">@if(isset($data)){{$data[0]->address}}@endif</textarea>
                                </div>
                                <?php
                                    if(isset($data)){
                                        $storeName = \App\DaxitHelper\helper::getData($data[0]->store_id,"stores");
                                        if(count($storeName)>0){
                                            $store = $storeName[0]->title;
                                        }else{
                                            $store="";
                                        }
                                ?>
                                    
                                <?php
                                    }else{
                                        $store="";
                                    }
                                ?>
                                <div class="form-group col-md-3">
                                    <label for="inputZip" class="col-form-label">Store</label>
                                    <textarea name="store" id="store" class="form-control" placeholder="Store" readonly>{{$store}}</textarea>
                                    
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="form-group col-md-3">
                                    <label for="category">Image</label>
                                    <input type="file" class="dropify" name="files" />
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="form-group col-md-3">
                                    <img src="@if(isset($data)){{asset('uploads/user/'.$data[0]->image)}}@endif" height="75" loading="lazy">
                                </div>
                            </div>


                            <!-- end row -->

                            <div class="col-lg-12">
                                <div class="text-center mb-3">
                                    {{--<button type="button" class="btn w-sm btn-light waves-effect">Cancel</button>--}}
                                    <button type="submit" id="btn_save1" class="btn w-sm btn-primary waves-effect waves-light">@if(isset($data)) Update @else Save @endif</button>
                                    <button type="button" disabled="" style="display: none;" id="btn_save2" class="btn w-sm btn-success waves-effect waves-light">
                                        <i class="fa fa-spinner fa-spin"></i>
                                        Saving....
                                    </button>
                                    <button type="button" onclick="window.location.href='{{route('Dashboard')}}'" class="btn w-sm btn-danger waves-effect waves-light">Back</button>
                                </div>
                            </div>
                        </form>



                    </div> <!-- end card-box -->

                </div> <!-- end col -->
                <!-- end col -->
            </div>
            <!-- end row -->


            <!-- end row -->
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
                    url:'{{ route('store.profileUp') }}', // Url to which the request is send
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
                        if(xhr.status == 500){
                            $.NotificationApp.send("Warning !", 'Internal Server Error', "top-right", "#3b98b5", "warning");
                            $("#btn_save1").show();
                            $("#btn_save2").hide();
                        }
                    }
                });
            }
        }));
    </script>

@endsection
