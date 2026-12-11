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
                                        <button id="userId" type="button" class="btn btn-secondary waves-effect waves-light mb-2 mr-2"><i class="fas fa-plus-square mr-1"></i> Add Users</button>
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
                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="15">
                                <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Role</th>
                                        <th>Store ID</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Access</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1; ?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td class="text-center" width="2%"> {{$i}} </td>
                                                <td class="text-center" width="10%"> {{$dt->name}} </td>
                                                <td class="text-center" width="10%"> {{$dt->email}} </td>
                                                <td class="text-center" width="10%"> {{$dt->mobile}} </td>
                                                <td class="text-center" width="10%"> {{$dt->role}} </td>
                                                <td class="text-center" width="30%"> {{\App\Helper\Helper::getStoreName($dt->store_id)->title}} </td>
                                                <td width="5%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                                                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                    </div>
                                                </td>
                                                <td width="5%" class="text-center">
                                                    <button type="button" class="action-icon btn btn-icons TestimonialEdit" link="{{route('userlogin.edit',[$dt->id])}}"> <i class="mdi mdi-square-edit-outline mr-0"></i></button>
                                                    <!--<form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('userlogin.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form> -->
                                                </td>
                                                <td align="center">
                                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm addaccbtn" link="{{ route('useraccess.edit',[$dt->id]) }}" ><i class="fa fa-plus-circle"></i>&nbsp;Add Privilege</a>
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
    <a href="#user-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="user-modal" class="modal-demo" style="width: 960px !important;">

    </div>


    <a href="#access-modal" id="AccessId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="access-modal" class="modal-demo" style="width: 960px !important;">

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
    <!-- Plugins css -->
    <link href="{{asset('/panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
@endsection

@section('scriptsection')
    <!-- Plugins js -->
    <script src="{{asset('/panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
    <!-- Plugin js-->
    <script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
    <!-- Validation init js-->
    <script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
    <script>
        var keys={};
        $(document).keydown(function (e) {
            // Back Link
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#userId").click();
                delete keys[78];
            }
        });


        $(".status").on('change',function(e){
            $.post('{{route('userlogin.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        /////////////////////////////// Category  /////////////////////////////

        $("#userId").click(function (e) {
            $.get('{{route('userlogin.create')}}',function(data){
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

        $(".TestimonialEdit").click(function (e) {
            var url = ($(this).attr('link'));
            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

        $(".addaccbtn").click(function(){
            var url = ($(this).attr('link'));

            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#access-modal").html(data);
                $("#AccessId").click();
                setTimeout(function (e) {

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
                                window.location.href = '{{route('testimonial.index')}}';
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
