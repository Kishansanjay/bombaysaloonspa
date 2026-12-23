@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Services</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Manage salon services, pricing, discounts, and reward points.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <button id="serviceId" type="button" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Services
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
                                        <th>Main Services</th>
                                        <th>Services</th>
                                        <th>Price</th>
                                        <th>Discount</th>
                                        <th>Reward Point</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1; ?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                        @php $mainCat = \App\Helper\Helper::getMainCategoryName($dt->serviceID); @endphp
                                        <tr>
                                            <td class="text-center" width="2%"> {{$i}} </td>
                                            <td class="text-center" width="10%"> {{ $mainCat ? $mainCat->title : '-' }} </td>
                                            <td class="text-center" width="20%"> {{$dt->title}} </td>
                                            <td class="text-center" width="5%"> {{'$'.$dt->rate.' '.$dt->suffix}} </td>
                                            <td class="text-center" width="5%"> {{$dt->discount}} </td>
                                            <td class="text-center" width="5%"> {{$dt->reward_point}} </td>
                                            <td class="text-center" width="5%">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                                                    <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                </div>
                                            </td>
                                            <td width="5%" class="text-center">
                                                <button type="button" class="action-icon btn btn-icons serviceEdit" link="{{route('service.edit',[$dt->id])}}" title="Edit"> <i class="mdi mdi-square-edit-outline mr-0"></i></button>
                                                <form class="DELETEFORM" style="display:inline-block;">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="url" value="{{URL::route('service.destroy',$dt->id)}}">
                                                    <button type="submit" class="action-icon btn btn-icons" title="Delete"><i class="mdi mdi-delete mr-0"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @endforeach
                                    @endif

                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="8">
                                            <div class="text-right">
                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div> <!-- end .table-responsive-->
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
                $("#serviceId").click();
                delete keys[78];
            }
        }).keyup(function (e) {
            delete keys[e.which];
        });

        $(".status").on('change',function(e){
            $.post('{{route('service.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            }).fail(function () {
                $.NotificationApp.send("Error !", "Unable to update status. Please try again.", "top-right", "#3b98b5", "error");
            });
        });

        /////////////////////////////// Category  /////////////////////////////

        $("#serviceId").click(function (e) {
            $.get('{{route('service.create')}}',function(data){
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

        $(".serviceEdit").click(function (e) {
            var url = ($(this).attr('link'));
            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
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
                            window.location.href = '{{route('service.index')}}';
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
                    $.NotificationApp.send("Error !", "Unable to delete service. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>

@endsection
