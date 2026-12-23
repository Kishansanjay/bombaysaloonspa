@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Appointment List</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('appointment.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Appointments
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="table-responsive">
                                @foreach ($yearlyTotal as $year => $monthlyTotals)
                                    <h5 class="font-weight-semibold mt-2 mb-3">{{ $year }}</h5>
                                    <table class="table table-centered table-bordered table-hover mb-4">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Month</th>
                                                <th>Total Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($monthlyTotals as $month => $totalAmount)
                                                <tr>
                                                    <td>{{ $month }}</td>
                                                    <td>{{ $totalAmount }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endforeach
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
    <a href="#app-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="app-modal" class="modal-demo">

    </div>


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
            $.post('{{route('appointment.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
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

        {{--$(".AppEdit").click(function (e) {--}}
        {{--    var url = ($(this).attr('link'));--}}
        {{--    $.get(url,{'_token':'{{csrf_token()}}'},function(data){--}}
        {{--        $("#app-modal").html(data);--}}
        {{--        $("#CustomId").click();--}}
        {{--        setTimeout(function (e) {--}}
        {{--            $("#name").focus();--}}
        {{--        },1000);--}}
        {{--    });--}}
        {{--});--}}

        var all = [];
        $(document).on('click','.dateSearch',function(e){
            $("#btnsearch1").text("Searching....");
            var date1 = $("#from_date").val();
            var date2  = $("#to_date").val();
            var storeid  = $("#store").val();
            var st = $("#type").val();
            var cust = $("#customer").val();
            var c_check = $.isNumeric(cust);
            if(c_check==true){
                var stype = "mobile";
            }else{
                var stype = "customer";
            }
            var arr2 = [];
            arr2.push(date1);
            arr2.push(date2);
            // alert(arr2);
            fetch_data(1,'storeid',arr2,storeid,st,cust,stype);
            //console.log(1,'storeid',arr2,storeid,st,cust,stype);
            all.length=0;
            all.push('storeid'); all.push(arr2); all.push(storeid); all.push(st); all.push(cust); all.push(stype);
            $("#btnsearch1").text('Search');
        });

        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            fetch_data(page,all[0],all[1],all[2],all[3],all[4],all[5]);
            $("#cpage").val(page);
        });

        function fetch_data(page,text,filter,storeid,status,customer,stype) {
            var url = window.location.href.split('?')[0];
            url = url.replace('appointment','');
            $.ajax({
                url: url+"appointment/pagination/fetch_data?page=" + page +"&text="+text+"&filter="+filter+"&storeid="+storeid+"&status="+status+"&customer="+customer+"&stype="+stype,
                success: function (data) {
                    $('#Loaddata').html(data);
                },
                error: function () {
                    $.NotificationApp.send("Error !", "Failed to load appointment data.", "top-right", "#3b98b5", "error");
                }
            });
        }

        if ($('#Loaddata').length) {
            var date1 = $("#from_date").val();
            var date2  = $("#to_date").val();
            var storeid  = $("#store").val();
            var st = $("#type").val();
            var cust = $("#customer").val();
            var c_check = $.isNumeric(cust);
            if(c_check==true){
                var stype = "mobile";
            }else{
                var stype = "customer";
            }

            var arr2 = [];
            arr2.push(date1);
            arr2.push(date2);
            fetch_data(1,'storeid',arr2,storeid,st,cust,stype);
            all.length=0;
            all.push('storeid'); all.push(arr2); all.push(storeid); all.push(st); all.push(cust); all.push(stype);
        }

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
                                window.location.href = '{{route('appointment.index')}}';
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
