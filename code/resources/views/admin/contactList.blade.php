@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Contact Inquiries</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">Review and manage messages submitted through the contact form.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <span id="contactResultCount" class="badge bg-soft-primary text-primary px-3 py-2" style="font-size: 12.5px;">
                        Total: {{ isset($data) ? count($data) : 0 }}
                    </span>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Filter Toolbar -->
                            <div class="p-3 mb-4 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="form-row align-items-end">
                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="contactPageSize" class="font-weight-medium mb-1" style="font-size: 12.5px;">Show</label>
                                        <select id="contactPageSize" class="custom-select">
                                            <option value="10">10 rows</option>
                                            <option value="30" selected>30 rows</option>
                                            <option value="50">50 rows</option>
                                            <option value="100">100 rows</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3 mb-2 mb-md-0">
                                        <label for="demo-foo-search" class="font-weight-medium mb-1" style="font-size: 12.5px;">Search</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fe-search"></i></span>
                                            </div>
                                            <input id="demo-foo-search" type="text" placeholder="Search name, email, mobile..."
                                                class="form-control" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="filterDateFrom" class="font-weight-medium mb-1" style="font-size: 12.5px;">Date From</label>
                                        <input id="filterDateFrom" type="date" class="form-control">
                                    </div>

                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="filterDateTo" class="font-weight-medium mb-1" style="font-size: 12.5px;">Date To</label>
                                        <input id="filterDateTo" type="date" class="form-control">
                                    </div>

                                    <div class="form-group col-md-3 mb-0">
                                        <button type="button" id="resetContactFilters" class="btn btn-light border btn-block waves-effect">
                                            <i class="fe-rotate-ccw mr-1"></i> Reset Filters
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Keep hidden status select for foo-tables.init.js compatibility -->
                            <select id="demo-foo-filter-status" class="d-none">
                                <option value="">Show all</option>
                            </select>

                            <div class="table-responsive">
                                <table id="demo-foo-filtering" class="table table-bordered table-hover toggle-circle mb-0" data-page-size="30">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Email ID</th>
                                            <th>Mobile</th>
                                            <th>Message</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @if (isset($data) && count($data) > 0)
                                            @foreach ($data as $dt)
                                                @php
                                                    $rawDate = $dt->created_at ?? ($dt->date ?? null);
                                                    $isoDate = $rawDate ? date('Y-m-d', strtotime($rawDate)) : '';
                                                    $displayDate = $rawDate ? date('d M Y', strtotime($rawDate)) : '-';
                                                @endphp
                                                <tr class="contact-row" data-date="{{ $isoDate }}">
                                                    <td width="3%" class="text-center">{{ $i }}</td>
                                                    <td width="11%" class="text-nowrap text-muted">{{ $displayDate }}</td>
                                                    <td width="12%" class="font-weight-medium">{{ $dt->name }}</td>
                                                    <td width="14%">{{ $dt->email }}</td>
                                                    <td width="10%" class="text-nowrap">{{ $dt->phone }}</td>
                                                    <td width="45%" class="text-left">{{ $dt->message }}</td>
                                                    <td width="5%" class="text-center">
                                                        <form class="DELETEFORM" style="display:inline-block;">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url" value="{{ URL::route('contact.destroy', $dt->id) }}">
                                                            <button type="submit" class="action-icon btn btn-icons" title="Delete">
                                                                <i class="mdi mdi-delete mr-0"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @php $i++; @endphp
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">No contact inquiries found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr class="active">
                                            <td colspan="7" class="bg-light py-3 px-3">
                                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center" style="gap: 12px;">
                                                    <div id="contactPaginationInfo" class="text-muted" style="font-size: 13px;">
                                                        Showing {{ isset($data) ? count($data) : 0 }} entries
                                                    </div>
                                                    <ul class="pagination pagination-rounded justify-content-end footable-pagination mb-0"></ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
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
        var keys = {};
        $(document).keydown(function (e) {
            if (e.which == 27) { location.href = '{{ route('Dashboard') }}'; }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                $("#BannerId").click();
                delete keys[78];
            }
        }).keyup(function (e) {
            delete keys[e.which];
        });

        function applyContactDateFilter() {
            var fromDate = $('#filterDateFrom').val();
            var toDate = $('#filterDateTo').val();
            var $rows = $('#demo-foo-filtering tbody tr.contact-row');
            var total = $rows.length;
            var visible = 0;

            $rows.each(function () {
                var $row = $(this);
                var rowDate = ($row.attr('data-date') || '').trim();
                var hideByDate = false;

                if (fromDate && (!rowDate || rowDate < fromDate)) {
                    hideByDate = true;
                }
                if (toDate && (!rowDate || rowDate > toDate)) {
                    hideByDate = true;
                }

                if (hideByDate) {
                    $row.addClass('d-none footable-filtered');
                } else {
                    $row.removeClass('d-none');
                    if (!$row.hasClass('footable-filtered')) {
                        visible++;
                    }
                }
            });

            if (!fromDate && !toDate) {
                visible = $('#demo-foo-filtering tbody tr.contact-row:not(.footable-filtered)').length;
            }

            $('#contactResultCount').text('Showing ' + visible + ' of ' + total);
            $('#contactPaginationInfo').text('Showing ' + visible + ' of ' + total + ' entries');
        }

        $('#contactPageSize').on('change', function () {
            var pageSize = parseInt($(this).val(), 10) || 30;
            $('#demo-foo-filtering').data('page-size', pageSize).trigger('footable_initialized');
            applyContactDateFilter();
        });

        $('#filterDateFrom, #filterDateTo').on('change', function () {
            $('#demo-foo-filtering').trigger('footable_filter', { filter: $('#demo-foo-search').val() || '' });
        });

        $('#demo-foo-filtering').on('footable_filtered', function () {
            applyContactDateFilter();
        });

        $('#resetContactFilters').on('click', function () {
            $('#demo-foo-search').val('');
            $('#filterDateFrom').val('');
            $('#filterDateTo').val('');
            $('#contactPageSize').val('30');
            $('#demo-foo-filtering').data('page-size', 30).trigger('footable_initialized');
            $('#demo-foo-filtering').trigger('footable_filter', { filter: '' });
            applyContactDateFilter();
        });

        /////////////////////////////////////// Delete Form ///////////////////////////////////////
        $(document).on('submit', '.DELETEFORM', function (e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete?')) {
                return false;
            }
            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var url = $form.find("input[name=url]").val();
            $btn.prop('disabled', true);

            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        setTimeout(function () {
                            window.location.href = '{{ route('contact.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false);
                        var type = (data['statusCode'] == '102') ? "error" : "warning";
                        $.NotificationApp.send("Notice", data.message, "top-right", "#3b98b5", type);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false);
                    $.NotificationApp.send("Error !", "Unable to delete inquiry. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
