@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">{{ isset($data) ? 'Edit Atlanta Price' : 'Add Atlanta Price' }}</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Configure Atlanta service category, title, and rate.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('atlantaprice.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to List
                    </a>
                </div>
            </div>

            <form id="BLOGFORM" class="needs-validation" novalidate>
                @csrf
                @if (isset($data))@method('PUT')@endif

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="account-section-title">General</div>

                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <label for="main_id" class="col-form-label font-weight-medium">Main Category <span class="text-danger">*</span></label>
                                        <select class="form-control" name="main_id" id="main_id" required>
                                            <option value="">--Select Main Category--</option>
                                            @foreach (\App\Helper\Helper::getMainCategoryList() as $mc)
                                                <option value="{{ $mc->id }}"
                                                    @if (isset($data) && (($data->serviceID ?? $data->blog_cat ?? null) == $mc->id)) selected @endif>{{ $mc->title }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a Main Category !!
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="title" class="col-form-label font-weight-medium">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control" placeholder="Title"
                                        value="{{ isset($data) ? $data->title : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Title !!
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="rate" class="col-form-label font-weight-medium">Rate <span class="text-danger">*</span></label>
                                    <input type="text" name="rate" id="rate" class="form-control" placeholder="Service Rate"
                                        value="{{ isset($data) ? $data->rate : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Service Rate !!
                                    </div>
                                </div>
                            </div> <!-- end card-body -->
                        </div> <!-- end card -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" id="saveAtlantaBtn" class="btn w-sm btn-success waves-effect waves-light mr-2">Save</button>
                            <a href="{{ route('atlantaprice.index') }}"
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
        $("#BLOGFORM").on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                $(this).addClass('was-validated');
                return false;
            }

            var $btn = $("#saveAtlantaBtn");
            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: @if (isset($data))
                    '{{ URL::route('atlantaprice.update', $data->id) }}'
                @else
                    '{{ URL::route('atlantaprice.store') }}'
                @endif ,
                type: "POST",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data)
                {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function(e) {
                            window.location.href = '{{ route('atlantaprice.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).text('Save');
                        var msg = Array.isArray(data.message) ? data.message.join('<br>') : data.message;
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", msg, "top-right",
                                "#3b98b5", "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", msg, "top-right", "#3b98b5",
                                "error");
                        } else {
                            $.NotificationApp.send("Warning !", msg || "Unable to save price.", "top-right",
                                "#3b98b5", "warning");
                        }
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).text('Save');
                    var errMsg = (xhr.status === 419)
                        ? 'Session expired. Please refresh and try again.'
                        : 'Internal Server Error. Please try again.';
                    $.NotificationApp.send("Error !", errMsg, "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
