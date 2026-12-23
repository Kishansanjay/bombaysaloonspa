@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Career List</h4>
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
                                <table id="demo-foo-filtering" class="table table-bordered table-hover toggle-circle mb-0" data-page-size="50">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>APPLY FOR</th>
                                        <th>NAME</th>
                                        <th>CITY</th>
                                        <th>STATE</th>
                                        <th>MOBILE</th>
                                        <th>EDUCATION</th>
                                        <th>GRADUATE</th>
                                        <th>APPLY DATE</th>
                                        <th>ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1;?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="2%" class="text-center">{{$i}}</td>
                                                <td width="10%" class="text-center">{{$dt->VacancyName}}</td>
                                                <td width="10%" class="text-center">{{$dt->fname.' '.$dt->lname}}</td>
                                                <td width="5%" class="text-center">{{$dt->city}}</td>
                                                <td width="5%" class="text-center">{{$dt->state}}</td>
                                                <td width="5%" class="text-center">{{$dt->homephone}}</td>
                                                <td width="10%" class="text-center">{{$dt->Education}}</td>
                                                <td width="5%" class="text-center">{{$dt->Graduate}}</td>
                                                <td width="5%" class="text-center">{{$dt->date}}</td>

                                                <td width="5%" class="text-center text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-success waves-effect waves-light modalView" link="{{route('career.edit',[$dt->id])}}" data-toggle="modal" data-target=".bs-example-modal-lg" title="View / Print"><i class="mdi mdi-printer"></i></button>

                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('career.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons" title="Delete"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>

                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="10">
                                            <div class="text-right">
                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <!--<ul class="pagination pagination-rounded justify-content-end my-2">

                            </ul> -->

                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->

    {{----------------------------------------Category Modal---------------------------------}}
    {{--    <a href="#app-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>--}}
    {{--    <div id="app-modal" class="modal-demo ">--}}

    {{--    </div>--}}

    <!--  Modal content for the above example -->
    <div class="modal fade bs-example-modal-lg" id="CustomId" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" id="test-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Career Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fa fa-spinner fa-spin mr-1"></i> Loading details...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->




@endsection
@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{asset('/panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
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

        $(".status").on('change',function(e){
            $.post('{{route('signin.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        var keys={};
        $(document).keydown(function (e) {
            //alert(e.which);
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#ModalButtonId").click();
                delete keys[78];
                delete keys[18];
            }
        });

        $(document).on('click', '.modalView', function (e) {
            var url = $(this).attr('link');
            $("#test-modal").html(
                '<div class="modal-content">' +
                    '<div class="modal-header"><h4 class="modal-title">Career Details</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>' +
                    '<div class="modal-body text-center py-4"><i class="fa fa-spinner fa-spin mr-1"></i> Loading details...</div>' +
                    '<div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Close</button></div>' +
                '</div>'
            );
            $.get(url, {'_token':'{{csrf_token()}}'}, function(data){
                $("#test-modal").html(data);
                setTimeout(function () {
                    $("#name").focus();
                }, 300);
            }).fail(function(){
                $("#test-modal").html(
                    '<div class="modal-content">' +
                        '<div class="modal-header"><h4 class="modal-title">Career Details</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>' +
                        '<div class="modal-body text-danger text-center py-4">Failed to load career details. Please try again.</div>' +
                        '<div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Close</button></div>' +
                    '</div>'
                );
            });
        });

        /////////////////////////////////////// Delete Form ///////////////////////////////////////
        $(document).on('submit', '.DELETEFORM', function(e) {
            if(!e.isDefaultPrevented())
            {
                if(!confirm('Are sure you want to delete ?')){
                    return false;
                }
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                var url = $form.find("input[name=url]").val();
                e.preventDefault();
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
                                window.location.href = '{{route('career.index')}}';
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
                        $.NotificationApp.send("Error !", "Something went wrong. Please try again.", "top-right", "#3b98b5", "error");
                    }
                });
            }
        });
    </script>

@endsection
