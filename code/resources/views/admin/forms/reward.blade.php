<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit Stores</h4>
@else
    <h4 class="custom-modal-title">Add Stores</h4>
@endif
<div class="custom-modal-text text-left">
    <form id="StoreFORM" class="needs-validation" >
        @csrf
        @if(isset($data)) @method('PUT') @endif

        <div class="form-group">
            <label for="name">Sub Services </label>
            <select class="form-control select2" name="subservice" id="subservice" required>
                <option value="">--Select Sub Category--</option>
                @foreach(\App\Helper\Helper::getList() as $mc)
                    <option value="{{$mc->id}}" @if(isset($data)) @if($data->service == $mc->id) selected @endif @endif>{{$mc->title}}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="name">Point <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="point" id="point" placeholder="point" value="@if(isset($data)){{$data->point}}@endif" required>
        </div>

        <div class="form-group">
            <label for="name">Values <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="value" id="value" placeholder="Values" value="@if(isset($data)){{$data->value}}@endif" required>
        </div>
<div class="form-group">
            <label for="name">Valid From : <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="ValidFrom" id="ValidFrom" placeholder="Valid From" value="@if(isset($data)){{$data->ValidFrom}}@endif" required>
        </div>
        <div class="form-group">
            <label for="name">Valid To : <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="ValidTo" id="ValidTo" placeholder="Values" value="@if(isset($data)){{$data->ValidTo}}@endif" required>
        </div>
        <div class="form-group">
            <label for="name">Offer Code : <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="OfferCode" id="OfferCode" placeholder="OfferCode" value="@if(isset($data)){{$data->OfferCode}}@endif" required>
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
<script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>

<script>
    //$('.select2').select2();

    $("#StoreFORM").on('submit',(function(e) {
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url:@if(isset($data))'{{URL::route('reward.update',$data->id)}}'@else'{{URL::route('reward.store')}}'@endif, // Url to which the request is send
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
                            window.location.href = '{{route('reward.index')}}';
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
