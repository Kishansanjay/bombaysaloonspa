<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Testimonial</h4>
@else
    <h4 class="custom-modal-title">Add Testimonial</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="TESTFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                value="{{ isset($data) ? $data->name : '' }}" required>
            <div class="invalid-feedback">
                Please enter name.
            </div>
        </div>

        <div class="form-group">
            <label for="designation">Designation <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="designation" id="designation" placeholder="Designation"
                value="{{ isset($data) ? $data->designation : '' }}" required>
            <div class="invalid-feedback">
                Please enter designation.
            </div>
        </div>

        <div class="form-group">
            <label for="descp">Description</label>
            <textarea name="descp" id="descp" class="form-control" rows="3" placeholder="Description">{{ isset($data) ? $data->descp : '' }}</textarea>
        </div>

        <div class="form-group">
            <label for="files">Image [size must be 70x70]</label>
            <input type="file" class="dropify" name="files" id="files"
                data-default-file="{{ asset('uploads/test/' . (isset($data) && !empty($data->image) ? $data->image : 'default.png')) }}" />
        </div>

        <div class="border-top pt-3 mt-3 text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-2"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>
<script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
<script>
    $("#TESTFORM").on('submit', function(e) {
        if (this.checkValidity && !this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('was-validated');
            return;
        }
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
                '{{ URL::route('testimonial.update', $data->id) }}'
            @else
                '{{ URL::route('testimonial.store') }}'
            @endif,
            type: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            success: function(data) {
                if (data['status']) {
                    $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                    setTimeout(function() {
                        window.location.href = '{{ route('testimonial.index') }}';
                    }, 1000);
                } else {
                    $btn.prop('disabled', false).html(origText);
                    if (data['statusCode'] == '101') {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                    } else if (data['statusCode'] == '102') {
                        $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                    } else {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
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
