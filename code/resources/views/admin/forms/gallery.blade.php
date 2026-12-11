@extends('admin.layout.app')

@section('content')

    <div class="wrapper">
        <div class="container-fluid">
            <form id="PRODUCTFORM" class="needs-validation" enctype="multipart/form-data">
                @if(isset($data))@method('PUT')@endif
                <br>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                            <div class="form-group mb-3">
                                <label for="product-category">Main Categories <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="main_category" name="main_category">
                                    <option value="">--Select MainCategory--</option>
                                    @foreach(\App\Helper\Helper::getMainCategoryList() as $mt)
                                        <option value="{{$mt->id}}" @if(isset($data)) @if($data->category == $mt->id) selected @endif @endif>{{$mt->title}}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div> <!-- end card-box -->

                        {{--Video Link--}}
                        <!--<div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-1 bg-light p-2">Link</h5>
                            <br>
                            <div class="form-group mb-1 row">
                                <div class="col-sm-12">
                                    <label for="meta_title">Video Link</label>
                                    <input type="text" class="form-control" id="vlink" name="vlink" placeholder="Enter Link" value="@if(isset($data)){{$data->vlink}}@endif">
                                </div>
                            </div>
                        </div> -->

                    </div> <!-- end col -->

                    <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Product Images [size(570x660)]</h5>

                            <div class="dropzone" id="myAwesomeDropzone">
                                @csrf
                                <div class="fallback text-center">
                                    {{--<input name="files[]" type="file" id="file" multiple  />--}}
                                    @if(isset($data))
                                        <?php $im = json_decode($data->image); ?>
                                        <input name="files[]" type="file" id="file" multiple @if(empty($im)) required @endif/>
                                    @else
                                        <input name="files[]" type="file" id="file" multiple required/>
                                    @endif
                                </div>

                                <div class="dz-message needsclick text-center" >
                                    <div id="previewImage">
                                        @if(isset($data) && !empty($data->image))
                                            @foreach(json_decode($data->image) as $fkey => $fvalue)
                                                <div id="ProductDiv{{$fkey}}">
                                                    <img class="product-images" src="{{asset('uploads/gallery')}}/{{$fvalue}}"  for="productIcon{{$fkey}}">
                                                    <span id="previmg"><i class="fa fa-times productIcon" position="{{$fkey}}" id="productIcon{{$fkey}}" product_id="{{$data->id}}" image="{{$fvalue}}"></i></span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div id="output">
                                        @if(isset($data) && !empty($data->image))

                                        @else
                                            <i class="h1 text-muted dripicons-cloud-upload"></i>
                                            <h3>Drop files here or click to upload.</h3>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div> <!-- end col-->
                    </div>

                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{route('gallery.index')}}" class="btn w-sm btn-primary waves-effect waves-light">Back</a>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </form>
        </div> <!-- end container -->
    </div>

@endsection


