<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit Stylist</h4>
@else
    <h4 class="custom-modal-title">Add Stylist</h4>
@endif
<form id="SUBMITFORM">
    <div class="custom-modal-text text-left">
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="name">Full Name <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                            value="{{ isset($data) ? $data->name : '' }}" required>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="mobile">Mobile <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile No"
                            value="{{ isset($data) ? $data->mobile : '' }}"
                            onkeyup="this.value=this.value.replace(/[^0-9]/g,'');" required>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="address">Address</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="address" id="address" rows="3" placeholder="Address">{{ isset($data) ? $data->address : '' }}</textarea>
                    </div>
                </div>

                <div class="form-group row mb-3 mb-md-0">
                    <label class="col-sm-3 col-form-label" for="files">Image</label>
                    <div class="col-sm-9">
                        <input type="file" class="dropify" name="files" id="files"
                            data-default-file="{{ asset('uploads/user/' . (isset($data) && !empty($data->image) ? $data->image : 'default.png')) }}" />
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="date">DOB</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" name="date" id="date"
                            value="{{ isset($data) ? $data->date : date('Y-m-d') }}">
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="email">Email <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email"
                            value="{{ isset($data) ? $data->email : '' }}" required>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="store">Store <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <select class="form-control" name="store" id="store" required>
                            <option value="">---Select Store---</option>
                            @foreach (\App\Helper\Helper::getStoreList() as $st)
                                <option value="{{ $st->id }}"
                                    {{ isset($data) && $data->store_id == $st->id ? 'selected' : '' }}>{{ $st->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label class="col-sm-3 col-form-label" for="username">Username <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="username" id="username" placeholder="Username"
                            value="{{ isset($data) ? $data->username : '' }}" required>
                    </div>
                </div>

                @if (!isset($data))
                    <div class="form-group row mb-0">
                        <label class="col-sm-3 col-form-label" for="password">Password <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password"
                                required>
                        </div>
                    </div>
                @endif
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

<script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>
<script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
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
                '{{ URL::route('stylist.update', $data->id) }}'
            @else
                '{{ URL::route('stylist.store') }}'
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
                        window.location.href = '{{ route('stylist.index') }}';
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
