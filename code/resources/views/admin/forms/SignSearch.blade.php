<table class="table table-centered table-bordered mb-0" >
    {{--                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50">--}}
    <thead class="thead">
    <tr>
        <th>#</th>
        <th>CHECKIN DATE</th>
        <th>NAME</th>
        <th>ZIPCODE</th>
        <th>MOBILE</th>
        <th>APPT</th>
        <th>SERVICES</th>
        <th>KNOWN US FROM</th>
        <th>REQUESTED STYLIST</th>
        <th>SERVICE STYLIST</th>
        <th>STORE</th>
        <th>STATUS</th>
        <th>ACTION</th>
        <th>#</th>
    </tr>
    </thead>
    <tbody>
    <?php $i=1;?>
    @if(isset($data))
        @foreach($data as $dt)
            <tr>
                <td width="2%" class="text-center">{{$i}}</td>
                <td width="5%" class="text-center">{{date('d-m-Y', strtotime($dt->res_date1)).' '.$dt->res_time}}</td>
                 <td width="10%" class="text-center">{{$dt->name.' '.$dt->l_name}}</td>
                 <td width="5%" class="text-center">{{$dt->zipcode}}</td>
                 <td width="5%" class="text-center">{{$dt->phone_number}}</td>
                 <td width="2%" class="text-center"></td>
                 <td width="15%" class="text-center">
                    @if($dt->new_services == null || $dt->new_services == '')
                        {{$dt->services}}
                    @else
                        @foreach(json_decode($dt->new_services, true) as $st)
                         <?php
                                                        $stname = \App\Helper\Helper::getServicesName($st);
                                                        if(count($stname)>0){
                                                            echo $stname[0]->title." ,";        
                                                        } 
                                                 ?>
                        @endforeach
                    @endif
                </td>
                <td width="5%" class="text-center">{{$dt->howknow}}</td>
                <td width="5%" class="text-center">{{$dt->stylist}}</td>
                <td width="5%" class="text-center"></td>
                <td width="3%" class="text-center"></td>
                <td width="3%" class="text-center">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                    </div>
                </td>
                <td width="5%" class="text-center">
                    <a href="{{route('signin.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>

                    <form class="DELETEFORM" style="display:inline-block;">
                        @method('DELETE')
                        @csrf
                        <input type="hidden" name="url" value="{{URL::route('signin.destroy',$dt->id)}}">
                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                    </form>
                </td>
                 <td width="2%" class="text-center"><a href="{{ route('signinPrint',[$dt->id]) }}" target="_blank" style="float: right;" class="btn btn-info waves-effect waves-light"><i class="mdi mdi-printer"></i></a></td>

            </tr>
            <?php $i++;?>
        @endforeach
    @endif
    </tbody>
</table>


<ul class="pagination pagination-rounded justify-content-end my-2">
    {{ $data->links() }}
</ul>


<script>
    /////////////////////////////////////// Delete Form ///////////////////////////////////////
    $(".DELETEFORM").on('submit',(function(e) {
        //console.log(e);
        if(e.isDefaultPrevented())
        {}
        else
        {
            if(!confirm('Are sure you want to delete ?')){
                return false;
            }
            var url = $(this).find("input[name=url]").val();
            e.preventDefault();
            $.ajax({
                url:url, // Url to which the request is send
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
                            window.location.href = '{{route('signin.index')}}';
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
