@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="card-box">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <form class="form-inline">
                                <a href="{{route('category.create')}}" class="btn btn-pink btn-sm ml-1" title="Create New Category (Alt+N)"> New </a>
                            </form>
                        </div>
                        <h4 class="page-title">Category</h4>
                    </div>
                </div>

                <div class="col-xl-12">

                        <div class="table-responsive">
                            <table class="table table-borderless table-hover table-centered m-0">

                                <thead class="thead-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Sub Category</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(isset($data))
                                    @foreach($data as $dt)
                                        <tr>
                                            <td width="20%">
                                                <img src="{{asset('uploads/category')}}/{{$dt->image}}" alt="contact-img" height="100" title="contact-img"  />
                                            </td>
                                            <td width="20%"> <h5 class="m-0 font-weight-normal">{{$dt->title}}</h5> </td>
                                            <td width="30%" id="SubcategoryTable">
                                                <span category="{{$dt->id}}" subcategory="0" sname="" class="badge bg-soft-success text-success subcategory">Add</span>
                                                <?php $sub = \App\Helper\Helper::SubcategoryList($dt->id);?>
                                                @foreach($sub as $value)
                                                    <span category="{{$dt->id}}" subcategory="{{$value->id}}" sname="{{$value->title}}" class="badge bg-soft-success text-success subcategory">{{$value->title}}</span>
                                                @endforeach
                                            </td>
                                            <td width="7%">{{$dt->sort_order}}</td>
                                            <td width="8%">   <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" id="status" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                                                    <label class="custom-control-label" for="status"></label>
                                                </div>  </td>
                                            <td width="15%">
                                                <a href="{{route('category.edit',[$dt->id])}}" class="actionBtn"><i class="mdi mdi-square-edit-outline"></i></a>
                                                <a href="{{route('category.edit',[$dt->id])}}" class="actionBtn"><i class="mdi  mdi-trash-can-outline"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div> <!-- end container -->

    </div>
    {{------------------------------------Modal------------------------------------------------}}

    <div class="modal subcategoryModel" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="mySmallModalLabel">Sub Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body" id="subcategoryModalBody">
                    <form id="SUBMITFORM" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="id" value="0" id="id">
                        <input type="hidden" name="sid" value="0" id="sid">
                        <div class="form-group">
                            <input class="form-control" name="name" id="name" placeholder="Subcategory Name" required>
                            <div class="invalid-feedback">
                                Please enter Subcategory name !!!
                            </div>
                        </div>
                        <div class="form-group text-center">
                            <button class="btn btn-pink" type="submit" style="line-height: 10px;width: 100%">Save</button>
                        </div>
                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endsection
@section('stylesheetsection')
    <style>
        .subcategory{
            cursor: pointer;
        }
    </style>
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
                window.location.href = "{{route('category.create')}}";
                delete keys[78];
            }
        });


        $("#status").on('change',function(e){
            $.post('{{route('category.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        $(".subcategory").click(function (e) {
            $(".subcategoryModel").modal('show');
            $("#id").val($(this).attr('category'));
            $("#sid").val($(this).attr('subcategory'));
            $("#name").val($(this).attr('sname'));
            $("#name").focus();
        });

        $("#SUBMITFORM").on('submit',(function(e) {
            if(e.isDefaultPrevented()){
            }else{
                e.preventDefault();
                $.ajax({
                    url:'{{URL::route('subcategory.store')}}', // Url to which the request is send
                    type: "POST",             // Type of request to be send, called as method
                    data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false,       // The content type used when sending data to the server.
                    cache:false,             // To unable request pages to be cached
                    processData:false,        // To send DOMDocument or non processed data file it is set to false
                    success: function(data)   // A function to be called if request succeeds
                    {
                        if(data['status']){
                            $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                            location.reload();
                            // if(data['type']=='Insert'){
                            //     var cid = data['data']['ref_id'];
                            //     var sid = data['data']['id'];
                            //     var sname = data['data']['title'];
                            //     var td = '<span category="'+cid+'" subcategory="'+sid+'" class="badge bg-soft-success text-success subcategory">'+sname+'</span>';
                            //     $("#SubcategoryTable").append(td);
                            // }

                        }else{
                            if(data['statusCode']=='101'){
                                $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                            }else if(data['statusCode']=='102'){
                                $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                            }
                        }
                    }
                });
            }
        }));
    </script>
@endsection
