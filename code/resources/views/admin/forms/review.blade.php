<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Review</h4>
@else
    <h4 class="custom-modal-title">Add Review</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation">
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                value="{{ isset($data) ? $data->name : '' }}" required>
        </div>

        <div class="form-group">
            <label for="designation">Designation <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="designation" id="designation" placeholder="Designation"
                value="{{ isset($data) ? $data->designation : '' }}" required>
        </div>

        <div class="form-group">
            <label for="descp">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" name="descp" id="descp" rows="3" placeholder="Description" required>{{ isset($data) ? $data->descp : '' }}</textarea>
        </div>

        <div class="form-group">
            <label for="rlink">Video Link <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="rlink" id="rlink" placeholder="Video link"
                value="{{ isset($data) ? $data->rlink : '' }}" required>
        </div>

        <div class="border-top pt-3 mt-3 text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="submitBtn">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-2"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    $("#StoreFORM").on('submit', function(e) {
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
                '{{ URL::route('review.update', $data->id) }}'
            @else
                '{{ URL::route('review.store') }}'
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
                        window.location.href = '{{ route('review.index') }}';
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
