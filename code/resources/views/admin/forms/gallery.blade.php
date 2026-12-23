@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">{{ isset($data) ? 'Edit Gallery' : 'Add Gallery' }}</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Manage gallery photo collections organized by service category.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary waves-effect">
                        <i class="mdi mdi-arrow-left mr-1"></i> Back to Gallery
                    </a>
                </div>
            </div>

            <form id="PRODUCTFORM" class="needs-validation" enctype="multipart/form-data" novalidate>
                @csrf
                @if (isset($data))
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                                <div class="form-group mb-0">
                                    <label for="main_category">Main Categories <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="main_category" name="main_category" required>
                                        <option value="">--Select MainCategory--</option>
                                        @foreach (\App\Helper\Helper::getMainCategoryList() as $mt)
                                            <option value="{{ $mt->id }}"
                                                @if (isset($data) && $data->category == $mt->id) selected @endif>
                                                {{ $mt->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select a main category.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">Gallery Images [size(570x660)]</h5>

                                <div class="dropzone" id="myAwesomeDropzone">
                                    <div class="fallback text-center">
                                        @if (isset($data))
                                            <?php $im = json_decode($data->image, true); ?>
                                            <input name="files[]" type="file" id="file" multiple
                                                @if (empty($im)) required @endif />
                                        @else
                                            <input name="files[]" type="file" id="file" multiple required />
                                        @endif
                                        <div class="invalid-feedback">
                                            Please upload at least one gallery image.
                                        </div>
                                    </div>

                                    <div class="dz-message needsclick text-center">
                                        <div id="previewImage">
                                            @if (isset($data) && !empty($data->image))
                                                @php $galleryImages = json_decode($data->image, true); @endphp
                                                @if (is_array($galleryImages))
                                                    @foreach ($galleryImages as $fkey => $fvalue)
                                                        <div id="ProductDiv{{ $fkey }}">
                                                            <img class="product-images"
                                                                src="{{ asset('uploads/gallery') }}/{{ $fvalue }}"
                                                                alt="Gallery image" loading="lazy">
                                                            <span class="previmg">
                                                                <i class="fa fa-times productIcon"
                                                                    position="{{ $fkey }}"
                                                                    id="productIcon{{ $fkey }}"
                                                                    product_id="{{ $data->id }}"
                                                                    image="{{ $fvalue }}"></i>
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            @endif
                                        </div>
                                        <div id="output">
                                            @if (empty($data) || empty($data->image))
                                                <i class="h1 text-muted dripicons-cloud-upload"></i>
                                                <h3>Drop files here or click to upload.</h3>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-3">
                            <button type="submit" id="gallerySaveBtn"
                                class="btn w-sm btn-success waves-effect waves-light">Save</button>
                            <a href="{{ route('gallery.index') }}"
                                class="btn w-sm btn-primary waves-effect waves-light ml-1">Back</a>
                        </div>
                    </div>
                </div>
            </form>

        </div> <!-- end container -->
    </div>
@endsection

@section('stylesheetsection')
    <style>
        #output {
            max-height: 50px;
            display: inline-flex;
        }
        #previewImage {
            display: inline-block;
            width: 100%;
            height: 150px;
            overflow: auto;
        }
        #previewImage > div {
            margin-right: 5px;
            display: inline-grid;
            max-height: 60px;
        }
        #previewImage .product-images {
            border: 1px solid #dadada;
            border-radius: 5px;
            height: 60px;
            width: auto;
        }
        .productIcon {
            position: relative;
            bottom: 12px;
            right: -2px;
            cursor: pointer;
            width: 15px;
            background: #f2556c;
            color: #fff;
            border-radius: 15px;
            font-size: 8px;
            height: 15px;
            line-height: 15px;
            display: none;
        }
        #previewImage .product-images:hover ~ .previmg {
            display: initial;
        }
        #previewImage .product-images:hover ~ .previmg .productIcon {
            display: inline-block;
            z-index: 1010;
        }
        .productIcon:hover {
            display: inline-block;
        }
    </style>
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>

    <script>
        if ($.fn.select2) {
            $('.select2').select2();
        }

        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('gallery.index') }}';
            }
        });

        $("#PRODUCTFORM").on('submit', function(e) {
            e.preventDefault();
            var form = this;
            $(form).addClass('was-validated');
            if (form.checkValidity() === false) {
                e.stopPropagation();
                return false;
            }

            var $btn = $("#gallerySaveBtn");
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

            $.ajax({
                url: @if (isset($data))'{{ URL::route('gallery.update', $data->id) }}'@else'{{ URL::route('gallery.store') }}'@endif,
                type: "POST",
                data: new FormData(form),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('gallery.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5",
                                "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                                "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5",
                                "warning");
                        }
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalHtml);
                    var errMsg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Something went wrong. Please try again.';
                    $.NotificationApp.send("Error !", errMsg, "top-right", "#3b98b5", "error");
                }
            });
        });

        function handleFileSelect(event) {
            if (window.File && window.FileList && window.FileReader) {
                var files = event.target.files;
                var output = document.getElementById("output");
                output.innerHTML = '';
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    if (!file.type.match('image')) continue;
                    var picReader = new FileReader();
                    picReader.addEventListener("load", function(e) {
                        var picFile = e.target;
                        var div = document.createElement("div");
                        div.innerHTML = "<img class='product-images' height='75' src='" + picFile.result + "' title='" + picFile.name + "' loading="lazy" />";
                        output.insertBefore(div, null);
                    });
                    picReader.readAsDataURL(file);
                }
            } else {
                console.log("Your browser does not support File API");
            }
        }

        var fileInput = document.getElementById('file');
        if (fileInput) {
            fileInput.addEventListener('change', handleFileSelect, false);
        }

        $(".productIcon").on('click', function() {
            var p = $(this).attr('position');
            if (confirm('Are you sure to remove Image?')) {
                $.post('{{ route('product.image') }}', {
                    '_token': '{{ csrf_token() }}',
                    'product_id': $(this).attr('product_id'),
                    'image': $(this).attr('image')
                }, function(data) {
                    if (data['status']) {
                        $("#ProductDiv" + p).remove();
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                    } else {
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5",
                                "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                                "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5",
                                "warning");
                        }
                    }
                }).fail(function() {
                    $.NotificationApp.send("Error !", "Unable to remove image. Please try again.",
                        "top-right", "#3b98b5", "error");
                });
            }
        });
    </script>
@endsection
