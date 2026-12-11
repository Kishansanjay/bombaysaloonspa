@extends('store.layout.app')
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
                                <div class="form-group col-md-2">
                                    <label for="inputCity" class="col-form-label">FROM DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="{{date("Y-m-01")}}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="inputZip" class="col-form-label">TO DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="{{date("Y-m-t")}}" required>
                                </div>

                                <input type="hidden" name="store" id="store" class="form-control" value="{{Session::get('StoreLogin')['store_id']}}">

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
                                        <?php
                                            if(isset($_COOKIE['bombayuserright'])){
                                        ?>
                                        @foreach($mdata as $mt)
                                            <option value="{{$mt->phone_number}}">{{$mt->phone_number}} [{{ $mt->name}} {{ $mt->l_name}}]</option>
                                        @endforeach
                                        <?php
                                            }else{}
                                        ?>
                                    </select>
                                    <input type="hidden" name="" id="cpage">
                                </div>


                                <div class="form-group col-md-3" style="margin: 25px 0px 0px 5px;">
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
            $.post('{{route('reservation.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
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
            var date1 = $("#from_date").val();
            var date2  = $("#to_date").val();
            var storeid  = $("#store").val();
            var st = $("#type").val();
            var cust = $("#customer").val();
            var arr2 = [];
            arr2.push(date1);
            arr2.push(date2);
            // alert(arr2);
            fetch_data(1,'storeid',arr2,storeid,st,cust);
            all.length=0;
            all.push('storeid'); all.push(arr2); all.push(storeid); all.push(st); all.push(cust);
        });



        $(document).on('click', '.pagination a', function (e) {
            event.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            // alert(all[0]);
            fetch_data(page,all[0],all[1],all[2],all[3],all[4]);
            $("#cpage").val(page);
        });

        function fetch_data(page,text,filter,storeid,status,customer) {
            var url = window.location.href;
            url = url.replace('reservation','');
            $.ajax({
                url: url+"reservation/pagination/fetch_data?page=" + page +"&text="+text+"&filter="+filter+"&storeid="+storeid+"&status="+status+"&customer="+customer,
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
        var arr2 = [];
        arr2.push(date1);
        arr2.push(date2);
        // alert(arr2);
        fetch_data(1,'storeid',arr2,storeid,st,cust);
        all.length=0;
        all.push('storeid'); all.push(arr2); all.push(storeid); all.push(st); all.push(cust);
    </script>

@endsection
