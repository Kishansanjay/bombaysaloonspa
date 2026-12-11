<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Send Mail</h4>
@else
    <h4 class="custom-modal-title">Add Mail</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="TAGFORM" class="needs-validation" >
        @csrf
        @if(isset($data)) @method('PUT') @endif
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" name="fname" id="fname" value="@if(isset($data)){{$data->name.' '.$data->l_name}}@endif" readonly>
        </div>
        <div class="form-group">
            <label for="name">Email ID</label>
            <input type="text" class="form-control" name="email" id="email" value="@if(isset($data)){{$data->email}}@endif" readonly>
        </div>
        <div class="form-group">
            <label for="name">Type <span style="color: red;">*</span></label>
            <select class="form-control aptType" name="type" id="type" required style="cursor: pointer;">
                <option value="">---Select Type---</option>
                    <option value="Confirm">Confirm</option>
                    <option value="Change">Change</option>
                    <option value="Cancel">Cancel</option>
            </select>
        </div>
         <div class="form-group creason" style="display: none;">
            <label for="name"> Reason For Change<span style="color: red">*</span></label>
            <textarea name="c_reason" id="c_reason" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label for="name">Message</label>
            <textarea class="form-control" name="message" id="message" rows="5" ></textarea>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btn_sub1">Send</button>
            <button type="button" disabled="" style="display: none;" id="btn_sub2" class="btn btn-success waves-effect waves-light">
                <i class="fa fa-spinner fa-spin"></i>
                Sending....
            </button>
            <button type="button" class="btn btn-danger waves-effect waves-light m-l-10" onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>

<!-- Plugins js -->
<script src="{{asset('/panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
<script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>

<!-- Init js-->
<script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>

<!-- Plugin js-->
<script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>

<!-- Validation init js-->
<script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
<script>
    $("#TAGFORM").on('submit',(function(e) {
         if(e.isDefaultPrevented()){
         }else{
             $("#btn_sub1").hide();
             $("#btn_sub2").show();
            e.preventDefault();
            $.ajax({
                url:'{{URL::route('appointment.update',$data->id)}}', // Url to which the request is send
                type: "POST",             // Type of request to be send, called as method
                data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                contentType: false,       // The content type used when sending data to the server.
                cache:false,             // To unable request pages to be cached
                processData:false,        // To send DOMDocument or non processed data file it is set to false
                success: function(data)   // A function to be called if request succeeds
                {
                    if(data['status']){
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        setTimeout(function(e){
                            $("#app-modal").html(data);
                            Custombox.modal.close();
                           fetch_data($("#cpage").val(),all[0],all[1],all[2],all[3]);
                        },1000);
                    }else{
                        if(data['statusCode']=='101'){
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }else if(data['statusCode']=='102'){
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        }else{
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }
                    }
                    $("#btn_sub1").show();
                    $("#btn_sub2").hide();
                },
                error:function(xhr){
                    if(xhr.status==500){
                        $.NotificationApp.send("Error !", 'Something Went Wrong! Please Try Again.', "top-right", "#3b98b5", "error");
                        $("#btn_sub1").show();
                        $("#btn_sub2").hide();
                    }
                }
            });
        }
    }));
    
    
      $(document).on('change','.aptType',function(e){
        if($(this).val()=="Change"){
            $(".creason").show();
            $("#c_reason").attr('required','required');
            $("#message").removeAttr('required');
        }else{
            $(".creason").hide();
            $("#c_reason").removeAttr('required');
            $("#message").attr('required','required');
        }
    });
</script>
