<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Stores</h4>
@else
    <h4 class="custom-modal-title">Add Stores</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="store_no">Store No <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="store_no" id="store_no" placeholder="Store No"
                value="{{ isset($data) ? $data->store_no : '' }}" required>
            <div class="invalid-feedback">Please enter store number.</div>
        </div>

        <div class="form-group">
            <label for="title">Store Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="title" id="title" placeholder="Store Name"
                value="{{ isset($data) ? $data->title : '' }}" required>
            <div class="invalid-feedback">Please enter store title.</div>
        </div>

        <div class="form-group">
            <label for="address">Address <span class="text-danger">*</span></label>
            <textarea name="address" id="address" class="form-control" rows="3" placeholder="Enter store address" required>{{ isset($data) ? $data->address : '' }}</textarea>
            <div class="invalid-feedback">Please enter store address.</div>
        </div>

        <div class="form-group">
            <label for="product-description">Description</label>
            <textarea class="form-control" id="product-description" name="description" rows="3"
                placeholder="Please enter description">{{ isset($data) ? $data->description : '' }}</textarea>
        </div>

        <div class="border-top pt-3 mt-3 text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-2"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    $("#StoreFORM").on('submit', function(e) {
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
                '{{ URL::route('stores.update', $data->id) }}'
            @else
                '{{ URL::route('stores.store') }}'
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
                        window.location.href = '{{ route('stores.index') }}';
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
