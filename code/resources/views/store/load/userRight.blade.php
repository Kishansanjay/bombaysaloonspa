<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>

<h4 class="custom-modal-title">!Enter Password To Continue</h4>
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation">
        @csrf
        <input type="hidden" id="userid" name="userid" value="{{ $data[0]->id }}">
        <div class="form-group">
            <label for="name">Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password"
                required>
            <span toggle="#password"
                style=" cursor: pointer; float: right; right: 42px; margin-left: 0px;    margin-top: -24px; position: absolute; z-index: 2;"
                class="fa fa-fw fa-eye  toggle-password"></span>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btnsub1">Save</button>
            <button type="button" class="btn btn-success waves-effect waves-light" id="btnsub2"
                style="display: none;" disabled>
                <i class="fa fa-spinner fa-spin"></i>
                &nbsp;&nbsp;
                Please Wait......
            </button>
            <button type="button" class="btn btn-danger waves-effect waves-light m-l-10"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>


<link href="{{ asset('panel/assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('panel/assets/libs/summernote/summernote-bs4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
    type="text/css" />

<!-- Footable css -->
<link href="{{ asset('panel/assets/libs/footable/footable.core.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">

<!-- Summernote js -->
<script src="{{ asset('panel/assets/libs/summernote/summernote-bs4.min.js') }}"></script>
<!-- Dropzone file uploads-->
<script src="{{ asset('panel/assets/libs/dropzone/dropzone.min.js') }}"></script>
<script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>
<!-- Init js -->
<script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
<!-- Plugin js-->
<script src="{{ asset('/panel/assets/libs/parsleyjs/parsley.min.js') }}"></script>
<!-- Validation init js-->
<script src="{{ asset('/panel/assets/js/pages/form-validation.init.js') }}"></script>
<script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>
<script>
    $("#StoreFORM").on('submit', (function(e) {
        if (e.isDefaultPrevented()) {} else {
            $("#btnsub1").hide();
            $("#btnsub2").show();
            e.preventDefault();
            $.ajax({
                url: '{{ route('grantPerm') }}', // Url to which the request is send
                type: "POST", // Type of request to be send, called as method
                data: new FormData(
                this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                contentType: false, // The content type used when sending data to the server.
                cache: false, // To unable request pages to be cached
                processData: false, // To send DOMDocument or non processed data file it is set to false
                success: function(data) // A function to be called if request succeeds
                {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function(e) {
                            location.reload();
                        }, 1000);
                    } else {
                        $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                            "error");
                        setTimeout(function() {
                            $("#btnsub1").show();
                            $("#btnsub2").hide();
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    if (xhr.status == 500) {
                        $.NotificationApp.send("Error !",
                            'Internal Server Error! Please try Again', "top-right",
                            "#3b98b5", "error");
                        $("#btnsub1").show();
                        $("#btnsub2").hide();
                    }
                }
            });
        }
    }));

    $(".toggle-password").click(function() {

        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });
</script>
