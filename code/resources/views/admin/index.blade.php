@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Dashboard</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Overview of today's sign-ins, reservations, and active stylists.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('today.signinlist') }}" class="btn btn-primary waves-effect waves-light">
                        <i class="fe-users mr-1"></i> Today's Sign-Ins
                    </a>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="row">
                <div class="col-md-6 col-xl-3 mb-4">
                    <a href="{{ route('today.signinlist') }}" class="text-decoration-none">
                        <div class="widget-rounded-circle card-box mb-0">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-info border-info border">
                                        <i class="fe-user font-22 avatar-title text-info"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <h3 class="text-dark mt-1 mb-1">
                                            <span data-plugin="counterup">{{ \App\Helper\Helper::getTodaySignin() }}</span>
                                        </h3>
                                        <p class="text-muted mb-0 text-truncate font-weight-medium">Today Sign In</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3 mb-4">
                    <a href="{{ route('signin.index') }}" class="text-decoration-none">
                        <div class="widget-rounded-circle card-box mb-0">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                        <i class="fas fa-boxes font-22 avatar-title text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <h3 class="text-dark mt-1 mb-1">
                                            <span data-plugin="counterup">{{ \App\Helper\Helper::getTotalSignin() }}</span>
                                        </h3>
                                        <p class="text-muted mb-0 text-truncate font-weight-medium">Total Sign In</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3 mb-4">
                    <a href="{{ route('appointment.index') }}" class="text-decoration-none">
                        <div class="widget-rounded-circle card-box mb-0">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                        <i class="fe-calendar font-22 avatar-title text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <h3 class="text-dark mt-1 mb-1">
                                            <span data-plugin="counterup">{{ \App\Helper\Helper::getTodayAppt() }}</span>
                                        </h3>
                                        <p class="text-muted mb-0 text-truncate font-weight-medium">Reservation</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3 mb-4">
                    <a href="{{ route('stylist.index') }}" class="text-decoration-none">
                        <div class="widget-rounded-circle card-box mb-0">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                        <i class="fe-scissors font-22 avatar-title text-success"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="text-right">
                                        <h3 class="text-dark mt-1 mb-1">
                                            <span data-plugin="counterup">{{ \App\Helper\Helper::getTotalStylist() }}</span>
                                        </h3>
                                        <p class="text-muted mb-0 text-truncate font-weight-medium">Stylists</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Appointments Tables -->
            <div class="row">
                <!-- Hidden Today SignIn Users (kept for backwards compatibility) -->
                <div class="col-xl-12" style="display:none">
                    <div class="card-box">
                        <h4 class="header-title mb-3">Today SignIn Users</h4>
                        <div class="table-responsive" style="max-height: 320px;">
                            <table class="table table-centered table-hover mb-0">
                                <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Check-In Date</th>
                                        <th>Name</th>
                                        <th>Appt</th>
                                        <th>Services</th>
                                        <th>Requested Stylist</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @if (isset($sign))
                                        @foreach ($sign as $sg)
                                            <tr>
                                                <td class="text-center">{{ $i }}</td>
                                                <td class="text-center">{{ date('d-m-Y', strtotime($sg->date)) . ' ' . $sg->time }}</td>
                                                <td class="text-center">{{ $sg->f_name . ' ' . $sg->l_name }}</td>
                                                <td class="text-center">{{ $sg->appointment }}</td>
                                                <td class="text-center">
                                                    @if ($sg->new_services == null || $sg->new_services == '')
                                                        {{ $sg->services }}
                                                    @else
                                                        @foreach (json_decode($sg->new_services, true) as $st)
                                                            @php $stname = \App\Helper\Helper::getServicesName($st); @endphp
                                                            @if (count($stname) > 0)
                                                                {{ $stname[0]->title }},
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $sg->stylist }}</td>
                                                <td class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input signstatus"
                                                            id="status{{ $sg->id }}" value="{{ $sg->id }}"
                                                            @if ($sg->done_by == 1) checked @endif>
                                                        <label class="custom-control-label" for="status{{ $sg->id }}"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php $i++; @endphp
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Today's Appointment Sign In -->
                <div class="col-xl-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 font-weight-bold">Today's Appointment Sign In</h5>
                            <a href="{{ route('appointment.index') }}" class="btn btn-sm btn-light border">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 340px;">
                                <table class="table table-centered table-hover mb-0">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Schedule Time</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Services</th>
                                            <th class="text-center">Store</th>
                                            <th>Requested Stylist</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Res. From</th>
                                            <th>How's Know</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Mail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @if (isset($appt1) && count($appt1) > 0)
                                            @foreach ($appt1 as $at)
                                                <tr>
                                                    <td class="text-center">{{ $i }}</td>
                                                    <td class="text-nowrap">{{ date('d-m-Y', strtotime($at->res_date1)) . ' ' . $at->res_time }}</td>
                                                    <td class="font-weight-medium">{{ $at->name . ' ' . $at->l_name }}</td>
                                                    <td>{{ $at->phone_number }}</td>
                                                    <td>
                                                        @if ($at->new_services == null || $at->new_services == '')
                                                            {{ $at->services }}
                                                        @else
                                                            @foreach (json_decode($at->new_services, true) as $st)
                                                                @php $stname = \App\Helper\Helper::getServicesName($st); @endphp
                                                                @if (count($stname) > 0)
                                                                    {{ $stname[0]->title }},
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ optional(\App\Helper\Helper::getStoreName($at->store))->store_no ?? '-' }}</td>
                                                    <td>{{ $at->stylist }}</td>
                                                    <td class="text-center">{{ $at->user_type }}</td>
                                                    <td class="text-center">{{ $at->res_from }}</td>
                                                    <td>{{ $at->howknow }}</td>
                                                    <td class="text-center">
                                                        @if ($at->status == 1)
                                                            <span class="badge bg-soft-success text-success">Confirm</span>
                                                        @else
                                                            <span class="badge bg-soft-danger text-danger">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($at->status != 1)
                                                            <button type="button" class="btn btn-sm btn-info waves-effect waves-light AppEdit"
                                                                link="{{ route('appointment.edit', [$at->id]) }}">
                                                                <i class="fe-mail mr-1"></i> Mail
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @php $i++; @endphp
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="12" class="text-center text-muted py-4">No appointment sign-ins for today.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Appointment Website -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 font-weight-bold">Today's Appointment Website</h5>
                            <a href="{{ route('appointment.index') }}" class="btn btn-sm btn-light border">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 340px;">
                                <table class="table table-centered table-hover mb-0">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Schedule Time</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Services</th>
                                            <th class="text-center">Store</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Res. From</th>
                                            <th>Comment</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Mail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @if (isset($appt) && count($appt) > 0)
                                            @foreach ($appt as $at)
                                                <tr>
                                                    <td class="text-center">{{ $i }}</td>
                                                    <td class="text-nowrap">{{ date('d-m-Y', strtotime($at->res_date1)) . ' ' . $at->res_time }}</td>
                                                    <td class="font-weight-medium">{{ $at->name . ' ' . $at->l_name }}</td>
                                                    <td>{{ $at->phone_number }}</td>
                                                    <td>
                                                        @if ($at->new_services == null || $at->new_services == '')
                                                            {{ $at->services }}
                                                        @else
                                                            @foreach (json_decode($at->new_services, true) as $st)
                                                                @php $stname = \App\Helper\Helper::getServicesName($st); @endphp
                                                                @if (count($stname) > 0)
                                                                    {{ $stname[0]->title }},
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ optional(\App\Helper\Helper::getStoreName($at->store))->store_no ?? '-' }}</td>
                                                    <td class="text-center">{{ $at->user_type }}</td>
                                                    <td class="text-center">{{ $at->res_from }}</td>
                                                    <td>{{ $at->c_comment }}</td>
                                                    <td class="text-center">
                                                        @if ($at->status == 1)
                                                            <span class="badge bg-soft-success text-success">Confirm</span>
                                                        @else
                                                            <span class="badge bg-soft-danger text-danger">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($at->status != 1)
                                                            <button type="button" class="btn btn-sm btn-info waves-effect waves-light AppEdit"
                                                                link="{{ route('appointment.edit', [$at->id]) }}">
                                                                <i class="fe-mail mr-1"></i> Mail
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @php $i++; @endphp
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="11" class="text-center text-muted py-4">No website appointments for today.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Custom Modal Trigger -->
    <a href="#app-modal" id="CustomId" class="btn btn-danger waves-effect waves-light"
        data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="app-modal" class="modal-demo"></div>
