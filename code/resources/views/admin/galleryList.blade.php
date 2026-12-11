@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <br>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-lg-8">

                                </div>
                                <div class="col-lg-4">
                                    <div class="text-lg-right">
                                        <a href="{{route('gallery.create')}}" id="ModalButtonId" type="button" class="btn btn-secondary waves-effect waves-light mb-2 mr-2"><i class="fas fa-plus-square mr-1"></i> Add Gallery</a>
                                    </div>
                                </div><!-- end col-->
                            </div>

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered mb-0">
                                    <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Main Category</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1;?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="5%" class="text-center">{{$i}}</td>
                                                <td width="10%" class="text-center">{{\App\Helper\Helper::getMainCategoryName($dt->category)->title}}</td>
                                                <td width="50%" class="text-center">
                                                    <?php $pimg = json_decode($dt->image, true); ?>
                                                    @foreach($pimg as $image)
                                                        <img alt="brand-img" height="70" title="brand-img" src="{{asset('uploads/gallery')}}/{{$image}}" alt="">&nbsp;
                                                    @endforeach
                                                </td>
{{--                                                <img src="{{asset('uploads/blog')}}/{{$dt->blog_photo}}" alt="brand-img" height="70" title="brand-img"  />--}}
                                                <td width="10%" class="text-center">
                                                    <a href="{{route('gallery.edit',[$dt->id])}}" class="action-icon btn btn-icons EditButton"> <i class="mdi mdi-square-edit-outline mr-0"></i></a>
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('gallery.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>


                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->


        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->



@endsection
@section('stylesheetsection')

@endsection

@section('scriptsection')

    <script>
        var keys={};
        $(document).keydown(function (e) {
            //alert(e.which);
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                location.href='{{route('blog.create')}}';
                //$("#ModalButtonId").click();
                delete keys[78];
                delete keys[18];
            }
        });

        /////////////////////////////////////// Clone Product ///////////////////////////////////////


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
                                window.location.href = '{{route('gallery.index')}}';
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

@endsection
