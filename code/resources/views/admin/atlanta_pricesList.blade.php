@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Atlanta Prices</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Manage Atlanta location service pricing.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a id="userId" href="{{URL::route('atlantaprice.create')}}" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Price
                    </a>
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
                                        <th>Services</th>
                                        <th>Name</th>
                                        <th>Rate</th>
                                        <!--<th>Status</th>-->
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
                                                <td class="text-center" width="10%"> {{$dt->title}} </td>
                                                <td class="text-center" width="10%"> {{$dt->rate}} </td>
                                                <!--<td width="5%" class="text-center">-->
                                                <!--    <div class="custom-control custom-switch">-->
                                                <!--        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>-->
                                                <!--        <label class="custom-control-label" for="status{{$dt->id}}"></label>-->
                                                <!--    </div>-->
                                                <!--</td>-->
                                                <td width="5%" class="text-center">
                                                    <a class="action-icon btn btn-icons offersEdit" href="{{route('atlantaprice.edit',[$dt->id])}}" title="Edit"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('atlantaprice.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons" title="Delete"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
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
                $("#userId")[0].click();
                delete keys[78];
            }
        }).keyup(function (e) {
            delete keys[e.which];
        });

        $(".status").on('change',function(e){
            $.post('{{route('atlanta.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            }).fail(function () {
                $.NotificationApp.send("Error !", "Unable to update status. Please try again.", "top-right", "#3b98b5", "error");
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
                            window.location.href = '{{route('atlantaprice.index')}}';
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
                    $.NotificationApp.send("Error !", "Unable to delete price. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>

@endsection
