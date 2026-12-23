<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Send Mail</h4>
@else
    <h4 class="custom-modal-title">Add Mail</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="TAGFORM" class="needs-validation" novalidate>
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="fname">Name</label>
            <input type="text" class="form-control" name="fname" id="fname"
                value="@if(isset($data)){{$data->name.' '.$data->l_name}}@endif" readonly>
        </div>
        <div class="form-group">
            <label for="email">Email ID</label>
            <input type="text" class="form-control" name="email" id="email"
                value="@if(isset($data)){{$data->email}}@endif" readonly>
        </div>
        <div class="form-group">
            <label for="type">Type <span class="text-danger">*</span></label>
            <select class="form-control aptType" name="type" id="type" required style="cursor: pointer;">
                <option value="">---Select Type---</option>
                <option value="Confirm">Confirm</option>
                <option value="Change">Change</option>
                <option value="Cancel">Cancel</option>
            </select>
            <div class="invalid-feedback">
                Please select a mail type.
            </div>
        </div>
        <div class="form-group creason" style="display: none;">
            <label for="c_reason">Reason For Change <span class="text-danger">*</span></label>
            <textarea name="c_reason" id="c_reason" class="form-control" rows="3"></textarea>
            <div class="invalid-feedback">
                Please provide a reason for change.
            </div>
        </div>
        <div class="form-group">
            <label for="message">Message</label>
            <textarea class="form-control" name="message" id="message" rows="5"></textarea>
            <div class="invalid-feedback">
                Please enter a message.
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btn_sub1">Send</button>
            <button type="button" disabled style="display: none;" id="btn_sub2"
                class="btn btn-success waves-effect waves-light">
                <i class="fa fa-spinner fa-spin mr-1"></i>
                Sending...
            </button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-1"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<script>
    $("#TAGFORM").on('change', '.aptType', function() {
        if ($(this).val() == "Change") {
            $(".creason").show();
            $("#c_reason").attr('required', 'required');
            $("#message").removeAttr('required');
        } else {
            $(".creason").hide();
            $("#c_reason").removeAttr('required');
            $("#message").attr('required', 'required');
        }
    });

    $("#TAGFORM").on('submit', function(e) {
        e.preventDefault();
        var form = this;
        $(form).addClass('was-validated');
        if (form.checkValidity() === false) {
            e.stopPropagation();
            return false;
        }

        $("#btn_sub1").hide();
        $("#btn_sub2").show();

        $.ajax({
            url: @if (isset($data))'{{ URL::route('appointment.update', $data->id) }}'@else''@endif,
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
                        Custombox.modal.close();
                        if (typeof fetch_data === 'function' && typeof all !== 'undefined') {
                            fetch_data($("#cpage").val() || 1, all[0], all[1], all[2], all[3], all[4], all[5]);
                        }
                    }, 1000);
                } else {
                    $("#btn_sub1").show();
                    $("#btn_sub2").hide();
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
                $("#btn_sub1").show();
                $("#btn_sub2").hide();
                var errMsg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Something Went Wrong! Please Try Again.';
                $.NotificationApp.send("Error !", errMsg, "top-right", "#3b98b5", "error");
            }
        });
    });
</script>
