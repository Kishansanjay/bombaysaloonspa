<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Main Category</h4>
@else
    <h4 class="custom-modal-title">Add Main Category</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="SUBMITFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="title">Main Category <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="title" id="title" placeholder="Category Name"
                value="@if(isset($data)){{$data->title}}@endif" required>
            <div class="invalid-feedback">
                Please enter Category name.
            </div>
        </div>
        <div class="form-group">
            <label for="product-description">Description</label>
            <textarea class="form-control" id="product-description" name="description" rows="3"
                placeholder="Please enter description">@if(isset($data)){{$data->description}}@endif</textarea>
        </div>
        <div class="form-group">
            <label for="category_files">Image</label>
            <input type="file" class="dropify" id="category_files" name="files"
                data-default-file="{{ asset('/uploads/category') }}/@if(isset($data)){{$data->image}}@else{{'default.png'}}@endif" />
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="mainCatSaveBtn">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-1"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    if ($.fn.dropify) {
        $('#SUBMITFORM .dropify').dropify({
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

    $("#SUBMITFORM").on('submit', function(e) {
        e.preventDefault();
        var form = this;
        $(form).addClass('was-validated');
        if (form.checkValidity() === false) {
            e.stopPropagation();
            return false;
        }

        var $btn = $("#mainCatSaveBtn");
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

        $.ajax({
            url: @if (isset($data))'{{ URL::route('maincategory.update', $data->id) }}'@else'{{ URL::route('maincategory.store') }}'@endif,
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
                        window.location.href = '{{ route('maincategory.index') }}';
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
