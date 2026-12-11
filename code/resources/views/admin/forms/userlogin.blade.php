<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit Store Admin</h4>
@else
    <h4 class="custom-modal-title">Add Store Admin</h4>
@endif
<form id="SUBMITFORM" >
    <div class="custom-modal-text text-left">
        @csrf
        @if(isset($data)) @method('PUT') @endif
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 form-horizontal">
                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Full Name <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="@if(isset($data)){{$data->name}}@endif" required>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Mobile <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile No" value="@if(isset($data)){{$data->mobile}}@endif" onkeyup="this.value=this.value.replace(/[^0-9]/,'');" maxlength="10" required>
                    </div>
                </div>
{{--                <div class="form-group row mb-0">--}}
{{--                    <label class="col-3 col-form-label" for="name">Role <span class="text-danger">*</span></label>--}}
{{--                    <div class="col-9">--}}
{{--                        <select class="form-control" min="1" name="role" id="role" required>--}}
{{--                            <option value="">---Select Role---</option>--}}
{{--                            <option value="StoreAdmin" @if(isset($data)) @if($data->role == 'StoreAdmin') selected @endif @endif>Store Admin</option>--}}
{{--                            <option value="Stylist" @if(isset($data)) @if($data->role == 'Stylist') selected @endif @endif>Stylist</option>--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="form-group row mb-1">
                    <label class="col-3 col-form-label" for="name">Address</label>
                    <div class="col-9">
                        <textarea class="form-control" name="address" id="address" rows="3" >@if(isset($data)){{$data->address}}@endif</textarea>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <label class="col-3 col-form-label" for="name">Image</label>
                    <div class="col-9">
                        <input type="file" class="dropify" name="files" data-default-file="{{asset('/uploads/user')}}/@if(isset($data)){{$data->image}}@else{{'default.png'}}@endif"  />
                    </div>
                </div>

            </div>



            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 form-horizontal">

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Date Of Birth</label>
                    <div class="col-9">
                        <input type="date" class="form-control" name="date" id="date" placeholder="" value="@if(isset($data)){{$data->date}}@else{{date('Y-m-d')}}@endif" >
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Email <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="@if(isset($data)){{$data->email}}@endif" required>
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Store <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <select class="form-control" min="1" name="store" id="store" required>
                            <option value="">---Select Store---</option>
                            @foreach(\App\Helper\Helper::getStoreList() as $st)
                                <option value="{{$st->id}}" @if(isset($data)) @if($data->store_id == $st->id) selected @endif @endif>{{$st->title}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Username <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="username" id="username" placeholder="Username" value="@if(isset($data)){{$data->username}}@endif" required>
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-3 col-form-label" for="name">Password <span class="text-danger">*</span></label>
                    <div class="col-9">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Password" value="@if(isset($data)){{$data->pwd}}@endif" required>
                        <span toggle="#password" style=" cursor: pointer; float: right; right: 42px; margin-left: 0px;    margin-top: -24px; position: absolute; z-index: 2;" class="fa fa-fw fa-eye  toggle-password"></span>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="custom-modal-footer">
        <div class="custom-modal-button text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btnsub1">Save</button>
            <button type="button" class="btn btn-success waves-effect waves-light " id="btnsub2" disabled style="display: none;">
                <i class="fa fa-spinner fa-spin"></i>
                &nbsp;&nbsp;Saving...Please Wait
            </button>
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
             $("#btnsub1").hide();
            $("#btnsub2").show();
            e.preventDefault();
            $.ajax({
                url:@if(isset($data))'{{URL::route('userlogin.update',$data->id)}}'@else'{{URL::route('userlogin.store')}}'@endif, // Url to which the request is send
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
                            window.location.href = '{{route('userlogin.index')}}';
                        },1000);
                    }else{
                        if(data['statusCode']=='101'){
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }else if(data['statusCode']=='102'){
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        }else{
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }
                        $("#btnsub1").show();
                        $("#btnsub2").hide();
                    }
                },
                error:function(xhr){
                    if(xhr.status==500){
                        $.NotificationApp.send("Error !", 'Internal Server Error!', "top-right", "#3b98b5", "error");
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

