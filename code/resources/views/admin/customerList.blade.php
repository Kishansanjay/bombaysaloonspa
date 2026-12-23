@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Wallet List</h4>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            @if(isset($error) && count($error) > 0)
                                <div class="alert alert-warning mb-3" role="alert">
                                    {{ implode(', ', $error) }}
                                </div>
                            @endif

                            <form id="SearchForm" method="post" action="{{ route('admin.walletSearch') }}">
                                @csrf
                                <div class="form-row align-items-center mb-3">
                                    <div class="form-group col-md-4 mb-md-0">
                                        <select class="form-control select2" name="appuser" id="appuser">
                                            <option value="">---Search Customer---</option>
                                            @foreach(\App\Helper\Helper::getUserAppName() as $st)
                                                <option value="{{$st->id}}">{{$st->firstname.' '.$st->lastname}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3 mb-0">
                                        <button type="submit" class="btn btn-info waves-effect waves-light">
                                            <i class="fe-search mr-1"></i> Search
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>FIRSTNAME</th>
                                        <th>LASTNAME</th>
                                        <th>EMAIL</th>
                                        <th>MOBILE</th>
                                        <th>REWARD POINT</th>
                                        <th>ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1;?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="2%" class="text-center">{{$i}}</td>
                                                <td width="5%" class="text-center">{{$dt->firstname}}</td>
                                                <td width="10%" class="text-center">{{$dt->lastname}}</td>
                                                <td width="5%" class="text-center">{{$dt->email}}</td>
                                                <td width="5%" class="text-center">{{$dt->mobile}}</td>
                                                <td width="5%" class="text-center">{{\App\Helper\Helper::getUserAvlPoint($dt->id)}}</td>

                                                <td width="5%" class="text-center">
                                                    <a href="{{route('wallet.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton" title="View Wallet"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>
                                                </td>
                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>

                            @if(isset($data))
                                <div class="d-flex justify-content-end mt-3">
                                    {{ $data->links() }}
                                </div>
                            @endif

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
        $(".select2").select2();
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
                                //window.location.href = '{{route('signin.index')}}';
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
