<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit Banner</h4>
@else
    <h4 class="custom-modal-title">Add Banner</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="BANNERFORM" class="needs-validation">
        @csrf
        @if(isset($data)) @method('PUT') @endif
        <div class="form-group">
            <label for="name">Banner Title</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Banner Title" value="@if(isset($data)){{$data->name}}@endif" >
        </div>

        <div class="form-group">
            <label for="name">Banner Heading</label>
            <input type="text" class="form-control" name="heading" id="heading" placeholder="Banner Description" value="@if(isset($data)){{$data->heading}}@endif" >
        </div>

        <div class="form-group">
            <label for="name">Link</label>
            <input type="text" class="form-control" name="link" id="link" placeholder="Link" value="@if(isset($data)){{$data->link}}@endif" >
        </div>

        <div class="form-group">
            <label for="name">Sort Order</label>
            <input type="number" class="form-control" name="sort_order" id="sort_order" placeholder="sort order" value="@if(isset($data)){{$data->sortorder}}@endif" required>
        </div>

        <div class="form-group">
            <label for="category">Banner Image [size must be 1920x956]</label>
            @if(isset($data))
                <input type="file" class="dropify" name="files" data-default-file="{{asset('/uploads/banner')}}/{{$data->image}}" />
            @else
                <input type="file" class="dropify" name="files" data-default-file="{{asset('/uploads/banner/default.png')}}"  required/>
            @endif
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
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
    $("#BANNERFORM").on('submit',(function(e) {
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url:@if(isset($data))'{{URL::route('banner.update',$data->id)}}'@else'{{URL::route('banner.store')}}'@endif, // Url to which the request is send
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
                            window.location.href = '{{route('banner.index')}}';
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
