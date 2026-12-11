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
                            </div>

                            <div class="mb-2">
                                <div class="row">
                                    <div class="col-12 text-sm-center form-inline">
                                        <div class="form-group mr-2">
                                            <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                                <option value="">Show all</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered mb-0">
                                    <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Email ID</th>
                                        {{--<th>Status</th>--}}
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1; ?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="10%">{{$i}}</td>
                                                <td width="70%"> <h5 class="m-0 font-weight-normal">{{$dt->email}}</h5> </td>
                                                {{--<td width="8%">--}}
                                                    {{--<div class="custom-control custom-switch">--}}
                                                        {{--<input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>--}}
                                                        {{--<label class="custom-control-label" for="status{{$dt->id}}"></label>--}}
                                                    {{--</div>--}}
                                                {{--</td>--}}
                                                <td width="10%">
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('subscribe.destroy',$dt->id)}}">
                                                        <button type="submit" class="action-icon" style="background: transparent;border: 0;cursor: pointer;"><i class="mdi mdi-delete"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>

                            <ul class="pagination pagination-rounded justify-content-end my-2">
                                {{$data->links()}}
                            </ul>
                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>


@endsection
@section('stylesheetsection')

@endsection

@section('scriptsection')

    <script>
        var keys={};
        $(document).keydown(function (e) {
            // Back Link
            if(e.which==27){ location.href='{{route('Dashboard')}}'; }
            // Shortcut Link
            keys[e.which] = true;
            if(keys[18] && keys[78]){
                $("#BannerId").click();
                delete keys[78];
            }
        });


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
                                window.location.href = '{{route('subscribe.index')}}';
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
