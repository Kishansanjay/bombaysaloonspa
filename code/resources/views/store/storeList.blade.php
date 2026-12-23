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
                                <div class="col-lg-8">

                                </div>
                                <div class="col-lg-4">
                                    <div class="text-lg-right">
                                        <?php
                                        $path = Request::path();
                                        $userId = Session::get('StoreLogin')['id'];
                                        $menu = \App\DaxitHelper\helper::searchData($path,"web_url","tb_module");
                                        $ckAdd = \App\DaxitHelper\helper::checkPr($userId,"p_read",$menu[0]->id);
                                        $ckUpdate = \App\DaxitHelper\helper::checkPr($userId,"p_write",$menu[0]->id);
                                        $ckRemove = \App\DaxitHelper\helper::checkPr($userId,"p_remove",$menu[0]->id);

                                        if($ckAdd>0){
                                        ?>
                                        <button id="TestId" type="button"
                                            class="btn btn-secondary waves-effect waves-light mb-2 mr-2"><i
                                                class="fas fa-plus-square mr-1"></i> Add Stores</button>
                                        <?php } ?>
                                    </div>
                                </div><!-- end col-->
                            </div>

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered mb-0">
                                    <thead class="thead">
                                        <tr>
                                            <th>#</th>
                                            {{--                                        <th>Store No</th> --}}
                                            <th>Store Title</th>
                                            <th>Address</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @if (isset($data))
                                            @foreach ($data as $dt)
                                                <tr>
                                                    <td width="3%" class="text-center"> {{ $i }} </td>
                                                    {{--                                                <td width="10%"> {{$dt->store_no}} </td> --}}
                                                    <td width="20%" class="text-center"> {{ $dt->title }} </td>
                                                    <td width="30%" class="text-center"> {{ $dt->address }} </td>
                                                    <td width="5%" class="text-center">
                                                        <?php
                                                    if($ckUpdate>0){
                                                    ?>
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input status"
                                                                id="status{{ $dt->id }}" value="{{ $dt->id }}"
                                                                @if ($dt->status == 1) checked @endif>
                                                            <label class="custom-control-label"
                                                                for="status{{ $dt->id }}"></label>
                                                        </div>
                                                        <?php } ?>
                                                    </td>
                                                    <td width="5%" class="text-center">
                                                        <?php
                                                    if($ckUpdate>0){
                                                    ?>
                                                        <button type="button" class="action-icon btn btn-icons StoreEdit"
                                                            link="{{ route('storeStr.edit', [$dt->id]) }}"> <i
                                                                class="mdi mdi-square-edit-outline mr-0"></i></button>
                                                        <?php } ?>
                                                        <?php
                                                    if($ckRemove>0){
                                                   ?>
                                                        <form class="DELETEFORM" style="display:inline-block;">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url"
                                                                value="{{ URL::route('storeStr.destroy', $dt->id) }}">
                                                            <button type="submit" class="action-icon btn btn-icons"><i
                                                                    class="mdi mdi-delete mr-0"></i></button>
                                                        </form>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <ul class="pagination pagination-rounded justify-content-end my-2">

                            </ul>
                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->
    {{-- ----------------------------------Modal---------------------------------------------- --}}

    {{-- --------------------------------------Category Modal------------------------------- --}}
    <a href="#test-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein"
        data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="test-modal" class="modal-demo">

    </div>

@endsection
@section('stylesheetsection')
    <style>
        .subcategory {
            cursor: pointer;
        }

        .dropify-wrapper {
            height: 135px !important;
        }
    </style>
    <!-- Plugins css-->
    <link href="{{ asset('panel/assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/summernote/summernote-bs4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Footable css -->
    <link href="{{ asset('panel/assets/libs/footable/footable.core.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
    <!-- Summernote js -->
    <script src="{{ asset('panel/assets/libs/summernote/summernote-bs4.min.js') }}"></script>
    <!-- Select2 js-->
    <script src="{{ asset('panel/assets/libs/select2/select2.min.js') }}"></script>
    <!-- Dropzone file uploads-->
    <script src="{{ asset('panel/assets/libs/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>

    <script src="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Footable js -->
    <script src="{{ asset('panel/assets/libs/footable/footable.all.min.js') }}"></script>
    <!-- Init js -->
    <script src="{{ asset('panel/assets/js/pages/add-product.init.js') }}"></script>
    <script src="{{ asset('panel/assets/js/pages/foo-tables.init.js') }}"></script>
    <script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
    <!-- Plugin js-->
    <script src="{{ asset('/panel/assets/libs/parsleyjs/parsley.min.js') }}"></script>
    <!-- Validation init js-->
    <script src="{{ asset('/panel/assets/js/pages/form-validation.init.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>
    <script>
        var keys = {};
        $(document).keydown(function(e) {
            // Back Link
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            // Shortcut Link
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                $("#TestId").click();
                delete keys[78];
            }
        });


        $(".status").on('change', function(e) {
            $.post('{{ route('storeStr.status') }}', {
                id: $(this).val(),
                _token: '{{ csrf_token() }}'
            }, function(data) {});
        });

        /////////////////////////////// Category  /////////////////////////////

        $("#TestId").click(function(e) {
            $.get('{{ route('storeStr.create') }}', function(data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function(e) {
                    $("#name").focus();
                }, 1000);
            });
        });

        $(".StoreEdit").click(function(e) {
            var url = ($(this).attr('link'));
            $.get(url, {
                '_token': '{{ csrf_token() }}'
            }, function(data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function(e) {
                    $("#name").focus();
                }, 1000);
            });
        });

        /////////////////////////////////////// Delete Form ///////////////////////////////////////
        $(".DELETEFORM").on('submit', (function(e) {
            //console.log(e);
            if (e.isDefaultPrevented()) {} else {
                if (!confirm('Are sure you want to delete ?')) {
                    return false;
                }
                var url = $(this).find("input[name=url]").val();
                e.preventDefault();
                $.ajax({
                    url: url, // Url to which the request is send
                    type: "POST", // Type of request to be send, called as method
                    data: new FormData(
                    this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false, // The content type used when sending data to the server.
                    cache: false, // To unable request pages to be cached
                    processData: false, // To send DOMDocument or non processed data file it is set to false
                    success: function(data) // A function to be called if request succeeds
                    {
                        if (data['status']) {
                            $.NotificationApp.send("Congratulation !", data.message, "top-right",
                                "#3b98b5", "success");
                            setTimeout(function(e) {
                                window.location.href = '{{ route('storeStr.index') }}';
                            }, 1000);
                        } else {
                            if (data['statusCode'] == '101') {
                                $.NotificationApp.send("Warning !", data.message, "top-right",
                                    "#3b98b5", "warning");
                            } else if (data['statusCode'] == '102') {
                                $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                                    "error");
                            } else {
                                $.NotificationApp.send("Warning !", data.message, "top-right",
                                    "#3b98b5", "warning");
                            }
                        }
                    }
                });
            }
        }));
    </script>
@endsection
