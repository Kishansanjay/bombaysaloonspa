@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Vacancies</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Create and manage open job vacancies shown on the career page.
                    </p>
                </div>
            </div>

            <!-- Create Vacancy Form -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="header-title mb-3">Create Vacancy</h5>

                            <form name="CreateVacancyfdfd" id="CreateVacancyForm" class="needs-validation" method="post" novalidate>
                                @csrf
                                <div class="form-row align-items-end">
                                    <div class="form-group col-md-4">
                                        <label for="txtRole">Role <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtRole" placeholder="Role" name="Role" required>
                                        <div class="invalid-feedback">
                                            Please enter role.
                                        </div>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="txtFunction">Function</label>
                                        <input type="text" class="form-control" id="txtFunction" placeholder="Function" name="Function">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="txtJobType">Job Type</label>
                                        <input type="text" class="form-control" id="txtJobType" placeholder="Job Type" name="JobType">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="txtLocation">Location</label>
                                        <input type="text" class="form-control" id="txtLocation" placeholder="Location" name="Location">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block waves-effect waves-light" id="btnSaveVacancy">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vacancy List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="header-title mb-3">Vacancy List</h5>

                            <div class="table-responsive">
                                <table id="demo-foo-filtering" class="table table-bordered table-hover toggle-circle mb-0" data-page-size="50">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Role</th>
                                            <th class="text-center">Function</th>
                                            <th class="text-center">Job Type</th>
                                            <th class="text-center">Location</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data) && count($data) > 0)
                                            @foreach ($data as $dt)
                                                <tr>
                                                    <td width="5%" class="text-center">{{ $dt->Id }}</td>
                                                    <td width="25%" class="text-center">{{ $dt->Role }}</td>
                                                    <td width="20%" class="text-center">{{ $dt->Function }}</td>
                                                    <td width="20%" class="text-center">{{ $dt->JobType }}</td>
                                                    <td width="20%" class="text-center">{{ $dt->Location }}</td>
                                                    <td width="10%" class="text-center text-nowrap">
                                                        <form class="DELETEFORM d-inline-block">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url" value="{{ URL::route('Vacancy.DeleteVacancy', $dt->Id) }}">
                                                            <button type="submit" class="action-icon btn btn-icons" title="Delete">
                                                                <i class="mdi mdi-delete mr-0"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">No vacancies found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr class="active">
                                            <td colspan="6">
                                                <div class="text-right">
                                                    <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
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

        </div> <!-- end container -->
    </div>
@endsection

@section('stylesheetsection')
@endsection

@section('scriptsection')
    <script>
        $("#CreateVacancyForm").on('submit', function(e) {
            e.preventDefault();
            var form = this;
            $(form).addClass('was-validated');
            if (form.checkValidity() === false) {
                e.stopPropagation();
                return false;
            }

            var $btn = $("#btnSaveVacancy");
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Saving...');

            $.ajax({
                url: '{{ route('Vacancy.CreateVacancy') }}',
                type: 'POST',
                data: new FormData(form),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message || "Vacancy added successfully!",
                            "top-right", "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('appointment.Vacancy') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message || "Please check required fields.",
                                "top-right", "#3b98b5", "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message || "Failed to create vacancy.",
                                "top-right", "#3b98b5", "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message || "Something went wrong.",
                                "top-right", "#3b98b5", "warning");
                        }
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalHtml);
                    var errMsg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Something went wrong. Please try again.';
                    $.NotificationApp.send("Error !", errMsg, "top-right", "#3b98b5", "error");
                }
            });
        });

        $(".DELETEFORM").on('submit', function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete ?')) {
                return false;
            }
            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var originalHtml = $btn.html();
            var url = $form.find("input[name=url]").val();
            $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin mr-0"></i>');

            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message || "Record Deleted Successfully",
                            "top-right", "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('appointment.Vacancy') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html(originalHtml);
                    $.NotificationApp.send("Error !", "Unable to delete vacancy. Please try again.",
                        "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
