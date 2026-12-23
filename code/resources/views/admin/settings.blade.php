@extends('admin.layout.app')

@section('content')
    @php
        $user = (isset($data) && count($data) > 0) ? $data[0] : Auth::user();
    @endphp

    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Password &amp; Security</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Update your administrator username and account password.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('Dashboard') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body p-4">

                            <div id="Errors" class="alert alert-danger d-none mb-3" role="alert"></div>

                            <form id="SETTINGSFORM" class="needs-validation" novalidate>
                                @csrf
                                <input type="hidden" name="login_id" id="login_id" value="{{ $user ? $user->id : '' }}">

                                <div class="account-section-title">Account Credentials</div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="username" class="col-form-label font-weight-medium">
                                            Username <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="username" id="username" class="form-control"
                                            placeholder="Enter username"
                                            value="{{ $user ? $user->username : '' }}" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="old_pass" class="col-form-label font-weight-medium">
                                            Old Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" name="old_pass" id="old_pass" class="form-control"
                                                placeholder="Enter current password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-light border toggle-pass" type="button" data-target="#old_pass" aria-label="Toggle password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="new_pass" class="col-form-label font-weight-medium">
                                            New Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" name="new_pass" id="new_pass" class="form-control"
                                                placeholder="Enter new password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-light border toggle-pass" type="button" data-target="#new_pass" aria-label="Toggle password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="cnew_pass" class="col-form-label font-weight-medium">
                                            Confirm New Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" name="cnew_pass" id="cnew_pass" class="form-control"
                                                placeholder="Confirm new password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-light border toggle-pass" type="button" data-target="#cnew_pass" aria-label="Toggle password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end align-items-center pt-3 mt-2 border-top" style="gap: 10px;">
                                    <button type="button" onclick="window.location.href='{{ route('Dashboard') }}'"
                                        class="btn btn-light border waves-effect">
                                        Cancel
                                    </button>
                                    <button type="submit" id="btn_save1"
                                        class="btn btn-primary waves-effect waves-light px-4">
                                        <i class="fe-lock mr-1"></i>
                                        {{ $user ? 'Update Password' : 'Save' }}
                                    </button>
                                    <button type="button" disabled style="display: none;" id="btn_save2"
                                        class="btn btn-primary waves-effect waves-light px-4">
                                        <i class="fa fa-spinner fa-spin mr-1"></i> Saving...
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scriptsection')
    <script>
        (function ($) {
            'use strict';

            $('.toggle-pass').on('click', function () {
                var target = $($(this).data('target'));
                var icon = $(this).find('i');
                if (target.attr('type') === 'password') {
                    target.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    target.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            function showError(msg) {
                $('#Errors').html(msg).removeClass('d-none');
            }

            function clearError() {
                $('#Errors').html('').addClass('d-none');
            }

            function resetButtons() {
                $('#btn_save1').show();
                $('#btn_save2').hide();
            }

            $('#SETTINGSFORM').on('submit', function (e) {
                e.preventDefault();
                clearError();

                if (this.checkValidity() === false) {
                    $(this).addClass('was-validated');
                    return;
                }

                if ($('#new_pass').val() !== $('#cnew_pass').val()) {
                    showError('New password and confirm password do not match.');
                    return;
                }

                $('#btn_save1').hide();
                $('#btn_save2').show();

                $.ajax({
                    url: '{{ route('admin.changePass') }}',
                    type: 'POST',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        if (data && data.status) {
                            $.NotificationApp.send('Success!', data.message, 'top-right', '#3b98b5', 'success');
                            setTimeout(function () {
                                location.reload();
                            }, 900);
                        } else if (data && data.statusCode == '103') {
                            showError(data.message);
                            resetButtons();
                        } else {
                            var msg = (data && data.message) ? data.message : 'Unable to update settings.';
                            if (Array.isArray(msg)) {
                                msg = msg.join('<br>');
                            }
                            $.NotificationApp.send('Warning!', msg, 'top-right', '#3b98b5', 'warning');
                            resetButtons();
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.status === 419)
                            ? 'Session expired. Please refresh the page and try again.'
                            : 'Internal Server Error. Please try again.';
                        $.NotificationApp.send('Error!', msg, 'top-right', '#3b98b5', 'error');
                        resetButtons();
                    }
                });
            });
        })(window.jQuery);
    </script>
@endsection
