<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Offer</h4>
@else
    <h4 class="custom-modal-title">Add Offer</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="offer_name">Offer Name</label>
            <input type="text" class="form-control" name="offer_name" id="offer_name" placeholder="Offer Name"
                value="@if(isset($data)){{$data->offer_name}}@endif">
        </div>

        <div class="form-group">
            <label for="sdate">Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="sdate" id="sdate"
                value="@if(isset($data)){{$data->sdate}}@endif" required>
            <div class="invalid-feedback">
                Please select a date.
            </div>
        </div>

        <div class="form-group">
            <label for="offer_files">Offer Image <span class="text-danger">*</span></label>
            <input type="file" class="dropify" id="offer_files" name="files"
                data-default-file="{{ asset('/uploads/offer') }}/@if(isset($data)){{$data->image}}@else{{'default.png'}}@endif"
                @if (!isset($data)) required @endif />
            <div class="invalid-feedback">
                Please upload an offer image.
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="offerSaveBtn">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-1"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    if ($.fn.dropify) {
        $('#StoreFORM .dropify').dropify({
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

    $("#StoreFORM").on('submit', function(e) {
        e.preventDefault();
        var form = this;
        $(form).addClass('was-validated');
        if (form.checkValidity() === false) {
            e.stopPropagation();
            return false;
        }

        var $btn = $("#offerSaveBtn");
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

        $.ajax({
            url: @if (isset($data))'{{ URL::route('offers.update', $data->id) }}'@else'{{ URL::route('offers.store') }}'@endif,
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
                        window.location.href = '{{ route('offers.index') }}';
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
