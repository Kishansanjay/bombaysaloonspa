<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Video</h4>
@else
    <h4 class="custom-modal-title">Add Video</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="vlink">Video Link <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="vlink" id="vlink" placeholder="Video link"
                value="@if(isset($data)){{$data->vlink}}@endif" required>
            <div class="invalid-feedback">
                Please enter a video link.
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="introSaveBtn">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-1"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    $("#StoreFORM").on('submit', function(e) {
        e.preventDefault();
        var form = this;
        $(form).addClass('was-validated');
        if (form.checkValidity() === false) {
            e.stopPropagation();
            return false;
        }

        var $btn = $("#introSaveBtn");
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

        $.ajax({
            url: @if (isset($data))'{{ URL::route('intro.update', $data->id) }}'@else'{{ URL::route('intro.store') }}'@endif,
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
                        window.location.href = '{{ route('intro.index') }}';
                    }, 1000);
                } else {
                    $btn.prop('disabled', false).html(originalHtml);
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
                $btn.prop('disabled', false).html(originalHtml);
                var errMsg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Something went wrong. Please try again.';
                $.NotificationApp.send("Error !", errMsg, "top-right", "#3b98b5", "error");
            }
        });
    });
</script>
