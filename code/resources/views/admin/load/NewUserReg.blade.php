<div class="header-section mb-3">
    <h4 class="header-title mb-1">User Registration Detail</h4>
    <p class="sub-header text-muted mb-0">User Login Approval</p>
</div>
<div class="mb-3">
    <div class="row align-items-center">
        <div class="col-12 form-inline">
            <div class="form-group mr-2 mb-2 mb-sm-0">
                <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                    <option value="">Show all</option>
                    <option value="active">Active</option>
                    <option value="disabled">Disabled</option>
                    {{--<option value="suspended">Suspended</option>--}}
                </select>
            </div>
            <div class="form-group mb-0">
                <input id="demo-foo-search" type="text" placeholder="Search" class="form-control form-control-sm" autocomplete="on">
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table id="demo-foo-filtering" class="table table-hover table-centered table-bordered tbl-user-reg toggle-circle mb-0" data-page-size="7">
        <thead class="thead">
            <tr>
                <th data-toggle="true">Full Name</th>
                <th>Company Name</th>
                <th data-hide="phone">Phone No</th>
                <th>Postal Code</th>
                <th>LICENSE / TAXID / STUDENTID</th>
                <th data-hide="phone, tablet" class="text-center">Status</th>
                <th class="text-center">Approval</th>
                <th class="text-center">#</th>
            </tr>
        </thead>
        <tbody>
        @if(isset($data) && count($data) > 0)
            @foreach($data as $dt)
                <tr>
                    <td class="font-weight-medium">{{$dt->fname}}</td>
                    <td>{{$dt->company_name}}</td>
                    <td>{{$dt->phone}}</td>
                    <td>{{$dt->postcode}}</td>
                    <td>
                        @if($dt->license != null)
                            <span class="badge bg-soft-primary text-primary">L-{{$dt->license}}</span>
                        @elseif($dt->tax_id != null)
                            <span class="badge bg-soft-info text-info">T-{{$dt->tax_id}}</span>
                        @elseif($dt->student_id != null)
                            <span class="badge bg-soft-warning text-warning">S-{{$dt->student_id}}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($dt->approve == 1)
                            <span class="badge label-table badge-success">Active</span>
                        @else
                            <span class="badge label-table badge-secondary">In-Active</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="custom-control custom-switch d-inline-block">
                            <input type="checkbox" class="custom-control-input approve" id="approve{{$dt->id}}" value="{{$dt->id}}" @if($dt->approve==1) checked @endif>
                            <label class="custom-control-label" for="approve{{$dt->id}}"></label>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="custom-control custom-checkbox d-inline-block">
                            <input type="checkbox" class="custom-control-input read" id="read{{$dt->id}}" value="{{$dt->id}}">
                            <label class="custom-control-label" for="read{{$dt->id}}">Mark As Read</label>
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="8" class="text-center text-muted py-4">No pending user registrations found.</td>
            </tr>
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

<script>
    $(".approve").on('change', function(e) {
        var $el = $(this);
        $el.prop('disabled', true);
        $.post('{{route('approve.status')}}', {id: $el.val(), _token: '{{ csrf_token() }}'}, function(data) {
            loadNewUsers();
        }).fail(function() {
            $el.prop('disabled', false);
            $el.prop('checked', !$el.prop('checked'));
            if (typeof $.NotificationApp !== 'undefined') {
                $.NotificationApp.send("Error !", "Failed to update approval status.", "top-right", "#3b98b5", "error");
            }
        });
    });

    $(".read").on('click', function(e) {
        var $el = $(this);
        $el.prop('disabled', true);
        $.post('{{route('read.status')}}', {id: $el.val(), _token: '{{ csrf_token() }}'}, function(data) {
            loadNewUsers();
        }).fail(function() {
            $el.prop('disabled', false);
            if (typeof $.NotificationApp !== 'undefined') {
                $.NotificationApp.send("Error !", "Failed to mark user as read.", "top-right", "#3b98b5", "error");
            }
        });
    });
</script>