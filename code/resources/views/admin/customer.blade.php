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
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">Customer Info</h5>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="product-name">UserName <span class="text-danger"></span></label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="name" value="@if(isset($data)){{$data->firstname}}@endif" readonly>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="product-name">Mobile No. <span class="text-danger"></span></label>
                                    <input type="text" name="mobile" id="mobile" class="form-control"  value="@if(isset($data)){{$data->mobile}}@endif" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="product-name">Email <span class="text-danger"></span></label>
                                    <input type="text" name="date" id="date" class="form-control" placeholder="Blog Title" value="@if(isset($data)){{$data->email}}@endif" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="product-name">Available Points <span class="text-danger"></span></label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="name" value="@if(isset($data)){{\App\Helper\Helper::getUserAvlPoint($data->id)}}@endif" readonly>
                                </div>
                            </div>

                        </div> <!-- end card-box -->

                    </div> <!-- end col -->
                </div>



                <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-lg-12">
                                            <div class="header-section mb-0">
                                                <h4>Wallet List</h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-centered table-bordered mb-0" >
                                            {{--                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50">--}}
                                            <thead class="thead">
                                            <tr>
                                                <th>#</th>
                                                <th>DATE</th>
                                                <th>USERNAME</th>
                                                <th>SERVICES</th>
                                                <th>REWARD POINT</th>
                                                <th>TYPE</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php $i=1;?>
                                            @if(isset($wallet))
                                                @foreach($wallet as $dt)
                                                    <tr>
                                                        <td width="2%" class="text-center">{{$i}}</td>
                                                        <td width="5%" class="text-center">{{$dt->created_at}}</td>
                                                        <td width="10%" class="text-center">{{\App\Helper\Helper::getUserData($dt->user_id)->firstname.' '.\App\Helper\Helper::getUserData($dt->user_id)->lastname}}</td>
                                                        <td width="15%" class="text-center">
                                                            @if($dt->cashtype == 'Credit')
                                                            @foreach(json_decode($dt->service, true) as $st)
                                                                {{\App\Helper\Helper::getServicesName($st)->title.' ,'}}
                                                            @endforeach
                                                            @endif
                                                        </td>
                                                        <td width="5%" class="text-center">{{$dt->amount}}</td>
                                                        <td width="5%" class="text-center">
                                                            @if($dt->cashtype=='Credit')
                                                                <span class="badge bg-soft-success text-success">{{$dt->cashtype}}</span>
                                                            @else
                                                                <span class="badge bg-soft-danger text-danger">{{$dt->cashtype}}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <?php $i++;?>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    <ul class="pagination pagination-rounded justify-content-end my-2">
                                        {{ $wallet->links() }}
                                    </ul>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>


                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
{{--                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>--}}
                            <a href="{{route('wallet.index')}}" class="btn w-sm btn-primary waves-effect waves-light">Back</a>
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
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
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
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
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

        $('.select2').select2();

        $("#BLOGFORM").on('submit',(function(e) { //alert();
            if(e.isDefaultPrevented()){
            }else{
                e.preventDefault();
                $.ajax({
                    url:@if(isset($data))'{{URL::route('signin.update',$data->id)}}'@endif, // Url to which the request is send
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
