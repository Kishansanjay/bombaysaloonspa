<table class="table table-centered table-bordered mb-0">
    <thead class="thead">
    <tr>
        <th>#</th>
        <th>Image</th>
        <th>Main Category</th>
        <th>Title</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php $i=1;?>
    @if(isset($data))
        @foreach($data as $dt)
            <tr>
                <td width="5%" class="text-center">{{$i}}</td>
                <td width="10%" class="text-center"><img src="{{asset('uploads/blog')}}/{{$dt->blog_photo}}" alt="brand-img" height="70" title="brand-img"  /></td>
                {{--                                                <td width="10%" class="text-center">{{\App\Helper\Helper::getMainCategoryName($dt->main_id)->title}}</td>--}}
                <td width="10%" class="text-center">{{\App\Helper\Helper::getMainCategoryName($dt->blog_cat)->title}}</td>
                <td width="20%" class="text-center">{{$dt->blog_title}}</td>
                <td width="10%" class="text-center">{{$dt->blog_date}}</td>
                <td width="5%" class="text-center">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                    </div>
                </td>
                <td width="10%" class="text-center">
                    <a href="{{route('blog.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>
                    <form class="DELETEFORM" style="display:inline-block;">
                        @method('DELETE')
                        @csrf
                        <input type="hidden" name="url" value="{{URL::route('blog.destroy',$dt->id)}}">
                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                    </form>
                </td>
            </tr>
            <?php $i++;?>
        @endforeach
    @endif
    </tbody>
    {{--                                    <tfoot>--}}
    {{--                                    <tr class="active">--}}
    {{--                                        <td colspan="7">--}}
    {{--                                            <div class="text-right">--}}
    {{--                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>--}}
    {{--                                            </div>--}}
    {{--                                        </td>--}}
    {{--                                    </tr>--}}
    {{--                                    </tfoot>--}}
</table>

<ul class="pagination pagination-rounded justify-content-end my-2">
    {{ $data->links() }}
</ul>


<script>
    $(".status").on('change',function(e){ //alert();
            $.post('{{route('blog.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });
        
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
                                window.location.href = '{{route('blog.index')}}';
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