@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Edit SignIn</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('signin.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to SignIn List
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <form id="BLOGFORM">
                @csrf
                @if (isset($data))
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3 rounded">Customer Info</h5>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name">Customer Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ isset($data) ? $data->name : '' }}" readonly>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="mobile">Mobile No.</label>
                                        <input type="text" name="mobile" id="mobile" class="form-control"
                                            value="{{ isset($data) ? $data->phone_number : '' }}" readonly>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6 mb-md-0">
                                        <label for="date">CheckIn Date</label>
                                        <input type="text" name="date" id="date" class="form-control"
                                            value="{{ isset($data) ? $data->res_date : '' }}" readonly>
                                    </div>

                                    <div class="form-group col-md-6 mb-0">
                                        <label for="store_no_display">Store</label>
                                        <input type="text" id="store_no_display" class="form-control"
                                            value="{{ isset($data) ? optional(\App\Helper\Helper::getStoreName($data->store))->store_no : '' }}"
                                            readonly>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->

                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2 rounded">Details</h5>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="store">Store</label>
                                        <select class="form-control select2" name="store" id="store" disabled>
                                            <option value="">---Select Store---</option>
                                            @foreach (\App\Helper\Helper::getStoreList() as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ isset($data) && $data->store == $st->id ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="stylist">Service By (Stylist)</label>
                                        <select class="form-control select2" name="stylist" id="stylist">
                                            <option value="">---Select Stylist---</option>
                                            @foreach (\App\Helper\Helper::getStylistList() as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ isset($data) && $data->stylist == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6 mb-md-0">
                                        <label for="appointment">Appointment</label>
                                        <select class="form-control select2" name="appointment" id="appointment" disabled>
                                            <option value="Yes"
                                                {{ isset($data) && $data->appointment == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No"
                                                {{ isset($data) && $data->appointment == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6 mb-0">
                                        <label for="done_by">Stylist Done By</label>
                                        <select class="form-control select2" name="done_by" id="done_by">
                                            <option value="1"
                                                {{ isset($data) && $data->done_by == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0"
                                                {{ isset($data) && $data->done_by == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-lg-6">
                        @php
                            $c1 = isset($data) ? (json_decode($data->new_services, true) ?? []) : [];
                        @endphp

                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2 rounded">Services</h5>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="services_threading">Threading</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_threading">
                                            @foreach (\App\Helper\Helper::getServicesList(1) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="services_waxing">Waxing</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_waxing">
                                            @foreach (\App\Helper\Helper::getServicesList(2) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="services_facial">Facial</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_facial">
                                            @foreach (\App\Helper\Helper::getServicesList(3) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="services_hair">Hair</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_hair">
                                            @foreach (\App\Helper\Helper::getServicesList(4) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6 mb-md-0">
                                        <label for="services_henna">Henna Tattoo</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_henna">
                                            @foreach (\App\Helper\Helper::getServicesList(5) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6 mb-0">
                                        <label for="services_other">Other</label>
                                        <select class="form-control select2" multiple="multiple" name="services[]"
                                            id="services_other">
                                            @foreach (\App\Helper\Helper::getServicesList(6) as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ !empty($c1) && in_array($st->id, $c1) ? 'selected' : '' }}>{{ $st->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{ route('signin.index') }}" class="btn w-sm btn-danger waves-effect waves-light ml-2">Cancel</a>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </form>

        </div> <!-- end container -->
    </div>
@endsection

@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2/select2.min.js') }}"></script>

    <script>
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('signin.index') }}';
            }
        });

        $('.select2').select2();

        $("#BLOGFORM").on('submit', function(e) {
            if (e.isDefaultPrevented()) {
                return;
            }
            e.preventDefault();
            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var origText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

            $.ajax({
                url: @if (isset($data))
                    '{{ URL::route('signin.update', $data->id) }}'
                @else
                    '{{ URL::route('signin.store') }}'
                @endif,
                type: "POST",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('signin.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(origText);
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
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(origText);
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong! Please try again.';
                    $.NotificationApp.send("Error !", msg, "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
