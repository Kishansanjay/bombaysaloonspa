<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Banner</h4>
@else
    <h4 class="custom-modal-title">Add Banner</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="BANNERFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="name">Banner Title</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Banner Title"
                value="@if(isset($data)){{$data->name}}@endif">
        </div>

        <div class="form-group">
            <label for="heading">Banner Heading</label>
            <input type="text" class="form-control" name="heading" id="heading" placeholder="Banner Heading"
                value="@if(isset($data)){{$data->heading}}@endif">
        </div>

        <div class="form-group">
            <label for="link">Link</label>
            <input type="text" class="form-control" name="link" id="link" placeholder="Link"
                value="@if(isset($data)){{$data->link}}@endif">
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="sort_order" id="sort_order" placeholder="Sort Order"
                value="@if(isset($data)){{$data->sortorder}}@endif" required>
            <div class="invalid-feedback">
                Please enter a sort order.
            </div>
        </div>

        <div class="form-group">
            <label for="banner_files">Banner Image <small class="text-muted">[size must be 1920x956]</small></label>
            @if (isset($data))
                <input type="file" class="dropify" id="banner_files" name="files"
                    data-default-file="{{ asset('/uploads/banner') }}/{{ $data->image }}" />
            @else
                <input type="file" class="dropify" id="banner_files" name="files"
                    data-default-file="{{ asset('/uploads/banner/default.png') }}" required />
                <div class="invalid-feedback">
                    Please upload a banner image.
                </div>
            @endif
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="bannerSaveBtn">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-1"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    if ($.fn.dropify) {
        $('#BANNERFORM .dropify').dropify({
            messages: {
                default: 'Drag and drop a file here or click',
                replace: 'Drag and drop or click to replace',
                remove: 'Remove',
                error: 'Ooops, something wrong appended.'
            },
            error: {
                fileSize: 'The file size is too big (1M max).'
            }
        });
    }

    $("#BANNERFORM").on('submit', function(e) {
        e.preventDefault();
        var form = this;
        $(form).addClass('was-validated');
        if (form.checkValidity() === false) {
            e.stopPropagation();
            return false;
        }

        var $btn = $("#bannerSaveBtn");
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

        $.ajax({
            url: @if (isset($data))'{{ URL::route('banner.update', $data->id) }}'@else'{{ URL::route('banner.store') }}'@endif,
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
                        window.location.href = '{{ route('banner.index') }}';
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
</script>
