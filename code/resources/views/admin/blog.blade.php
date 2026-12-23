@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">{{ isset($data) ? 'Edit Blog' : 'Add Blog' }}</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Create or update blog content, featured image, and SEO metadata.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('blog.index') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Blogs
                    </a>
                </div>
            </div>

            <form id="BLOGFORM">
                @csrf
                @if (isset($data))@method('PUT')@endif

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3 rounded">General</h5>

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

                                <div class="form-group mb-3">
                                    <label for="title">Blog Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        placeholder="Blog Title"
                                        value="{{ isset($data) ? $data->blog_title : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Blog Title !!
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="author">Blog Author <span class="text-danger">*</span></label>
                                    <input type="text" name="author" id="author" class="form-control"
                                        placeholder="Blog Author"
                                        value="{{ isset($data) ? $data->author : '' }}" required>
                                    <div class="invalid-feedback">
                                        Please enter Blog Author !!
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end card -->

                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2 rounded">Images</h5>

                                <div class="form-group">
                                    <label for="blogFile">Image <small class="text-muted">(JPEG, JPG, PNG, WEBP)</small></label>
                                    <input type="file" class="dropify" id="blogFile" name="blogFile"
                                        data-max-file-size="10M"
                                        accept=".jpeg,.jpg,.png,.webp,image/jpeg,image/png,image/webp"
                                        data-default-file="{{ asset('/uploads/blog') }}/{{ isset($data) ? $data->blog_photo : 'default.png' }}" />
                                    <small class="form-text text-muted">Supports JPEG, JPG, PNG, WEBP — automatically compressed and saved as WebP.</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="img_alt">Img Alt <span class="text-danger">*</span></label>
                                    <input type="text" name="img_alt" id="img_alt" class="form-control"
                                        placeholder="Image Alt"
                                        value="{{ isset($data) ? $data->img_alt : '' }}" required>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="img_title">Img Title <span class="text-danger">*</span></label>
                                    <input type="text" name="img_title" id="img_title" class="form-control"
                                        placeholder="Image Title"
                                        value="{{ isset($data) ? $data->img_title : '' }}" required>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2 rounded">Blog Content</h5>

                                <div class="form-group">
                                    <label for="editor1">Blog Description</label>
                                    <textarea class="form-control" id="editor1" name="description" rows="5" placeholder="Please enter description">{{ isset($data) ? $data->blog_text : '' }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_title">Meta Title <span class="text-danger">*</span></label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control"
                                        placeholder="Meta Title"
                                        value="{{ isset($data) ? $data->meta_title : '' }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_desc">Meta Description <span class="text-danger">*</span></label>
                                    <input type="text" name="meta_desc" id="meta_desc" class="form-control"
                                        placeholder="Meta Description"
                                        value="{{ isset($data) ? $data->meta_desc : '' }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_keyword">Meta Keywords <span class="text-danger">*</span></label>
                                    <input type="text" name="meta_keyword" id="meta_keyword" class="form-control"
                                        placeholder="Meta Keywords"
                                        value="{{ isset($data) ? $data->meta_keyword : '' }}" required>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="schema_script">Schema Script <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="schema_script" name="schema_script" rows="3" placeholder="Please enter Schema Script">{{ isset($data) ? $data->schema_script : '' }}</textarea>
                                </div>
                            </div>
                        </div> <!-- end card -->
                    </div> <!-- end col-->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" id="blogSubmitBtn" class="btn w-sm btn-success waves-effect waves-light mr-2">Save</button>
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
    <link href="{{ asset('panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Footable css -->
    <link href="{{ asset('panel/assets/libs/footable/footable.core.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('scriptsection')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
    <script>
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('editor1');
        }
    </script>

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
                location.href = '{{ route('blog.index') }}';
            }
            keys[e.which] = true;
        }).keyup(function(e) {
            delete keys[e.which];
        });

        function compressImageToWebp(file) {
            return new Promise(function(resolve) {
                var allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!file || allowed.indexOf(file.type) === -1) {
                    resolve(file);
                    return;
                }
                var reader = new FileReader();
                reader.onload = function(ev) {
                    var img = new Image();
                    img.onload = function() {
                        var maxDim = 1600;
                        var w = img.width;
                        var h = img.height;
                        if (w > maxDim || h > maxDim) {
                            if (w >= h) {
                                h = Math.round((h * maxDim) / w);
                                w = maxDim;
                            } else {
                                w = Math.round((w * maxDim) / h);
                                h = maxDim;
                            }
                        }
                        var canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        var ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);
                        if (canvas.toBlob) {
                            canvas.toBlob(function(blob) {
                                if (!blob) {
                                    resolve(file);
                                    return;
                                }
                                var baseName = (file.name || 'blog-image').replace(/\.[^.]+$/, '');
                                var webpFile = new File([blob], baseName + '.webp', { type: 'image/webp' });
                                resolve(webpFile);
                            }, 'image/webp', 0.8);
                        } else {
                            resolve(file);
                        }
                    };
                    img.onerror = function() { resolve(file); };
                    img.src = ev.target.result;
                };
                reader.onerror = function() { resolve(file); };
                reader.readAsDataURL(file);
            });
        }

        $("#BLOGFORM").on('submit', function(e) {
            e.preventDefault();
            var formEl = this;
            if (typeof CKEDITOR !== 'undefined') {
                for (var instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
            }

            var $btn = $(this).find('button[type="submit"]');
            var originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin mr-1"></i> Saving...');

            var formData = new FormData(formEl);
            var blogInput = document.getElementById('blogFile');
            var rawFile = (blogInput && blogInput.files && blogInput.files[0]) ? blogInput.files[0] : null;

            compressImageToWebp(rawFile).then(function(processedFile) {
                if (processedFile) {
                    formData.set('blogFile', processedFile, processedFile.name);
                }

                $.ajax({
                    url: @if (isset($data))
                        '{{ URL::route('blog.update', $data->id) }}'
                    @else
                        '{{ URL::route('blog.store') }}'
                    @endif,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        if (data['status']) {
                            $.NotificationApp.send("Congratulation !", data.message, "top-right",
                                "#3b98b5", "success");
                            setTimeout(function() {
                                window.location.href = '{{ route('blog.index') }}';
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
        });
    </script>
@endsection
