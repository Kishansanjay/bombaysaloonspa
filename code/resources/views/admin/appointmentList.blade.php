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
                                <div class="col-lg-12">
                                    <div class="header-section mb-0">
                                        <h4>Appointment List</h4>
                                    </div>
                                </div>
                            </div>



                            <div class="form-group row">
                                <div class="col-md-2">
                                    <label for="inputCity" class="col-form-label">FROM DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="{{date("Y-m-d")}}" required>
                                </div>
                                <div class="col-md-2">
                                    <label for="inputZip" class="col-form-label">TO DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="{{date("Y-m-t")}}" required>
                                </div>
                                <div class="col-md-2">
                                    <label for="inputZip" class="col-form-label">STORE</label>
                                    <select class="form-control" name="store" id="store">
                                        <option value="">---Select Store---</option>
                                        @foreach(\App\Helper\Helper::getStoreList() as $st)
                                            <option value="{{$st->id}}">{{$st->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="inputZip" class="col-form-label">STATUS</label>
                                    <select class="form-control aptType" name="type" id="type" required style="cursor: pointer;">
                                        <option value="">---ALL---</option>
                                        <option value="Confirm">Confirm</option>
                                        <option value="Change">Change</option>
                                        <option value="Cancel">Cancel</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                    <input type="hidden" name="" id="cpage">
                                </div>

                                <div class="col-md-2">
                                    <label for="inputZip" class="col-form-label">Customer</label>
                                    <select class="form-control select2" name="customer" id="customer" required style="cursor: pointer;">
                                        <option value="">---ALL---</option>
                                        @foreach($cdata as $cd)
                                        <?php
                                            $name = $cd->name." ".$cd->l_name; 
                                         ?>
                                            <option value="{{$name}}">{{$name}}</option>
                                        @endforeach
                                        @foreach($mdata as $mt)
                                            <option value="{{$mt->phone_number}}">{{$mt->phone_number}} [{{ $mt->name}} {{ $mt->l_name}}]</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="" id="cpage">
                                </div>

                                
                                <div class="col-md-2" style="margin: 27px 0px 0px 0px;">
                                    <button type="button" id="btnsearch1" class="btn btn-info waves-effect waves-light dateSearch" >
                                    Search
                                    </button>
                                    <button type="button" disabled="" id="btnsearch2" style="display: none;"  class="btn btn-info waves-effect waves-light dateSearch2">
                                        <i class="fa fa-spinner fa-spin"></i>
                                        Searching....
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
            event.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            // alert(all[0]);
            
            fetch_data(page,all[0],all[1],all[2],all[3],all[4],all[5]);
            $("#cpage").val(page);

        });

        function fetch_data(page,text,filter,storeid,status,customer,stype) {

            //debugger;
            var url = window.location.href;
            url = url.replace('appointment','');
            $.ajax({
                url: url+"appointment/pagination/fetch_data?page=" + page +"&text="+text+"&filter="+filter+"&storeid="+storeid+"&status="+status+"&customer="+customer+"&stype="+stype,
                success: function (data) {
                    $('#Loaddata').html(data);
                }
            });
            
        }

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
        all.length=0;
        all.push('storeid'); all.push(arr2); all.push(storeid); all.push(st); all.push(cust); all.push(stype);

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
                                window.location.href = '{{route('appointment.index')}}';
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
