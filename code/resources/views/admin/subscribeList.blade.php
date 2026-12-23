@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Subscribers</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">View and manage newsletter subscriber email addresses.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <span class="badge bg-soft-primary text-primary px-3 py-2" style="font-size: 12.5px;">
                        Total: {{ method_exists($data, 'total') ? $data->total() : count($data) }}
                    </span>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Filter Toolbar -->
                            <form method="GET" action="{{ route('subscribe.index') }}" class="p-3 mb-4 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="form-row align-items-end">
                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="per_page" class="font-weight-medium mb-1" style="font-size: 12.5px;">Show</label>
                                        <select name="per_page" id="per_page" class="custom-select" onchange="this.form.submit()">
                                            @foreach ([10, 25, 50, 100] as $size)
                                                <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                                    {{ $size }} rows
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4 mb-2 mb-md-0">
                                        <label for="search" class="font-weight-medium mb-1" style="font-size: 12.5px;">Search Email</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fe-search"></i></span>
                                            </div>
                                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                                placeholder="Search subscriber email..." class="form-control" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="date_from" class="font-weight-medium mb-1" style="font-size: 12.5px;">Date From</label>
                                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="form-control">
                                    </div>

                                    <div class="form-group col-sm-6 col-md-2 mb-2 mb-md-0">
                                        <label for="date_to" class="font-weight-medium mb-1" style="font-size: 12.5px;">Date To</label>
                                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="form-control">
                                    </div>

                                    <div class="form-group col-md-2 mb-0 d-flex" style="gap: 6px;">
                                        <button type="submit" class="btn btn-primary flex-fill waves-effect waves-light">
                                            <i class="fe-filter mr-1"></i> Filter
                                        </button>
                                        <a href="{{ route('subscribe.index') }}" class="btn btn-light border waves-effect" title="Reset Filters">
                                            <i class="fe-rotate-ccw"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-centered table-bordered table-hover mb-0">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Email ID</th>
                                            <th>Subscribed Date</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data) && count($data) > 0)
                                            @php
                                                $start = method_exists($data, 'firstItem') && $data->firstItem() ? $data->firstItem() : 1;
                                            @endphp
                                            @foreach ($data as $index => $dt)
                                                @php
                                                    $rawDate = $dt->created_at ?? ($dt->date ?? null);
                                                    $subDate = $rawDate ? date('d M Y, h:i A', strtotime($rawDate)) : '-';
                                                @endphp
                                                <tr>
                                                    <td width="7%" class="text-center">{{ $start + $index }}</td>
                                                    <td width="55%">
                                                        <div class="d-flex align-items-center" style="gap: 8px;">
                                                            <span class="font-weight-medium text-dark">{{ $dt->email }}</span>
                                                        </div>
                                                    </td>
                                                    <td width="26%" class="text-nowrap text-muted">{{ $subDate }}</td>
                                                    <td width="12%" class="text-center">
                                                        <form class="DELETEFORM" style="display:inline-block;">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url" value="{{ URL::route('subscribe.destroy', $dt->id) }}">
                                                            <button type="submit" class="action-icon btn btn-icons" title="Delete">
                                                                <i class="mdi mdi-delete mr-0"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">No subscribers found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            @if (method_exists($data, 'links'))
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mt-3 pt-3 border-top" style="gap: 12px;">
                                    <div class="text-muted" style="font-size: 13px;">
                                        @if ($data->total() > 0)
                                            Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} subscribers
                                        @else
                                            Showing 0 subscribers
                                        @endif
                                    </div>
                                    <div>
                                        {{ $data->links() }}
                                    </div>
                                </div>
                            @endif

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
                            window.location.reload();
                        }, 900);
                    } else {
                        $btn.prop('disabled', false);
                        var type = (data['statusCode'] == '102') ? "error" : "warning";
                        $.NotificationApp.send("Notice", data.message, "top-right", "#3b98b5", type);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false);
                    $.NotificationApp.send("Error !", "Unable to delete subscriber. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
