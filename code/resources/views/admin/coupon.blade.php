@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">{{ isset($data) ? 'Edit Coupon' : 'Add Coupon' }}</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Configure coupon discount rules, usage limit, validity period, and status.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('coupon.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Coupons
                    </a>
                </div>
            </div>

            <form id="COUPONFORM" class="needs-validation" novalidate>
                @csrf
                @if (isset($data))@method('PUT')@endif

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3 rounded">General</h5>

                                <div class="form-group mb-3">
                                    <label for="coupon_name">Coupon Name <span class="text-danger">*</span></label>
                                    <input type="text" name="coupon_name" id="coupon_name" class="form-control"
                                        placeholder="Coupon Name"
                                        value="{{ isset($data) ? $data->coupon_name : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Coupon name !!
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-8">
                                        <label for="coupon_code">Coupon Code <span class="text-danger">*</span></label>
                                        <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                            placeholder="Coupon Code"
                                            value="{{ isset($data) ? $data->coupon_code : '' }}" required>
                                        <div class="invalid-feedback">
                                            Please enter Coupon Code !!
                                        </div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="use_code">No. of time use Code <span class="text-danger">*</span></label>
                                        <input type="number" name="use_code" id="use_code" class="form-control"
                                            placeholder="Use No of time Code"
                                            value="{{ isset($data) ? $data->use_code : '' }}" required>
                                        <div class="invalid-feedback">
                                            Please enter Coupon usage count !!
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="coupon_on">Coupon On <span class="text-danger">*</span></label>
                                    <select class="form-control" name="coupon_on" id="coupon_on" required>
                                        <option value="">--Select Type--</option>
                                        <option value="Per"
                                            @if (isset($data) && $data->coupon_on == 'Per') selected @endif>Percentage</option>
                                        <option value="Fix"
                                            @if (isset($data) && $data->coupon_on == 'Fix') selected @endif>Fix Amount</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select Coupon Type !!
                                    </div>
                                </div>

                                <div id="ptype"
                                    style="{{ (isset($data) && $data->coupon_on == 'Per') ? '' : 'display:none;' }}"
                                    class="form-group mb-3">
                                    <label for="per_amt">Per% Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="per_amt" name="per_amt"
                                        placeholder="Per Amt"
                                        value="{{ isset($data) ? $data->discount : '' }}">
                                </div>

                                <div id="ftype"
                                    style="{{ (isset($data) && $data->coupon_on == 'Fix') ? '' : 'display:none;' }}"
                                    class="form-group mb-3">
                                    <label for="fix_amt">Fix Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="fix_amt" name="fix_amt"
                                        placeholder="Fix Amt"
                                        value="{{ isset($data) ? $data->discount : '' }}">
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="sdate">Date Start <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="sdate" name="sdate"
                                            value="{{ isset($data) ? $data->sdate : '' }}" required>
                                        <div class="invalid-feedback">
                                            Please Select Start Date !!
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="edate">Date End <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="edate" name="edate"
                                            value="{{ isset($data) ? $data->edate : '' }}" required>
                                        <div class="invalid-feedback">
                                            Please Select End Date !!
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="product-description">Coupon Description</label>
                                    <textarea class="form-control" id="product-description" name="description" rows="5"
                                        placeholder="Please enter description">{{ isset($data) ? $data->description : '' }}</textarea>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2 rounded">Images</h5>

                                <div class="form-group">
                                    <label for="couponFile">Image</label>
                                    <input type="file" class="dropify" id="couponFile" name="files"
                                        data-default-file="{{ asset('/uploads/offer') }}/{{ isset($data) ? $data->image : 'default.png' }}" />
                                </div>

                                <div class="form-group mb-0">
                                    <label class="d-block mb-2">Status</label>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="status1" value="1" name="status" class="custom-control-input"
                                            @if (isset($data) && $data->status == 1) checked @endif>
                                        <label class="custom-control-label" for="status1">Active</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="status2" value="0" name="status" class="custom-control-input"
                                            @if (isset($data)) @if ($data->status == 0) checked @endif @else checked @endif>
                                        <label class="custom-control-label" for="status2">Deactive</label>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col-->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" id="couponSubmitBtn" class="btn w-sm btn-success waves-effect waves-light mr-2">Save</button>
                            <a href="{{ route('coupon.index') }}"
                                class="btn w-sm btn-primary waves-effect waves-light">Back</a>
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

    <script>
        var keys = {};
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('coupon.index') }}';
            }
            keys[e.which] = true;
        }).keyup(function(e) {
            delete keys[e.which];
        });

        $("#COUPONFORM").on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity && !this.checkValidity()) {
                e.stopPropagation();
                $(this).addClass('was-validated');
                return;
            }

            var $btn = $(this).find('button[type="submit"]');
            var originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin mr-1"></i> Saving...');

            $.ajax({
                url: @if (isset($data))
                    '{{ URL::route('coupon.update', $data->id) }}'
                @else
                    '{{ URL::route('coupon.store') }}'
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
                            window.location.href = '{{ route('coupon.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalText);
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
                    $btn.prop('disabled', false).html(originalText);
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "Something went wrong. Please try again.";
                    $.NotificationApp.send("Error !", msg, "top-right", "#3b98b5", "error");
                }
            });
        });

        $('#coupon_on').on('change', function() {
            if (this.value === "Per") {
                $('#ptype').show();
                $('#ftype').hide();
            } else if (this.value === "Fix") {
                $('#ptype').hide();
                $('#ftype').show();
            } else {
                $('#ptype').hide();
                $('#ftype').hide();
            }
        });
    </script>
@endsection
