<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit Review</h4>
@else
    <h4 class="custom-modal-title">Add Review</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation">
        @csrf
        @if(isset($data)) @method('PUT') @endif

        <div class="form-group">
            <label for="name">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="@if(isset($data)){{$data->name}}@endif" required >
        </div>

        <div class="form-group">
            <label for="name">Designation <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="designation" id="designation" placeholder="Designation" value="@if(isset($data)){{$data->designation}}@endif" required>
        </div>

        <div class="form-group">
            <label for="name">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" name="descp" id="descp" rows="3" required>@if(isset($data)){{$data->descp}}@endif</textarea>
        </div>

        <div class="form-group">
            <label for="name">Video Link <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="rlink" id="rlink" placeholder="Video link" value="@if(isset($data)){{$data->rlink}}@endif" required>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light m-l-10" onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </form>
</div>


<link href="{{asset('panel/assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/assets/libs/summernote/summernote-bs4.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
{{--<link href='https://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>--}}
<!-- Footable css -->
<link href="{{asset('panel/assets/libs/footable/footable.core.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">

<!-- Summernote js -->
<script src="{{asset('panel/assets/libs/summernote/summernote-bs4.min.js')}}"></script>
<!-- Dropzone file uploads-->
<script src="{{asset('panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
<script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
<!-- Init js -->
<script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
<!-- Plugin js-->
<script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
<!-- Validation init js-->
<script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
<script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
<script>
    $("#StoreFORM").on('submit',(function(e) {
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url:@if(isset($data))'{{URL::route('review.update',$data->id)}}'@else'{{URL::route('review.store')}}'@endif, // Url to which the request is send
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
                            window.location.href = '{{route('review.index')}}';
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
                }
            });
        }
    }));

</script>
