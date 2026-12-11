@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <br>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-lg-8">

                                </div>
                                <div class="col-lg-4">
                                    <div class="text-lg-right">
                                        <button id="TestId" type="button" class="btn btn-secondary waves-effect waves-light mb-2 mr-2"><i class="fas fa-plus-square mr-1"></i> Add Reward Point</button>
                                    </div>
                                </div><!-- end col-->
                            </div>

                            <div class="mb-2">
                                <div class="row">
                                    <div class="col-12 text-sm-center form-inline">
                                        <div class="form-group mr-2">
                                            <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                                <option value="">Show all</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
{{--                                <table class="table table-centered table-bordered mb-0">--}}
                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="30">
                                <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Services</th>
                                        <th>Point</th>
                                        <th>Value</th>
                                        <th>Valid From</th>
                                        <th>Valid To</th>
                                        <th>Offer Code</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1; ?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="3%" class="text-center"> {{$i}} </td>
                                                {{--                                                <td width="10%"> {{$dt->store_no}} </td>--}}
                                                <td width="20%" class="text-center">
                                                <?php
                                                    $stitle = \App\Helper\Helper::getServicesName($dt->service); 
                                                    if(count($stitle)>0){
                                                        echo $stitle[0]->title;
                                                    }
                                                ?>
                                                </td>
                                                <td width="10%" class="text-center"> {{$dt->point." Point"}} </td>
                                                <td width="10%" class="text-center"> {{$dt->value}} </td>
                                                <td width="10%" class="text-center"> {{$dt->ValidFrom}} </td>
                                                <td width="10%" class="text-center"> {{$dt->ValidTo}} </td>
                                                <td width="10%" class="text-center"> {{$dt->OfferCode}} </td>
                                                <td width="5%" class="text-center">
                                                    <button type="button" class="action-icon btn btn-icons rewardEdit" link="{{route('reward.edit',[$dt->id])}}"> <i class="mdi mdi-square-edit-outline mr-0"></i></button>
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('reward.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="13">
                                            <div class="text-right">
                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>

{{--                            <ul class="pagination pagination-rounded justify-content-end my-2"></ul>--}}

                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->
    {{------------------------------------Modal------------------------------------------------}}

    {{----------------------------------------Category Modal---------------------------------}}
    <a href="#test-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"  ></a>
    <div id="test-modal" class="modal-demo" >

    </div>

@endsection
@section('stylesheetsection')
    <style>
        .subcategory{
            cursor: pointer;
        }
        .dropify-wrapper {
            height: 135px !important;
        }
    </style>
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
    <!-- Plugin js-->
    <script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
    <!-- Validation init js-->
    <script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
    <script>
        //$('.select2').select2();
        var keys={};
        $(document).keydown(function (e) {
            // Back Link
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#TestId").click();
                delete keys[78];
            }
        });

        /////////////////////////////// Category  /////////////////////////////

        $("#TestId").click(function (e) {
            $.get('{{route('reward.create')}}',function(data){
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

        $(".rewardEdit").click(function (e) {
            var url = ($(this).attr('link'));
            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#test-modal").html(data);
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
                                window.location.href = '{{route('reward.index')}}';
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
