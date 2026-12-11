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
                                        <h4>SignIn List</h4>
                                    </div>
                                </div>
                            </div>

                             
                                        <div class="table-responsive" >
                              <table class="table table-centered table-bordered mb-0" >
                                    {{--                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50">--}}
                                    <thead class="thead">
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
                                        <th>#</th>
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
                                                    @foreach(json_decode($dt->new_services, true) as $st)
                                                    <?php

                                                    $stname = \App\Helper\Helper::getServicesName($st);
                                                        if(count($stname)>0)
                                                        {
                                                    ?>
                                                    <?php echo $stname[0]->title;?>
                              
                                                    <?php                
                                                    } 
                                                    ?>
                                                    <br>
                                                    @endforeach
                                                </td>
                                                 <td width="5%" class="text-center">{{$dt->howknow}}</td>
                                                <td width="5%" class="text-center">{{$dt->stylist}}</td>
                                                <td width="5%" class="text-center"></td>
                                                 <td width="3%" class="text-center">{{\App\Helper\Helper::getStoreName($dt->store)->store_no}}</td>
                                                  <td width="3%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->userID==1) checked @endif>
                                                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                    </div>
                                                    <td width="5%" class="text-center">
                                                    <a href="{{route('signin.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>

                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('signin.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                                 <td width="2%" class="text-center"><a href="{{ route('signinPrint',[$dt->id]) }}" target="_blank" style="float: right;" class="btn btn-info waves-effect waves-light"><i class="mdi mdi-printer"></i></a></td>
                                              </tr>
                                         <?php $i++;?>       
                                               @endforeach
                                              @endif
                                         
                                        </tbody>
                                        </table>
                                        </div>
                                         <ul class="pagination pagination-rounded justify-content-end my-2">
                                {{ $data1->links() }}
                            </ul>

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



        $(".DELETEFORM").on('submit',(function(e) { debugger;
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
                                window.location.href = '{{route('signin.index')}}';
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
                    },
                    error:function(data){
                        console.log(data)
                    }
                });
            }
        }));


        setTimeout(function(){
            location.reload();
        },1000*40);
    </script>

@endsection