@endsection

@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/jquery-knob/jquery.knob.min.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.selection.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/flot-charts/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('panel/assets/js/pages/dashboard-1.init.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/js/pages/form-validation.init.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>

    <script>
        $(".status").on('change', function () {
            $.post('{{ route('appointment.status') }}', { id: $(this).val(), _token: '{{ csrf_token() }}' });
        });

        $(".signstatus").on('change', function () {
            $.post('{{ route('signin.status') }}', { id: $(this).val(), _token: '{{ csrf_token() }}' });
        });

        $(".AppEdit").click(function () {
            var url = $(this).attr('link');
            $.get(url, { '_token': '{{ csrf_token() }}' }, function (data) {
                $("#app-modal").html(data);
                $("#CustomId").click();
                setTimeout(function () {
                    $("#name").focus();
                }, 400);
            });
        });

        $(".DELETEFORM").on('submit', function (e) {
            if (!e.isDefaultPrevented()) {
                if (!confirm('Are you sure you want to delete?')) {
                    return false;
                }
                var url = $(this).find("input[name=url]").val();
                e.preventDefault();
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
                                window.location.href = '{{ route('signin.index') }}';
                            }, 1000);
                        } else {
                            var type = (data['statusCode'] == '102') ? "error" : "warning";
                            $.NotificationApp.send("Notice", data.message, "top-right", "#3b98b5", type);
                        }
                    }
                });
            }
        });

        window.setTimeout(function () {
            window.location.reload();
        }, 20000);
    </script>
@endsection
