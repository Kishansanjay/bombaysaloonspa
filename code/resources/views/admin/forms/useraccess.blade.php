<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if(isset($data))
    <h4 class="custom-modal-title">Edit User Access</h4>
@else
    <h4 class="custom-modal-title">Add User Access</h4>
@endif
<form id="SUBMITFORM" >
    <div class="custom-modal-text text-left">
        @csrf
        @if(isset($data)) @method('PUT') @endif
        <input type="hidden" name="cid" id="cid" value="{{ $id }}">
        
        <div class="row">
            <div class="col-md-6">
                <label for="name">Generate Password&nbsp;&nbsp;&nbsp;<span style="color:red; font-size: 8px;">This Password Can Be Used To View Customer's Personal Information</span></label>
                <input type="text" name="password" id="password" class="form-control" value="@if(count($cdata)>0) {{$cdata[0]->pwd}} @endif">

            </div>
            <div class="col-md-6">
                <br>
                <button type="button" name="pwdbtn" id="pwdbtn" class="btn btn-info btn-sm" onclick="generatepass(7);">&nbsp;&nbsp;Generate</button>
            </div>
        </div>
        <div class="row">
            <br>
        </div>
        <div id="table">
                <table class="table table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th style="text-align: center;"><input type="checkbox" class="allcheck">&nbsp;&nbsp;</th>
                            <th>MAIN HEADER</th>
                            <th>SUB HEADER</th>
                            <th>READ/ADD<br>
                                <input type="checkbox" class="allcheckread">&nbsp;&nbsp;
                            </th>
                            <th>WRITE/UPDATE<br>
                                <input type="checkbox" class="allcheckwrite">&nbsp;&nbsp;
                            </th>
                            <th>REMOVE/DELETE<br>
                                <input type="checkbox" class="allcheckremove">&nbsp;&nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menu as $mn)
                            <?php
                            if(count($cdata)>0){ $chmenu = json_decode($cdata[0]->modules); }else{ $chmenu = array(); }
                            $addP = \App\DaxitHelper\helper::checkPr($id,"p_read",$mn->id);
                            $updateP = \App\DaxitHelper\helper::checkPr($id,"p_write",$mn->id);
                            $removeP = \App\DaxitHelper\helper::checkPr($id,"p_remove",$mn->id);
                            ?>
                            <tr>
                                <td align="center"><input type="checkbox" class="suball" name="hmenu[]" value="{{$mn->id}}" <?php if(in_array($mn->id,$chmenu)){ echo "checked"; } ?>></td>
                                <td><b class="font-weight-bold"><?php echo strtoupper($mn->mname); ?></b></td>
                                <td></td>
                                <td align="center"><input type="checkbox" style="cursor: pointer;" class="addm" name="addm[]" value="{{ $mn->id }}" <?php if($addP>0) echo "checked"; ?>></td>
                                <td align="center"><input type="checkbox" style="cursor: pointer;" class="updatem" name="updatem[]" value="{{ $mn->id }}" <?php if($updateP>0) echo "checked"; ?>></td>
                                <td align="center"><input type="checkbox" style="cursor: pointer;" class="removem" name="removem[]" value="{{ $mn->id }}" <?php if($removeP>0) echo "checked"; ?>></td>
                            </tr>
                            @foreach(\App\DaxitHelper\helper::submenuList($mn->id) as $sub)
                            <?php
                            if(count($cdata)>0){ $csmenu = json_decode($cdata[0]->sub_modules); }else{ $csmenu = array(); }
                            $addP = \App\DaxitHelper\helper::checkPr($id,"p_read",$sub->id);
                            $updateP = \App\DaxitHelper\helper::checkPr($id,"p_write",$sub->id);
                            $removeP = \App\DaxitHelper\helper::checkPr($id,"p_remove",$sub->id);
                            ?>
                                <tr>
                                    <td align="center"><input type="checkbox" class="suball" name="submenu[]" value="{{$sub->id}}" <?php if(in_array($sub->id,$csmenu)){ echo "checked"; } ?>></td>
                                    <td></td>
                                    <td><?php echo strtoupper($sub->mname); ?></td>
                                    <td align="center"><input type="checkbox" style="cursor: pointer;" class="adds" name="addm[]" value="{{ $sub->id }}" <?php if($addP>0) echo "checked"; ?>></td>
                                    <td align="center"><input type="checkbox" style="cursor: pointer;" class="updates" name="updatem[]" value="{{ $sub->id }}" <?php if($updateP>0) echo "checked"; ?>></td>
                                    <td align="center"><input type="checkbox" style="cursor: pointer;" class="removes" name="removem[]" value="{{ $sub->id }}" <?php if($removeP>0) echo "checked"; ?>></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
        </div>
    <div class="custom-modal-footer">
        <div class="custom-modal-button text-right">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btnsub1">Save</button>
            <button type="button" class="btn btn-success waves-effect waves-light" disabled style="display:none;" id="btnsub2">
                <i class="fa fa-spinner fa-spin"></i>
                &nbsp;&nbsp;Please Wait....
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
                url:@if(isset($data))'{{URL::route('useraccess.update',$data->id)}}'@else'{{URL::route('useraccess.store')}}'@endif, // Url to which the request is send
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
                            location.reload();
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
                        $.NotificationApp.send("Warning !", 'Internal Server Error', "top-right", "#3b98b5", "warning");
                        $("#btnsub1").show();
                        $("#btnsub2").hide();
                    }
                }
            });
        }
    }));
    
    function generatepass(length){
        //$("#pwdbtn").val('Generating......');
        var chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:?";
        var pass = "";
        for (var x = 0; x < length; x++) {
            var i = Math.floor(Math.random() * chars.length);
            pass += chars.charAt(i);
        }
        // alert(pass);
        $("#password").val(pass);
       // $("#pwdbtn").val('Generate');
    }

    $(".toggle-password").click(function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });

   
    
    
    $(document).on('click','.allcheck',function(){
        if($(this).prop('checked') ==  true){
            $(".suball").prop('checked',true);
        }else{
            $(".suball").prop('checked',false);
        }
    });

    $(document).on('click','.allcheckread,.allcheckwrite,.allcheckremove',function(){
        if($(this).attr('class') == "allcheckread"){
            if($(this).prop('checked') == true){
                $(".addm").prop('checked',true);
                $(".adds").prop('checked',true);
            }else{
                $(".addm").prop('checked',false);
                $(".adds").prop('checked',false);
            }
        }else if($(this).attr('class') == "allcheckwrite"){
            if($(this).prop('checked') == true){
                $(".updatem").prop('checked',true);
                $(".updates").prop('checked',true);
            }else{
                $(".updatem").prop('checked',false);
                $(".updates").prop('checked',false);
            }
        }else if($(this).attr('class') == "allcheckremove"){
            if($(this).prop('checked') == true){
                $(".removem").prop('checked',true);
                $(".removes").prop('checked',true);
            }else{
                $(".removem").prop('checked',false);
                $(".removes").prop('checked',false);
            }
        }
    });

    $(document).on('click','.adds,.updates,.removes',function(){
        if($(this).attr('class') == "adds"){
            if($(this).closest('tr').find('.suball').prop('checked') == true){
            }else{
                $(this).prop('checked',false);
            }
        }else if($(this).attr('class') == "updates"){
            if($(this).closest('tr').find('.suball').prop('checked') == true){
            }else{
                $(this).prop('checked',false);
            }
        }else if($(this).attr('class') == "removes"){
            if($(this).closest('tr').find('.suball').prop('checked') == true){
            }else{
                $(this).prop('checked',false);
            }
        }
    });

    $(document).on('click','.suball',function(){
        if($(this).prop('checked') == true){
            $(this).closest('tr').find('.adds').prop('checked',true);
            $(this).closest('tr').find('.updates').prop('checked',true);
            $(this).closest('tr').find('.removes').prop('checked',true);
        }else{
            $(this).closest('tr').find('.adds').prop('checked',false);
            $(this).closest('tr').find('.updates').prop('checked',false);
            $(this).closest('tr').find('.removes').prop('checked',false);
        }
    });
</script>

