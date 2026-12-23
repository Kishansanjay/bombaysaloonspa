@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Store Admins</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Manage store administrators, account statuses, and access privileges.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <button id="userId" type="button" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Users
                    </button>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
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
                                            @php $store = \App\Helper\Helper::getStoreName($dt->store_id); @endphp
                                            <tr>
                                                <td class="text-center" width="2%"> {{$i}} </td>
                                                <td class="text-center" width="10%"> {{$dt->name}} </td>
                                                <td class="text-center" width="10%"> {{$dt->email}} </td>
                                                <td class="text-center" width="10%"> {{$dt->mobile}} </td>
                                                <td class="text-center" width="10%"> {{$dt->role}} </td>
                                                <td class="text-center" width="30%"> {{ $store ? $store->title : '-' }} </td>
                                                <td width="5%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                                                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                    </div>
                                                </td>
                                                <td width="5%" class="text-center">
                                                    <button type="button" class="action-icon btn btn-icons TestimonialEdit" link="{{route('userlogin.edit',[$dt->id])}}" title="Edit"> <i class="mdi mdi-square-edit-outline mr-0"></i></button>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm addaccbtn" link="{{ route('useraccess.edit',[$dt->id]) }}"><i class="fa fa-plus-circle"></i>&nbsp;Add Privilege</a>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="9">
                                            <div class="text-right">
                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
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
    <div id="user-modal" class="modal-demo" style="width: 960px !important; max-width: 95vw !important;">

    </div>


    <a href="#access-modal" id="AccessId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="access-modal" class="modal-demo" style="width: 960px !important; max-width: 95vw !important;">

    </div>

@endsection
@section('stylesheetsection')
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
        }).keyup(function (e) {
            delete keys[e.which];
        });

        $(".status").on('change',function(e){
            $.post('{{route('userlogin.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            }).fail(function () {
                $.NotificationApp.send("Error !", "Unable to update status. Please try again.", "top-right", "#3b98b5", "error");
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
        $(".DELETEFORM").on('submit',function(e) {
            e.preventDefault();
            if(!confirm('Are sure you want to delete ?')){
                return false;
            }
            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var url = $form.find("input[name=url]").val();
            $btn.prop('disabled', true);

            $.ajax({
                url:url,
                type: "POST",
                data:new FormData(this),
                contentType: false,
                cache:false,
                processData:false,
                success: function(data)
                {
                    if(data['status']){
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        setTimeout(function(e){
                            window.location.href = '{{route('userlogin.index')}}';
                        },1000);
                    }else{
                        $btn.prop('disabled', false);
                        if(data['statusCode']=='101'){
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }else if(data['statusCode']=='102'){
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        }else{
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    $.NotificationApp.send("Error !", "Unable to delete user. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>

@endsection
