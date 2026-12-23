@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Wallet List</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Track customer wallet transactions and reward points.</p>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-centered table-bordered mb-0">
                                    <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>DATE</th>
                                        <th>USERNAME</th>
                                        <th>SERVICES</th>
                                        <th>REWARD POINT</th>
                                        <th>TYPE</th>
                                        <th>ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1;?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            @php
                                                $userData = \App\Helper\Helper::getUserData($dt->user_id);
                                                $serviceIds = json_decode($dt->service, true);
                                                $serviceNames = [];
                                                if (is_array($serviceIds)) {
                                                    foreach ($serviceIds as $st) {
                                                        $svc = \App\Helper\Helper::getServicesName($st);
                                                        if ($svc && isset($svc->title)) {
                                                            $serviceNames[] = $svc->title;
                                                        }
                                                    }
                                                }
                                            @endphp
                                            <tr>
                                                <td width="2%" class="text-center">{{$i}}</td>
                                                <td width="5%" class="text-center">{{$dt->created_at}}</td>
                                                <td width="10%" class="text-center">{{ $userData ? trim($userData->firstname.' '.$userData->lastname) : '-' }}</td>
                                                <td width="15%" class="text-center">
                                                    {{ count($serviceNames) ? implode(', ', $serviceNames) : '-' }}
                                                </td>
                                                <td width="5%" class="text-center">{{$dt->amount}}</td>
                                                <td width="5%" class="text-center">{{$dt->cashtype}}</td>

                                                <td width="5%" class="text-center">
                                                    <a href="{{route('signin.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton" title="Edit"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>

                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('signin.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons" title="Delete"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $data->links() }}
                            </div>

                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->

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
            }).fail(function () {
                $.NotificationApp.send("Error !", "Unable to update status. Please try again.", "top-right", "#3b98b5", "error");
            });
        });

        var keys={};
        $(document).keydown(function (e) {
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#ModalButtonId").click();
                delete keys[78];
                delete keys[18];
            }
        }).keyup(function (e) {
            delete keys[e.which];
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
                error: function() {
                    $btn.prop('disabled', false);
                    $.NotificationApp.send("Error !", "Unable to delete wallet entry. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });

        setTimeout(function(){
            location.reload();
        },1000*40);
    </script>

@endsection
