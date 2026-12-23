<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Services</h4>
@else
    <h4 class="custom-modal-title">Add Services</h4>
@endif
<form id="SUBMITFORM">
    <div class="custom-modal-text text-left">
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12 col-md-7">
                <div class="form-group row mb-3">
                    <label class="col-sm-4 col-form-label" for="main_id">Main Category <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <select class="form-control" name="main_id" id="main_id" required>
                            <option value="">---Select Category---</option>
                            @foreach (\App\Helper\Helper::getMainCategoryList() as $mc)
                                <option value="{{ $mc->id }}"
                                    {{ isset($data) && $data->serviceID == $mc->id ? 'selected' : '' }}>{{ $mc->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-4 col-form-label" for="title">Service Title <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="title" id="title" placeholder="Services Title"
                            value="{{ isset($data) ? $data->title : '' }}" required>
                    </div>
                </div>

                <div class="form-group row mb-3 mb-md-0">
                    <label class="col-sm-4 col-form-label" for="description">Description</label>
                    <div class="col-sm-8">
                        <textarea class="form-control" name="description" id="description" rows="3" placeholder="Description">{{ isset($data) ? $data->description : '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-5">
                <div class="form-group row mb-3">
                    <label class="col-sm-4 col-form-label" for="rate">Rate <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="rate" id="rate" placeholder="Price"
                            value="{{ isset($data) ? $data->rate : '' }}" required>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-4 col-form-label" for="suffix">Suffix</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="suffix" id="suffix" placeholder="Suffix"
                            value="{{ isset($data) ? $data->suffix : '' }}">
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-4 col-form-label" for="discount">Discount</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="discount" id="discount" placeholder="Discount"
                            value="{{ isset($data) ? $data->discount : '' }}">
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-sm-4 col-form-label" for="reward_point">Reward Point</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="reward_point" id="reward_point" placeholder="Reward Point"
                            value="{{ isset($data) ? $data->reward_point : '' }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="custom-modal-footer">
        <div class="custom-modal-button text-right py-2">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-2"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </div>
</form>

<script>
    $("#SUBMITFORM").on('submit', function(e) {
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
                '{{ URL::route('service.update', $data->id) }}'
            @else
                '{{ URL::route('service.store') }}'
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
                        window.location.href = '{{ route('service.index') }}';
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
