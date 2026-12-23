@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">{{ isset($data) ? 'Edit Blog' : 'Add Blog' }}</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('blog.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>

            <form id="BLOGFORM">
                @csrf
                @if (isset($data))@method('PUT')@endif
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                                <div class="form-row">
                                    <div class="form-group col-md-8">
                                        <label for="main_id">Main Category <span class="text-danger">*</span></label>
                                        <select class="form-control" name="main_id" id="main_id" required>
                                            <option value="">--Select Main Category--</option>
                                            @foreach (\App\Helper\Helper::getMainCategoryList() as $mc)
                                                <option value="{{ $mc->id }}"
                                                    @if (isset($data) && $data->blog_cat == $mc->id) selected @endif>{{ $mc->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="date">Blog Date <span class="text-danger">*</span></label>
                                        <input type="date" name="date" id="date" class="form-control"
                                            placeholder="Blog date"
                                            value="{{ isset($data) ? $data->blog_date : '' }}" required>
                                        <div class="invalid-feedback">
                                            Please enter Blog Post Date !!
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="title">Blog Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        placeholder="Blog Title"
                                        value="{{ isset($data) ? $data->blog_title : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Blog Title !!
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->

                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Images</h5>

                                <div class="form-group mb-0">
                                    <label for="blogFile">Image</label>
                                    <input type="file" class="dropify" id="blogFile" name="blogFile"
                                        data-default-file="{{ asset('/uploads/blog') }}/{{ isset($data) ? $data->blog_photo : 'default.png' }}" />
                                </div>
                            </div>
                        </div> <!-- end card-->

                    </div> <!-- end col -->

                    <div class="col-lg-6 mb-4">

                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Blog Content</h5>
                                <div class="form-group mb-0">
                                    <label for="product-description">Blog Description</label>
                                    <textarea class="form-control" id="product-description" name="description" rows="5"
                                        placeholder="Please enter description">{{ isset($data) ? $data->blog_text : '' }}</textarea>
                                </div>
                            </div>
                        </div> <!-- end card-->

                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Blog Points</h5>
                                <div class="form-group mb-0">
                                    <label for="blog_point">Blog Points <span class="text-danger">*</span></label>
                                    <input type="text" name="blog_point" id="blog_point" class="form-control"
                                        placeholder="Blog point"
                                        value="{{ isset($data) ? $data->blog_point : '' }}" required>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col-->

                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" id="btnSubmit" class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{ route('blog.index') }}"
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
            //alert(e.which);
            if (e.which == 27) {
                location.href = '{{ route('blog.index') }}';
            }
            // Shortcut Link
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                {{-- location.href='{{route('blog.create')}}'; --}}
                {{-- delete keys[78]; --}}
                {{-- delete keys[18]; --}}
            }
        });

        $("#BLOGFORM").on('submit', (function(e) {
            if (e.isDefaultPrevented()) {} else {
                e.preventDefault();
                var $btn = $(this).find('button[type="submit"]');
                $btn.prop('disabled', true).text('Saving...');
                $.ajax({
                    url: @if (isset($data))
                        '{{ URL::route('blog.update', $data->id) }}'
                    @else
                        '{{ URL::route('blog.store') }}'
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
                                window.location.href = '{{ route('blog.index') }}';
                            }, 1000);
                        } else {
                            $btn.prop('disabled', false).text('Save');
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
                    error: function() {
                        $btn.prop('disabled', false).text('Save');
                        $.NotificationApp.send("Error !", "Something went wrong. Please try again.", "top-right", "#3b98b5", "error");
                    }
                });
            }
        }));
    </script>
@endsection
