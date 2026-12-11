@extends('store.layout.app')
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
                                        <?php
                                        $path = Request::path();
                                        $userId = Session::get('StoreLogin')['id'];
                                        $menu = \App\DaxitHelper\helper::searchData($path,"web_url","tb_module");
                                        $ckAdd = \App\DaxitHelper\helper::checkPr($userId,"p_read",$menu[0]->id);
                                        if($ckAdd>0){
                                        ?>
                                        <a href="{{route('blogStr.create')}}" id="ModalButtonId" type="button" class="btn btn-secondary waves-effect waves-light mb-2 mr-2"><i class="fas fa-plus-square mr-1"></i> Add Blog</a>
                                        <?php } ?>
                                    </div>
                                </div><!-- end col-->
                            </div>

                            <div class="form-group row">
                                <div class="form-group col-md-2">
                                    <label for="inputCity" class="col-form-label">FROM DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="{{date("Y-m-01")}}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="inputZip" class="col-form-label">TO DATE<span style="color:red;">*</span></label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="{{date("Y-m-t")}}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="inputZip" class="col-form-label">Category</label>
                                    <select class="form-control" name="category" id="category">
                                        <option value="">---Select Store---</option>
                                        @foreach(\App\Helper\Helper::getMainCategoryList() as $st)
                                            <option value="{{$st->id}}">{{$st->title}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-3" style="margin: 25px 0px 0px 5px;">
                                    <button type="button" class="btn btn-info waves-effect waves-light dateSearch" >Search</button>
                                </div>

                            </div>

                            <div class="table-responsive" id="Loaddata">
{{--                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="10">--}}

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
                location.href='{{route('blogStr.create')}}';
                //$("#ModalButtonId").click();
                delete keys[78];
                delete keys[18];
            }
        });

        $(".status").on('change',function(e){ //alert();
            $.post('{{route('blogStr.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
            });
        });

        /////////////////////////////////////// Clone Product ///////////////////////////////////////

        var all = [];
        $(document).on('click','.dateSearch',function(e){
            var date1 = $("#from_date").val();
            var date2  = $("#to_date").val();
            var category  = $("#category").val();
            var arr2 = [];
            arr2.push(date1);
            arr2.push(date2);
            // alert(arr2);
            fetch_data(1,'category',arr2,category);
            all.length=0;
            all.push('category'); all.push(arr2); all.push(category);
        });

        $(document).on('click', '.pagination a', function (e) {
            event.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            // alert(all[0]);
            fetch_data(page,all[0],all[1],all[2]);
        });

        function fetch_data(page,text,filter,category) {
            var url = window.location.href;
            url = url.replace('blogStr','');
            $.ajax({
                url: url+"blogStr/pagination/fetch_data?page=" + page +"&text="+text+"&filter="+filter+"&category="+category,
                success: function (data) {
                    $('#Loaddata').html(data);
                }
            });
        }
        //fetch_data(1,'','','');

        var date1 = $("#from_date").val();
        var date2  = $("#to_date").val();
        var category  = $("#category").val();
        var arr2 = [];
        arr2.push(date1);
        arr2.push(date2);
        // alert(arr2);
        fetch_data(1,'category',arr2,category);
        all.length=0;
        all.push('category'); all.push(arr2); all.push(category);
    </script>

@endsection
