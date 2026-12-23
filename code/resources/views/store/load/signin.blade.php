@extends('store.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">
            <form id="BLOGFORM">
                @csrf
                @if (isset($data))@method('PUT')@endif
                <?php $stylist = Session::get('StoreLogin')['role']; ?>
                <br>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">Customer Info</h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Customer Name <span class="text-danger"></span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="name"
                                        value="@if (isset($data)) {{ $data->f_name }} @endif" readonly>
                                </div>

                                @if ($stylist == 'StoreAdmin')
                                    <div class="form-group col-md-6">
                                        <label for="product-name">Mobile No. <span class="text-danger"></span></label>
                                        <input type="text" name="mobile" id="mobile" class="form-control"
                                            value="@if (isset($data)) {{ $data->mobile }} @endif" readonly>
                                    </div>
                                @endif
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">CheckIn Date <span class="text-danger"></span></label>
                                    <input type="text" name="date" id="date" class="form-control"
                                        placeholder="Blog Title"
                                        value="@if (isset($data)) {{ $data->date }} @endif" readonly>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Store <span class="text-danger"></span></label>
                                    <input type="text" name="store" id="store" class="form-control"
                                        value="@if (isset($data)) {{ $data->store }} @endif" readonly>
                                </div>
                            </div>

                        </div> <!-- end card-box -->

                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Details</h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Store </label>
                                    <select class="form-control select2" name="store" id="store">
                                        <option value="">---Select Store---</option>
                                        @foreach (\App\Helper\Helper::getStoreList() as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if ($data->store == $st->id) selected @endif
                                                @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Service By(Stylist) </label>
                                    <select class="form-control select2" name="stylist" id="stylist">
                                        <option value="">---Select Stylist---</option>
                                        @foreach (\App\Helper\Helper::getStylistList() as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if ($data->stylist == $st->id) selected @endif
                                                @endif>{{ $st->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Appointment <span class="text-danger"></span></label>
                                    <select class="form-control select2" name="appointment" id="appointment">
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Stylist Done By <span class="text-danger"></span></label>
                                    <select class="form-control select2" name="done_by" id="done_by">
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                </div>
                            </div>

                        </div> <!-- end col-->

                    </div> <!-- end col -->

                    <div class="col-lg-6">

                        @if (isset($data))
                            <?php
                            $c1 = json_decode($data->services, true);
                            ?>
                        @endif

                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Services</h5>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Threading </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(1) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Waxing </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(2) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Facial </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(3) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Hair </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(4) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="product-name">Henna Tattoo </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(5) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="product-name">Other </label>
                                    <select class="form-control select2" multiple="multiple" name="services[]"
                                        id="services">
                                        @foreach (\App\Helper\Helper::getServicesList(6) as $st)
                                            <option value="{{ $st->id }}"
                                                @if (isset($data)) @if (!empty($c1)) @if (in_array($st->id, $c1)) selected @endif
                                                @endif
                                        @endif>{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                        </div> <!-- end col-->

                    </div> <!-- end col-->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            @if ($stylist == 'StoreAdmin')
                                <a href="{{ route('signstore.index') }}"
                                    class="btn w-sm btn-primary waves-effect waves-light">Back</a>
                            @else
                                <a href="{{ route('Store.Dashboard') }}"
                                    class="btn w-sm btn-primary waves-effect waves-light">Back</a>
                            @endif
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </form>
        </div> <!-- end container -->
    </div>
@endsection


@section('stylesheetsection')
    <!-- Plugins css-->
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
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
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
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

    <script>
        var keys = {};
        $(document).keydown(function(e) {
            //alert(e.which);
            if (e.which == 27) {
                location.href = '{{ route('signstore.index') }}';
            }
            // Shortcut Link
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                {{-- location.href='{{route('blog.create')}}'; --}}
                {{-- delete keys[78]; --}}
                {{-- delete keys[18]; --}}
            }
        });

        $('.select2').select2();

        $("#BLOGFORM").on('submit', (function(e) { //alert();
            if (e.isDefaultPrevented()) {} else {
                e.preventDefault();
                $.ajax({
                    url: @if (isset($data))
                        '{{ URL::route('signstore.update', $data->id) }}'
                    @endif , // Url to which the request is send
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
                                //window.location.href = '{{ route('signstore.index') }}';
                                location.reload();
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
