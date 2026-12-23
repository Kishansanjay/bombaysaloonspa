@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Today's SignIn List</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('signin.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-list mr-1"></i> All SignIn List
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>CHECKIN DATE</th>
                                        <th>NAME</th>
                                        <th>ZIPCODE</th>
                                        <th>MOBILE</th>
                                        <th>APPT</th>
                                        <th>SERVICES</th>
                                        <th>KNOWN US FROM</th>
                                        <th>REQUESTED STYLIST</th>
                                        <th>SERVICE STYLIST</th>
                                        <th>STORE</th>
                                        <th>STATUS</th>
                                        <th>ACTION</th>
                                        <th>PRINT</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i=1;?>
                                        @if(isset($data1))
                                            @foreach($data1 as $dt)
                                            <tr>
                                                <td width="2%" class="text-center">{{$i}}</td>
                                                <td width="5%" class="text-center">{{date('d-m-Y', strtotime($dt->res_date)).' '.$dt->res_time}}</td>
                                                <td width="10%" class="text-center">{{$dt->name}}</td>
                                                <td width="5%" class="text-center">{{$dt->zipcode}}</td>
                                                <td width="5%" class="text-center">{{$dt->phone_number}}</td>
                                                <td width="2%" class="text-center"></td>
                                                <td width="15%" class="text-center">
                                                    @foreach((json_decode($dt->new_services, true) ?? []) as $st)
                                                        <?php
                                                        $stname = \App\Helper\Helper::getServicesName($st);
                                                        if(count($stname)>0)
                                                        {
                                                            echo $stname[0]->title;
                                                        }
                                                        ?>
                                                        <br>
                                                    @endforeach
                                                </td>
                                                <td width="5%" class="text-center">{{$dt->howknow}}</td>
                                                <td width="5%" class="text-center">{{$dt->stylist}}</td>
                                                <td width="5%" class="text-center"></td>
                                                <td width="3%" class="text-center">{{ optional(\App\Helper\Helper::getStoreName($dt->store))->store_no }}</td>
                                                <td width="3%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->userID==1) checked @endif>
                                                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                    </div>
                                                </td>
                                                <td width="5%" class="text-center text-nowrap">
                                                    <a href="{{route('signin.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton" title="Edit"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>

                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('signin.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons" title="Delete"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                                <td width="2%" class="text-center">
                                                    <a href="{{ route('signinPrint',[$dt->id]) }}" target="_blank" class="btn btn-sm btn-info waves-effect waves-light" title="Print"><i class="mdi mdi-printer"></i></a>
                                                </td>
                                            </tr>
                                            <?php $i++;?>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end mt-3">
                                {{ $data1->links() }}
                            </div>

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

        $(document).on('change', '.status', function(e){
            $.post('{{route('signin.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to update status.", "top-right", "#3b98b5", "error");
            });
        });

        var keys={};
        $(document).keydown(function (e) {
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#ModalButtonId").click();
                delete keys[78];
                delete keys[18];
            }
        });

        $(".DELETEFORM").on('submit', function(e) {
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
                                window.location.href = '{{route('signin.index')}}';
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
                    error: function(data){
                        $btn.prop('disabled', false);
                        $.NotificationApp.send("Error !", "Something went wrong. Please try again.", "top-right", "#3b98b5", "error");
                    }
                });
            }
        });


        setTimeout(function(){
            location.reload();
        },1000*40);
    </script>

@endsection
