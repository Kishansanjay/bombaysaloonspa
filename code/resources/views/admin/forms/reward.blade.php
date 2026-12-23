<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Reward</h4>
@else
    <h4 class="custom-modal-title">Add Reward</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation">
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="subservice">Sub Services <span class="text-danger">*</span></label>
            <select class="form-control select2" name="subservice" id="subservice" required>
                <option value="">--Select Sub Category--</option>
                @foreach (\App\Helper\Helper::getList() as $mc)
                    <option value="{{ $mc->id }}"
                        {{ isset($data) && $data->service == $mc->id ? 'selected' : '' }}>{{ $mc->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="point">Point <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="point" id="point" placeholder="Point"
                    value="{{ isset($data) ? $data->point : '' }}" required>
            </div>

            <div class="form-group col-md-6">
                <label for="value">Values <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="value" id="value" placeholder="Values"
                    value="{{ isset($data) ? $data->value : '' }}" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="ValidFrom">Valid From <span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="ValidFrom" id="ValidFrom"
                    value="{{ isset($data) ? $data->ValidFrom : '' }}" required>
            </div>

            <div class="form-group col-md-6">
                <label for="ValidTo">Valid To <span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="ValidTo" id="ValidTo"
                    value="{{ isset($data) ? $data->ValidTo : '' }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="OfferCode">Offer Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="OfferCode" id="OfferCode" placeholder="Offer Code"
                value="{{ isset($data) ? $data->OfferCode : '' }}" required>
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
                '{{ URL::route('reward.update', $data->id) }}'
            @else
                '{{ URL::route('reward.store') }}'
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
                        window.location.href = '{{ route('reward.index') }}';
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
