<!-- Footable css -->
<link href="{{asset('panel/assets/libs/footable/footable.core.min.css')}}" rel="stylesheet" type="text/css" />


<div class="table-responsive" id="SearchTab">
    <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="7">
        <thead>
        <tr>
            @if(isset($main))
            @if($main != 0)
                <th width="15%"><input type="checkbox" class="checkAll" name="checkAll" value="{{$main}}" mname="{{\App\Helper\Helper::getCategoryName($main)}}" >  select all</th>
                <th width="85%">Product Name</th>
            @else
                <th width="15%">#</th>
                <th width="85%">Product Name</th>
            @endif
            @endif
        </tr>
        </thead>
        <tbody>
        @if(isset($data))
        @foreach($data as $vl)
            <tr>
                <td width="15%"><input type="checkbox" class="checkProduct" name="checkProduct" value="{{$vl->id}}" product="{{$vl->name}}" mainCate="{{\App\Helper\Helper::getCategoryName($main)}}" mid="{{$main}}"></td>
                <td width="85%">{{$vl->name}}-{{$vl->id}}</td>
            </tr>
        @endforeach
        @endif

        </tbody>
        <tfoot>
        <tr class="active">
            <td colspan="5">
                <div class="text-right">
                    <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                </div>
            </td>
        </tr>
        </tfoot>
    </table>
</div> <!-- end .table-responsive-->


<!-- Footable js -->
<script src="{{asset('panel/assets/libs/footable/footable.all.min.js')}}"></script>
<!-- Init js -->
<script src="{{asset('panel/assets/js/pages/foo-tables.init.js')}}"></script>

<script>

    {{--$(document).on('click','.checkAll',function (event) {--}}
    {{--$('input:checkbox').not(this).prop('checked', this.checked);--}}
    {{--var subarray = [];--}}
    {{--$('.checkProduct').each(function (e) {--}}
    {{--subarray.push({id: $(this).val()});--}}
    {{--});--}}
    {{--//console.log(subarray);--}}
    {{--$.post('{{ route('admin.getAllProduct') }}',{_token:'{{ csrf_token() }}',sr:subarray},function(data){--}}
    {{--console.log(data);--}}
    {{--for ($i=0; $i < data.length; $i++) {--}}
    {{--var pid = data[$i]['id'];--}}
    {{--var pname = data[$i]['name'];--}}
    {{--var mn = data[$i]['main_category'];--}}
    {{--//$ap = App\Helper\Helper::getCategoryName();--}}

    {{--var row = '<tr id="rm'+pid+'"><input type="hidden" name="rowid[]" class="rowid" value="'+pid+'">\n' +--}}
    {{--'<td><i class="dripicons-cross rowRemove"></i></td>\n' +--}}
    {{--'<td>'+mn+'</td>\n' +--}}
    {{--'<td>'+pname+'</td>\n' +--}}
    {{--'<input type="hidden" name="mainid[]" class="mainid" value="'+mn+'">\n' +--}}
    {{--'</tr>';--}}
    {{--$('#selectRow').append(row);--}}
    {{--}--}}
    {{--});--}}
    {{--});--}}

</script>
