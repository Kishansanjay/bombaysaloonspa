@extends('admin.layout.app')

@section('content')

    <div class="wrapper">
        <div class="container-fluid">
            <form id="BLOGFORM" >
                @csrf
                @if(isset($data))@method('PUT')@endif
                <br>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                            <div class="form-row">
                                <div class="form-group col-md-8">
                                    <label for="product-name">Main Category <span class="text-danger">*</span></label>
                                    <select class="form-control" name="main_id" id="main_id" required>
                                        <option value="">--Select Main Category--</option>
                                        @foreach(\App\Helper\Helper::getMainCategoryList() as $mc)
                                            <option value="{{$mc->id}}" @if(isset($data)) @if($data->blog_cat == $mc->id) selected @endif @endif>{{$mc->title}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="product-name">Blog Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" id="date" class="form-control" placeholder="Blog date" value="@if(isset($data)){{$data->blog_date}}@endif" required>
                                    <div class="invalid-feedback">
                                        Please enter Blog Post Date !!
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Blog Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Blog Title" value="@if(isset($data)){{$data->blog_title}}@endif" required>
                                <div class="invalid-feedback">
                                    Please enter Blog Title !!
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Blog Author <span class="text-danger">*</span></label>
                                <input type="text" name="author" id="author" class="form-control" placeholder="Blog Author" value="@if(isset($data)){{$data->author}}@endif" required>
                                <div class="invalid-feedback">
                                    Please enter Blog Author !!
                                </div>
                            </div>



                        </div> <!-- end card-box -->

                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Images</h5>

                            <div class="form-group">
                                <label for="category">Image</label>
                                <input type="file" class="dropify" name="blogFile" data-default-file="{{asset('/uploads/blog')}}/@if(isset($data)){{$data->blog_photo}}@else{{'default.png'}}@endif" />
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Img Alt <span class="text-danger">*</span></label>
                                <input type="text" name="img_alt" id="img_alt" class="form-control" placeholder="Image Alt" value="@if(isset($data)){{$data->img_alt}}@endif" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Img Title<span class="text-danger">*</span></label>
                                <input type="text" name="img_title" id="img_title" class="form-control" placeholder="Image Title" value="@if(isset($data)){{$data->img_title}}@endif" required>
                            </div>

                        </div> <!-- end col-->

                    </div> <!-- end col -->

                    <div class="col-lg-6">

                        <div class="card-box">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Blog Content</h5>
                                <div class="form-group">
                                    <label for="product-description">Blog Description </label>
                                    <textarea class="form-control" id="editor1" name="description" rows="5" placeholder="Please enter description">@if(isset($data)){{$data->blog_text}}@endif</textarea>
                                </div>
                            <!-- end col-->

                            <div class="form-group mb-3">
                                <label for="product-name">Meta Title<span class="text-danger">*</span></label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control" placeholder="Meta Title" value="@if(isset($data)){{$data->meta_title}}@endif" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Meta Description<span class="text-danger">*</span></label>
                                <input type="text" name="meta_desc" id="meta_desc" class="form-control" placeholder="Meta Description" value="@if(isset($data)){{$data->meta_desc}}@endif" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Meta Keywords<span class="text-danger">*</span></label>
                                <input type="text" name="meta_keyword" id="meta_keyword" class="form-control" placeholder="Meta Keywords" value="@if(isset($data)){{$data->meta_keyword}}@endif" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="product-name">Schema Script<span class="text-danger">*</span></label>
                                <textarea class="form-control"  name="schema_script" rows="3" placeholder="Please enter Schema Script">@if(isset($data)){{$data->schema_script}}@endif</textarea>
                            </div>  
                         </div> 

                    </div> <!-- end col-->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{route('blog.index')}}" class="btn w-sm btn-primary waves-effect waves-light">Back</a>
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
    <link href="{{asset('panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
    {{--<link href='https://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>--}}
    <!-- Footable css -->
    <link href="{{asset('panel/assets/libs/footable/footable.core.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
     <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
    
@endsection

@section('scriptsection')
     <script>
                        CKEDITOR.replace( 'editor1' );
                </script>
                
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
            if(e.which==27){ location.href='{{route('blog.index')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                {{--location.href='{{route('blog.create')}}';--}}
                {{--delete keys[78];--}}
                {{--delete keys[18];--}}
            }
        });

        $("#BLOGFORM").on('submit',(function(e) { //alert();
            if(e.isDefaultPrevented()){
            }else{ for ( instance in CKEDITOR.instances ) {
                      CKEDITOR.instances[instance].updateElement();
              }
                e.preventDefault();
                $.ajax({
                    url:@if(isset($data))'{{URL::route('blog.update',$data->id)}}'@else'{{URL::route('blog.store')}}'@endif, // Url to which the request is send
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
                                window.location.href = '{{route('blog.index')}}';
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
    </script>

@endsection
