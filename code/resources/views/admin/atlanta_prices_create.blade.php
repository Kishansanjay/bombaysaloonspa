@extends('admin.layout.app')

@section('content')

    <div class="wrapper">
        <div class="container-fluid">
            <form id="BLOGFORM" >
                @csrf
                @if(isset($data))@method('PUT')@endif
                <br>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="product-name">Main Category <span class="text-danger">*</span></label>
                                    <select class="form-control" name="main_id" id="main_id" required>
                                        <option value="">--Select Main Category--</option>
                                        @foreach(\App\Helper\Helper::getMainCategoryList() as $mc)
                                            <option value="{{$mc->id}}" @if(isset($data)) @if($data->blog_cat == $mc->id) selected @endif @endif>{{$mc->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="Title" value="@if(isset($data)){{$data->title}}@endif" required>
                                <div class="invalid-feedback">
                                    Please enter Title !!
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Rate <span class="text-danger">*</span></label>
                                <input type="text" name="rate"  class="form-control" placeholder="Service Rate" value="@if(isset($data)){{$data->rate}}@endif" required>
                                <div class="invalid-feedback">
                                    Please enter Service Rate !!
                                </div>
                            </div>



                        </div> <!-- end card-box -->


                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{route('atlantaprice.index')}}" class="btn w-sm btn-primary waves-effect waves-light">Back</a>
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
        $("#BLOGFORM").on('submit',(function(e) { //alert();
        debugger;
            if(e.isDefaultPrevented()){
            }else{
                e.preventDefault();
                $.ajax({
                    url:@if(isset($data))'{{URL::route('atlantaprice.update',$data->id)}}'@else'{{URL::route('atlantaprice.store')}}'@endif, // Url to which the request is send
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
                                window.location.href = '{{route('atlantaprice.index')}}';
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
                    },
                    error:function(data){
                        console.log(data);
                    }
                });
            }
        }));
    </script>

@endsection
