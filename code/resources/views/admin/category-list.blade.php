@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Category</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Manage categories and their subcategories.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{route('category.create')}}" class="btn btn-pink waves-effect waves-light" title="Create New Category (Alt+N)">
                        <i class="fas fa-plus-square mr-1"></i> New
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered table-bordered mb-0">
                                    <thead class="thead">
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
                                                <td width="15%">
                                                    <img src="{{asset('uploads/category')}}/{{$dt->image}}" alt="{{$dt->title}}" height="80" class="rounded" style="object-fit: cover;" title="{{$dt->title}}" loading="lazy" />
                                                </td>
                                                <td width="20%">
                                                    <h5 class="m-0 font-weight-normal">{{$dt->title}}</h5>
                                                </td>
                                                <td width="35%" id="SubcategoryTable">
                                                    <span category="{{$dt->id}}" subcategory="0" sname="" class="badge bg-soft-primary text-primary subcategory mb-1">+ Add</span>
                                                    <?php $sub = \App\Helper\Helper::SubcategoryList($dt->id);?>
                                                    @foreach($sub as $value)
                                                        <span category="{{$dt->id}}" subcategory="{{$value->id}}" sname="{{$value->title}}" class="badge bg-soft-success text-success subcategory mb-1">{{$value->title}}</span>
                                                    @endforeach
                                                </td>
                                                <td width="8%" class="text-center">{{$dt->sort_order}}</td>
                                                <td width="8%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if($dt->status==1) checked @endif>
                                                        <label class="custom-control-label" for="status{{$dt->id}}"></label>
                                                    </div>
                                                </td>
                                                <td width="14%" class="text-center">
                                                    <a href="{{route('category.edit',[$dt->id])}}" class="action-icon actionBtn mr-1" title="Edit"><i class="mdi mdi-square-edit-outline"></i></a>
                                                    <a href="{{route('category.edit',[$dt->id])}}" class="action-icon actionBtn" title="Delete"><i class="mdi mdi-trash-can-outline"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div> <!-- end container -->
    </div>
    {{------------------------------------Modal------------------------------------------------}}

    <div class="modal fade subcategoryModel" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="mySmallModalLabel">Sub Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="SUBMITFORM" class="needs-validation" novalidate>
                    @csrf
                    <div class="modal-body" id="subcategoryModalBody">
                        <input type="hidden" name="id" value="0" id="id">
                        <input type="hidden" name="sid" value="0" id="sid">
                        <div class="form-group mb-0">
                            <label for="name" class="col-form-label font-weight-medium">Subcategory Name <span class="text-danger">*</span></label>
                            <input class="form-control" name="name" id="name" placeholder="Subcategory Name" required>
                            <div class="invalid-feedback">
                                Please enter Subcategory name !!!
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
                        <button class="btn btn-pink" type="submit" id="subcategorySubmitBtn">Save</button>
                    </div>
                </form>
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
        }).keyup(function (e) {
            delete keys[e.which];
        });

        $(".status").on('change',function(e){
            $.post('{{route('category.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            }).fail(function () {
                $.NotificationApp.send("Error !", "Unable to update status. Please try again.", "top-right", "#3b98b5", "error");
            });
        });

        $(".subcategory").click(function (e) {
            $("#SUBMITFORM").removeClass('was-validated');
            $("#id").val($(this).attr('category'));
            $("#sid").val($(this).attr('subcategory'));
            $("#name").val($(this).attr('sname'));
            $(".subcategoryModel").modal('show');
        });

        $(".subcategoryModel").on('shown.bs.modal', function () {
            $("#name").focus();
        });

        $("#SUBMITFORM").on('submit',function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                $(this).addClass('was-validated');
                return false;
            }

            var $btn = $("#subcategorySubmitBtn");
            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url:'{{URL::route('subcategory.store')}}',
                type: "POST",
                data:new FormData(this),
                contentType: false,
                cache:false,
                processData:false,
                success: function(data)
                {
                    if(data['status']){
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        location.reload();
                    }else{
                        $btn.prop('disabled', false).text('Save');
                        if(data['statusCode']=='101'){
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }else if(data['statusCode']=='102'){
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        }else{
                            $.NotificationApp.send("Warning !", data.message || "Unable to save subcategory.", "top-right", "#3b98b5", "warning");
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Save');
                    $.NotificationApp.send("Error !", "Internal Server Error. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