@section('stylesheetsection')
    <style>
        #output{
            max-height: 50px;
            display: inline-flex;
        }
        #previewImage {
            display: inline-block;
            width: 100%;
            height: 150px;
        }
        #previewImage > div{
            margin-right: 5px;
            display: inline-grid;
            max-height: 60px;
        }
        #previewImage .product-images{
            border: 1px solid #dadada;
            border-radius: 5px;
            height: 60px;
            width: auto;
        }
        .productIcon{
            position: relative;
            bottom: 12px;
            right: -2px;
            cursor: pointer;
            width: 15px;
            background: #f2556c;
            color: #fff;
            border-radius: 15px;
            font-size: 8px;
            height: 15px;
            line-height: 15px;
            display: none;
        }
        #previewImage .product-images:hover ~ #previmg{
            display: initial;
        }
        #previewImage .product-images:hover ~ #previmg .productIcon{
            display: inline-block;
            z-index: 1010;
        }
        .productIcon:hover{
            display: inline-block;
        }
        #previewImage {
            overflow: auto;
        }



        /* bootstrap-tagsinput.css file - add in local */

        .bootstrap-tagsinput {
            background-color: #fff;
            border: 1px solid #ccc;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
            display: inline-block;
            padding: 4px 6px;
            color: #555;
            vertical-align: middle;
            border-radius: 4px;
            max-width: 100%;
            line-height: 22px;
            cursor: text;
        }
        .bootstrap-tagsinput input {
            border: none;
            box-shadow: none;
            outline: none;
            background-color: transparent;
            padding: 0 6px;
            margin: 0;
            width: auto;
            max-width: inherit;
        }
        .bootstrap-tagsinput.form-control input::-moz-placeholder {
            color: #777;
            opacity: 1;
        }
        .bootstrap-tagsinput.form-control input:-ms-input-placeholder {
            color: #777;
        }
        .bootstrap-tagsinput.form-control input::-webkit-input-placeholder {
            color: #777;
        }
        .bootstrap-tagsinput input:focus {
            border: none;
            box-shadow: none;
        }
        .bootstrap-tagsinput .tag {
            margin-right: 2px;
            color: white;
        }
        .bootstrap-tagsinput .tag [data-role="remove"] {
            margin-left: 8px;
            cursor: pointer;
        }
        .bootstrap-tagsinput .tag [data-role="remove"]:after {
            content: "x";
            padding: 0px 2px;
        }
        .bootstrap-tagsinput .tag [data-role="remove"]:hover {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        .bootstrap-tagsinput .tag [data-role="remove"]:hover:active {
            box-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
        }
        .label-info {
            background-color: #5bc0de;
        }
        .label {
            display: inline;
            padding: .2em .6em .3em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25em;
        }
    </style>
    <!-- Plugins css-->
    {{--    <link href="{{asset('panel/assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />--}}
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{asset('panel/assets/libs/summernote/summernote-bs4.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
@endsection

@section('scriptsection')
    <!-- Summernote js -->
    <script src="{{asset('panel/assets/libs/summernote/summernote-bs4.min.js')}}"></script>
    <script src="{{asset('panel/assets/js/pages/form-summernote.init.js')}}"></script>
    <!-- Select2 js-->
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Dropzone file uploads-->
    <script src="{{asset('panel/assets/libs/dropzone/dropzone.min.js')}}"></script>


    <script>

        var keys={};
        $(document).keydown(function (e) {
            // Back Link
            //alert(e.which);
            if(e.which==27){ location.href='{{route('gallery.index')}}'; }
            if(e.which==118){ $("#AddSpecification").click(); }
            if(e.which==119){ $("#AddQty").click(); }
            if(e.which==120){ $("#AddQtySchool").click(); }
            // Shortcut Link
            keys[e.which] = true;
            // if(keys[18] && keys[78]){
            //     $("#ModalButtonId").click();
            //     delete keys[78];
            //     delete keys[18];
            // }
        });

        $('#policy').on('change', function() {
            // alert( this.value );
            if(this.value == "return") {
                $('#ptype').show();
            } else {
                $('#ptype').hide();
            }
        });

        $("#PRODUCTFORM").on('submit',(function(e) { //alert();
            if(e.isDefaultPrevented()){
            }else{
                // $("#description").val(CKEDITOR.instances.editor1.getData());
                e.preventDefault();
                $.ajax({
                    url:@if(isset($data))'{{URL::route('gallery.update',$data->id)}}'@else'{{URL::route('gallery.store')}}'@endif, // Url to which the request is send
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
                                window.location.href = '{{route('gallery.index')}}';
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


        // File Uploading
        function handleFileSelect() {
            //Check File API support
            if (window.File && window.FileList && window.FileReader) {
                var files = event.target.files; //FileList object
                var output = document.getElementById("output");
                output.innerHTML='';
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    //Only pics
                    if (!file.type.match('image')) continue;
                    var picReader = new FileReader();
                    picReader.addEventListener("load", function (event) {
                        var picFile = event.target;
                        var div = document.createElement("div");
                        div.innerHTML = "<img class='product-images'  height='75' src='" + picFile.result + "'" + "title='" + picFile.name + "'/>";
                        output.insertBefore(div, null);
                    });
                    //Read the image
                    picReader.readAsDataURL(file);
                }
            } else {
                console.log("Your browser does not support File API");
            }
        }
        document.getElementById('file').addEventListener('change', handleFileSelect, false);

        $(".productIcon").on('click',function (e) {
            var p = $(this).attr('position');
            if(confirm('Are you sure to remove Image ???')) {
                $.post('{{route("product.image")}}', {
                    '_token': '{{csrf_token()}}',
                    'product_id': $(this).attr('product_id'),
                    'image': $(this).attr('image')
                }, function (data) {
                    if (data['status']) {

                        $("#ProductDiv"+p).remove();
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                    } else {
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }
                    }
                });
            }
        });
    </script>
@endsection
