<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit Services</h4>
@else
    <h4 class="custom-modal-title">Add Services</h4>
@endif
<form id="SUBMITFORM" >
    <div class="custom-modal-text text-left">
        @csrf
        @if(isset($data)) @method('PUT') @endif
        <div class="row">
            <div class="col-xs-12 col-sm-7 col-md-7 col-lg-7 form-horizontal">
                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Main Category <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <select class="form-control" min="1" name="main_id" id="main_id" required>
                            <option value="">---Select Store---</option>
                            @foreach(\App\Helper\Helper::getMainCategoryList() as $mc)
                                <option value="{{$mc->id}}" @if(isset($data)) @if($data->serviceID == $mc->id) selected @endif @endif>{{$mc->title}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!--<div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Sub Service <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <select class="form-control" min="1" name="subservice" id="subservice" required>
                            <option value="">---Select Sub Service---</option>
                                <option value="Women" @if(isset($data)) @if($data->subservice == 'Women') selected @endif @endif>Women</option>
                                <option value="Man" @if(isset($data)) @if($data->subservice == 'Man') selected @endif @endif>Man</option>
                                <option value="Children" @if(isset($data)) @if($data->subservice == 'Children') selected @endif @endif>Children</option>
                        </select>
                    </div>
                </div> -->
                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Service Title <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="title" id="title" placeholder="Services Title" value="@if(isset($data)){{$data->title}}@endif" required>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Description <span class="text-danger"></span></label>
                    <div class="col-9">
                        <textarea class="form-control" name="description" id="description" rows="3" >@if(isset($data)){{$data->description}}@endif</textarea>
                    </div>
                </div>

            </div>



            <div class="col-xs-12 col-sm-5 col-md-5 col-lg-5 form-horizontal">

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Rate <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="rate" id="rate" placeholder="Price" value="@if(isset($data)){{$data->rate}}@endif" required>
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Suffix </label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="suffix" id="suffix" placeholder="Suffix" value="@if(isset($data)){{$data->suffix}}@endif" >
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Discount </label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="discount" id="discount" placeholder="discount" value="@if(isset($data)){{$data->discount}}@endif" >
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Reward Point </label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="reward_point" id="reward_point" placeholder="reward_point" value="@if(isset($data)){{$data->reward_point}}@endif" >
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="custom-modal-footer">
        <div class="custom-modal-button text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light">Save</button>
            <button type="button" class="btn btn-danger waves-effect waves-light m-l-10" onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </div>
</form>
{{--<script src="{{asset('panel/assets/js/pages/form-pickers.init.js')}}"></script>--}}

<link href="{{asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
<script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
<script type="text/javascript" src="{{asset('panel/assets/libs/select2-4.0.3/dist/js/select2.js')}}"></script>
<!-- Init js-->
<script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
<script>

    $("#SUBMITFORM").on('submit',(function(e) {
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url:@if(isset($data))'{{URL::route('service.update',$data->id)}}'@else'{{URL::route('service.store')}}'@endif, // Url to which the request is send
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
                            window.location.href = '{{route('service.index')}}';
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

