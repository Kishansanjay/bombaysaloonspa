<div class="header-section mb-0">
    <h4 class="header-title">User Registration Detail</h4>
    <p class="sub-header">User Login Approval</p>
</div>
<div class="mb-2">
    <div class="row">
        <div class="col-12 text-sm-center form-inline">
            <div class="form-group mr-2">
                <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                    <option value="">Show all</option>
                    <option value="active">Active</option>
                    <option value="disabled">Disabled</option>
                    {{--<option value="suspended">Suspended</option>--}}
                </select>
            </div>
            <div class="form-group">
                <input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table id="demo-foo-filtering" class="table table-bordered tbl-user-reg toggle-circle mb-0" data-page-size="7">
        <thead>
            <tr>
                <th data-toggle="true">Full Name</th>
                <th>Company Name</th>
                <th data-hide="phone">Phone No</th>
                <th>Postal Code</th>
                <th>LICENSE/ TAXID/ STUDENTID</th>
                <th data-hide="phone, tablet">Status</th>
                <th>Approval</th>
                <th>#</th>
            </tr>
        </thead>
        <tbody>
        @if(isset($data))

            @foreach($data as $dt)
                <tr>
                    <td>{{$dt->fname}}</td>
                    <td>{{$dt->company_name}}</td>
                    <td>{{$dt->phone}}</td>
                    <td>{{$dt->postcode}}</td>
                    <td> @if($dt->license != null )
                            {{"L-".$dt->license}}
                        @elseif($dt->tax_id != null)
                            {{"T-".$dt->tax_id}}
                        @elseif($dt->student_id != null)
                            {{"S-".$dt->student_id}}
                        @endif</td>
                    <td align="center">@if($dt->approve == 1)
                            <span class="badge label-table badge-success">Active</span> @else <span class="badge label-table badge-secondary">In-Active</span> @endif
                    </td>
                    <td align="center">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input approve" id="approve{{$dt->id}}" value="{{$dt->id}}" @if($dt->approve==1) checked @endif>
                            <label class="custom-control-label" for="approve{{$dt->id}}"></label>
                        </div>
                    </td>
                    <td align="center">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input read" id="read{{$dt->id}}" value="{{$dt->id}}">
                            <label class="custom-control-label" for="read{{$dt->id}}">Mark As Read</label>
                        </div>
                    </td>
                </tr>
            @endforeach
        @endif
        </tbody>
        <tfoot>
        <tr class="active">
            <td colspan="8">
                <div class="text-right">
                    <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                </div>
            </td>
        </tr>
        </tfoot>
    </table>
</div> <!-- end .table-responsive-->

<script type="text/javascript">
     $(".approve").on('change',function(e){
            $.post('{{route('approve.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
                // location.reload();
                loadNewUsers();
            });
        });

        $(".read").on('click',function(e){
            $.post('{{route('read.status')}}',{id:$(this).val(),_token:'{{ csrf_token() }}'},function(data) {
                // location.reload();
                loadNewUsers();
            });
        });
</script>