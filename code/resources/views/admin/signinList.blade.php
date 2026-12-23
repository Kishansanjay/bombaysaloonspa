@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">SignIn List</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('today.signinlist') }}" class="btn btn-light border waves-effect">
                        <i class="fe-clock mr-1"></i> Today's SignIn
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-row align-items-end mb-3">
                                <div class="form-group col-md-2">
                                    <label for="from_date" class="col-form-label">FROM DATE <span class="text-danger">*</span></label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="{{date("Y-m-01")}}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="to_date" class="col-form-label">TO DATE <span class="text-danger">*</span></label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="{{date("Y-m-t")}}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="store" class="col-form-label">STORE</label>
                                    <select class="form-control" name="store" id="store">
                                        <option value="">---Select Store---</option>
                                        @foreach(\App\Helper\Helper::getStoreList() as $st)
                                            <option value="{{$st->id}}">{{$st->title}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-3">
                                    <button type="button" class="btn btn-info waves-effect waves-light dateSearch">
                                        <i class="fe-search mr-1"></i> Search
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive" id="Loaddata">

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

        var all = [];
        $(document).on('click','.dateSearch',function(e){
            var $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Searching...');
            var date1 = $("#from_date").val();
            var date2  = $("#to_date").val();
            var storeid  = $("#store").val();
            var arr2 = [];
            arr2.push(date1);
            arr2.push(date2);
            fetch_data(1,'storeid',arr2,storeid);
            all.length=0;
            all.push('storeid'); all.push(arr2); all.push(storeid);
        });

        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            fetch_data(page,all[0],all[1],all[2]);
        });

        function fetch_data(page,text,filter,storeid) {
            var url = window.location.href.split('?')[0];
            url = url.replace('signin','');
            $.ajax({
                url: url+"signin/pagination/fetch_data?page=" + page +"&text="+text+"&filter="+filter+"&storeid="+storeid,
                success: function (data) {
                    $('#Loaddata').html(data);
                },
                error: function () {
                    $.NotificationApp.send("Error !", "Failed to load sign-in records.", "top-right", "#3b98b5", "error");
                },
                complete: function () {
                    $('.dateSearch').prop('disabled', false).html('<i class="fe-search mr-1"></i> Search');
                }
            });
        }
        //fetch_data(1,'','','');

        var date1 = $("#from_date").val();
        var date2  = $("#to_date").val();
        var storeid  = $("#store").val();
        var arr2 = [];
        arr2.push(date1);
        arr2.push(date2);
        // alert(arr2);
        fetch_data(1,'storeid',arr2,storeid);
        all.length=0;
        all.push('storeid'); all.push(arr2); all.push(storeid);





        // setTimeout(function(){
        //     location.reload();
        // },1000*40);
    </script>

@endsection
