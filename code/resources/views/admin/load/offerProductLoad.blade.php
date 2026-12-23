@php
    $mainId = $main ?? 0;
    $mainCategoryName = ($mainId != 0) ? \App\Helper\Helper::getCategoryName($mainId) : '';
@endphp

<div class="table-responsive" id="SearchTab">
    <table id="demo-foo-filtering" class="table table-hover table-centered table-bordered toggle-circle mb-0" data-page-size="7">
        <thead class="thead">
        <tr>
            @if(isset($main) && $main != 0)
                <th width="20%">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input checkAll" id="checkAll" name="checkAll" value="{{$mainId}}" mname="{{$mainCategoryName}}">
                        <label class="custom-control-label" for="checkAll">Select All</label>
                    </div>
                </th>
                <th width="80%">Product Name</th>
            @else
                <th width="15%" class="text-center">#</th>
                <th width="85%">Product Name</th>
            @endif
        </tr>
        </thead>
        <tbody>
        @if(isset($data) && count($data) > 0)
            @foreach($data as $vl)
                <tr>
                    <td width="20%" class="text-center">
                        <div class="custom-control custom-checkbox d-inline-block">
                            <input type="checkbox" class="custom-control-input checkProduct" id="checkProduct{{$vl->id}}" name="checkProduct" value="{{$vl->id}}" product="{{$vl->name}}" mainCate="{{$mainCategoryName}}" mid="{{$mainId}}">
                            <label class="custom-control-label" for="checkProduct{{$vl->id}}"></label>
                        </div>
                    </td>
                    <td width="80%">
                        <span class="font-weight-medium">{{$vl->name}}</span>
                        <span class="badge bg-soft-secondary text-dark ml-1">#{{$vl->id}}</span>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2" class="text-center text-muted py-4">No products found.</td>
            </tr>
        @endif
        </tbody>
        <tfoot>
        <tr class="active">
            <td colspan="2">
                <div class="text-right">
                    <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                </div>
            </td>
        </tr>
        </tfoot>
    </table>
</div> <!-- end .table-responsive-->

<script>
    if (typeof $.fn !== 'undefined' && typeof $.fn.footable === 'function') {
        $('#demo-foo-filtering').footable();
    }
</script>
