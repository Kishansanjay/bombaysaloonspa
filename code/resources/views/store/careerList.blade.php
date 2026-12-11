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
                                        <h4>Career List</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-2">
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
                            <?php
                                $path = Request::path();
                                $userId = Session::get('StoreLogin')['id'];
                                $menu = \App\DaxitHelper\helper::searchData($path,"web_url","tb_module");
                                $ckAdd = \App\DaxitHelper\helper::checkPr($userId,"p_read",$menu[0]->id);
                                $ckUpdate = \App\DaxitHelper\helper::checkPr($userId,"p_write",$menu[0]->id);
                                $ckRemove = \App\DaxitHelper\helper::checkPr($userId,"p_remove",$menu[0]->id);
                             ?>
                            <div class="table-responsive">
                                {{--                                <table class="table table-centered table-bordered mb-0" >--}}
                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50">
                                    <thead class="thead">
                                    <tr>
                                        <th>#</th>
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
                                                <td width="10%" class="text-center">{{$dt->fname.' '.$dt->lname}}</td>
                                                <td width="5%" class="text-center">{{$dt->city}}</td>
                                                <td width="5%" class="text-center">{{$dt->state}}</td>
                                                <td width="5%" class="text-center">{{$dt->homephone}}</td>
                                                <td width="10%" class="text-center">{{$dt->Education}}</td>
                                                <td width="5%" class="text-center">{{$dt->Graduate}}</td>
                                                <td width="5%" class="text-center">{{$dt->date}}</td>

                                                <td width="5%" class="text-center">
                                                    <?php
                                                    if($ckUpdate>0){
                                                    ?>
                                                    <button type="button" class="btn btn-success waves-effect waves-light modalView" link="{{route('careerStr.edit',[$dt->id])}}" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="mdi mdi-printer"></i></button>
                                                    <?php }
                                                    if($ckRemove>0){
                                                    ?>
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('careerStr.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                    <?php } ?>
                                                </td>

                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="13">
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
    <div class="modal fade bs-example-modal-lg" id="CustomId" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg" id="test-modal">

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

        $(".modalView").click(function (e) {
            var url = ($(this).attr('link'));
            $.get(url,{'_token':'{{csrf_token()}}'},function(data){
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function (e) {
                    $("#name").focus();
                },1000);
            });
        });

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
                                window.location.href = '{{route('careerStr.index')}}';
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
