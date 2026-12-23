@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Video Reviews</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Manage client review video links and reviewer names.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0 d-flex justify-content-sm-end align-items-center" style="gap: 10px;">
                    <span id="reviewResultCount" class="badge bg-soft-primary text-primary px-3 py-2" style="font-size: 12.5px;">
                        Total: {{ isset($data) ? count($data) : 0 }}
                    </span>
                    <button id="TestId" type="button" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Review
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Filter Toolbar -->
                            <div class="p-3 mb-4 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="form-row align-items-end">
                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="reviewPageSize" class="font-weight-medium mb-1" style="font-size: 12.5px;">Show</label>
                                        <select id="reviewPageSize" class="custom-select">
                                            <option value="10" selected>10 rows</option>
                                            <option value="25">25 rows</option>
                                            <option value="50">50 rows</option>
                                            <option value="100">100 rows</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4 mb-2 mb-md-0">
                                        <label for="demo-foo-search" class="font-weight-medium mb-1" style="font-size: 12.5px;">Search</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fe-search"></i></span>
                                            </div>
                                            <input id="demo-foo-search" type="text" placeholder="Search reviewer name or video link..."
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

                                    <div class="form-group col-md-2 mb-0">
                                        <button type="button" id="resetReviewFilters" class="btn btn-light border btn-block waves-effect">
                                            <i class="fe-rotate-ccw mr-1"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Keep hidden status select for foo-tables.init.js compatibility -->
                            <select id="demo-foo-filter-status" class="d-none">
                                <option value="">Show all</option>
                            </select>

                            <div class="table-responsive">
                                <table id="demo-foo-filtering" class="table table-centered table-hover table-bordered toggle-circle mb-0" data-page-size="10">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Name</th>
                                            <th>Review Video</th>
                                            <th>Subscribed Date</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @if (isset($data) && count($data) > 0)
                                            @foreach ($data as $dt)
                                                @php
                                                    $rawDate = $dt->created_at ?? null;
                                                    $isoDate = $rawDate ? date('Y-m-d', strtotime($rawDate)) : '';
                                                    $displayDate = $rawDate ? date('d M Y, h:i A', strtotime($rawDate)) : '-';
                                                @endphp
                                                <tr class="review-row" data-date="{{ $isoDate }}">
                                                    <td width="5%" class="text-center">{{ $i }}</td>
                                                    <td width="20%" class="font-weight-medium">{{ $dt->name ?: '-' }}</td>
                                                    <td width="42%">
                                                        @if (!empty($dt->rlink) && preg_match('/^https?:\/\//i', $dt->rlink))
                                                            <a href="{{ $dt->rlink }}" target="_blank" rel="noopener noreferrer" class="text-primary">
                                                                <i class="fe-video mr-1"></i>{{ \Illuminate\Support\Str::limit($dt->rlink, 60) }}
                                                                <i class="fe-external-link ml-1" style="font-size: 11px;"></i>
                                                            </a>
                                                        @else
                                                            <span>{{ $dt->rlink ?: '-' }}</span>
                                                        @endif
                                                    </td>
                                                    <td width="20%" class="text-nowrap text-muted">{{ $displayDate }}</td>
                                                    <td width="13%" class="text-center text-nowrap">
                                                        <button type="button" class="action-icon btn btn-icons StoreEdit"
                                                            link="{{ route('review.edit', [$dt->id]) }}" title="Edit">
                                                            <i class="mdi mdi-square-edit-outline mr-0"></i>
                                                        </button>
                                                        <form class="DELETEFORM d-inline-block">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url"
                                                                value="{{ URL::route('review.destroy', $dt->id) }}">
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
                                                <td colspan="5" class="text-center text-muted py-4">No video reviews found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr class="active">
                                            <td colspan="5" class="bg-light py-3 px-3">
                                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center" style="gap: 12px;">
                                                    <div id="reviewPaginationInfo" class="text-muted" style="font-size: 13px;">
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
    <!-- end wrapper -->

    <!-- Review Modal -->
    <a href="#test-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein"
        data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="test-modal" class="modal-demo"></div>
@endsection

@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>
    <script>
        var keys = {};
        $(document).keydown(function (e) {
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                $("#TestId").click();
                delete keys[78];
            }
        }).keyup(function (e) {
            delete keys[e.which];
        });

        function applyReviewDateFilter() {
            var fromDate = $('#filterDateFrom').val();
            var toDate = $('#filterDateTo').val();
            var $rows = $('#demo-foo-filtering tbody tr.review-row');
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
                visible = $('#demo-foo-filtering tbody tr.review-row:not(.footable-filtered)').length;
            }

            $('#reviewResultCount').text('Showing ' + visible + ' of ' + total);
            $('#reviewPaginationInfo').text('Showing ' + visible + ' of ' + total + ' entries');
        }

        $('#reviewPageSize').on('change', function () {
            var pageSize = parseInt($(this).val(), 10) || 10;
            $('#demo-foo-filtering').data('page-size', pageSize).trigger('footable_initialized');
            applyReviewDateFilter();
        });

        $('#filterDateFrom, #filterDateTo').on('change', function () {
            $('#demo-foo-filtering').trigger('footable_filter', { filter: $('#demo-foo-search').val() || '' });
        });

        $('#demo-foo-filtering').on('footable_filtered', function () {
            applyReviewDateFilter();
        });

        $('#resetReviewFilters').on('click', function () {
            $('#demo-foo-search').val('');
            $('#filterDateFrom').val('');
            $('#filterDateTo').val('');
            $('#reviewPageSize').val('10');
            $('#demo-foo-filtering').data('page-size', 10).trigger('footable_initialized');
            $('#demo-foo-filtering').trigger('footable_filter', { filter: '' });
            applyReviewDateFilter();
        });

        $("#TestId").on('click', function () {
            $.get('{{ route('review.create') }}', function (data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function () {
                    $("#name").focus();
                }, 400);
            }).fail(function () {
                $.NotificationApp.send("Error !", "Failed to load form.", "top-right", "#3b98b5", "error");
            });
        });

        $(document).on('click', '.StoreEdit', function () {
            var url = $(this).attr('link');
            $.get(url, {
                '_token': '{{ csrf_token() }}'
            }, function (data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function () {
                    $("#name").focus();
                }, 400);
            }).fail(function () {
                $.NotificationApp.send("Error !", "Failed to load review details.", "top-right", "#3b98b5", "error");
            });
        });

        $(document).on('submit', '.DELETEFORM', function (e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete?')) {
                return false;
            }
            var $btn = $(this).find('button[type="submit"]');
            var originalHtml = $btn.html();
            var url = $(this).find("input[name=url]").val();
            $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin mr-0"></i>');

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
                            window.location.href = '{{ route('review.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                        var type = (data['statusCode'] == '102') ? "error" : "warning";
                        $.NotificationApp.send("Notice", data.message, "top-right", "#3b98b5", type);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false).html(originalHtml);
                    $.NotificationApp.send("Error !", "Unable to delete review. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
