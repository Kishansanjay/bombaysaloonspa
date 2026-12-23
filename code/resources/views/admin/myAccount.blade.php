@extends('admin.layout.app')

@section('content')
    @php
        $user = (isset($data) && count($data) > 0) ? $data[0] : Auth::user();
        $avatarUrl = ($user && !empty($user->image))
            ? asset('uploads/user/' . $user->image)
            : asset('panel/assets/images/profile-pic.jpg');
    @endphp

    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">My Account</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Manage your administrator profile, contact information, and loyalty point settings.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('Dashboard') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <form id="SETTINGSFORM" class="needs-validation" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="login_id" id="login_id" value="{{ $user ? $user->id : '' }}">

                <div class="row">
                    <!-- Left Column: Avatar & Profile Summary -->
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                                <div class="profile-avatar-wrap">
                                    <img id="avatarPreview" src="{{ $avatarUrl }}"
                                        alt="{{ $user ? $user->name : 'Admin' }}" class="profile-avatar-img" loading="lazy">
                                </div>

                                <h5 class="mb-1 font-weight-bold">{{ $user ? $user->name : 'Administrator' }}</h5>
                                <p class="text-muted mb-2" style="font-size: 13px;">{{ $user ? $user->email : '' }}</p>

                                <div class="mb-4">
                                    <span class="profile-role-badge">
                                        <i class="fe-shield"></i>
                                        {{ $user && !empty($user->role) ? $user->role : 'Admin' }}
                                    </span>
                                </div>

                                <div class="text-left mt-auto pt-3 border-top">
                                    <label class="font-weight-semibold mb-2 d-block" style="font-size: 13px;">
                                        Profile Photo
                                    </label>
                                    <label for="profileImageInput" class="profile-upload-trigger mb-1">
                                        <i class="fe-upload-cloud"></i>
                                        <span id="uploadFileName">Choose JPEG or PNG image</span>
                                    </label>
                                    <input type="file" id="profileImageInput" name="files"
                                        accept="image/png,image/jpeg" class="d-none">
                                    <small class="text-muted d-block">Accepted formats: JPG, JPEG, PNG.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Account & Loyalty Settings Form -->
                    <div class="col-lg-8 mb-4">
                        <div class="card h-100">
                            <div class="card-body p-4">

                                <div id="Errors" class="alert alert-danger d-none mb-3" role="alert"></div>

                                <div class="account-section-title">Personal Information</div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name" class="col-form-label font-weight-medium">
                                            Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Enter full name"
                                            value="{{ $user ? $user->name : '' }}" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="email" class="col-form-label font-weight-medium">
                                            Email ID <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            placeholder="Enter email address"
                                            value="{{ $user ? $user->email : '' }}" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="mobile" class="col-form-label font-weight-medium">Mobile</label>
                                        <input type="text" name="mobile" id="mobile" class="form-control"
                                            placeholder="Enter mobile number"
                                            value="{{ $user ? $user->mobile : '' }}">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="role" class="col-form-label font-weight-medium">Role</label>
                                        <input type="text" name="role" id="role" class="form-control bg-light"
                                            value="{{ $user ? $user->role : '' }}" readonly>
                                    </div>

                                    <div class="form-group col-12">
                                        <label for="address" class="col-form-label font-weight-medium">Address</label>
                                        <textarea name="address" id="address" rows="2" class="form-control"
                                            placeholder="Enter address">{{ $user ? $user->address : '' }}</textarea>
                                    </div>
                                </div>

                                <div class="account-section-title mt-3">Loyalty &amp; Redemption Settings</div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="per_redeem" class="col-form-label font-weight-medium">
                                            Redeem Point to $ <small class="text-muted">(Per 100 Points)</small>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="text" name="per_redeem" id="per_redeem" class="form-control"
                                                placeholder="0.00"
                                                value="{{ $user ? $user->per_redeem : '' }}">
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="max_point" class="col-form-label font-weight-medium">
                                            Maximum Redeem Point <small class="text-muted">(Per Sign-in)</small>
                                        </label>
                                        <input type="text" name="max_point" id="max_point" class="form-control"
                                            placeholder="Enter max points"
                                            value="{{ $user ? $user->max_point : '' }}">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end align-items-center pt-3 mt-2 border-top" style="gap: 10px;">
                                    <button type="button" onclick="window.location.href='{{ route('Dashboard') }}'"
                                        class="btn btn-light border waves-effect">
                                        Cancel
                                    </button>
                                    <button type="submit" id="btn_save1"
                                        class="btn btn-primary waves-effect waves-light px-4">
                                        <i class="fe-save mr-1"></i>
                                        {{ $user ? 'Update Profile' : 'Save' }}
                                    </button>
                                    <button type="button" disabled style="display: none;" id="btn_save2"
                                        class="btn btn-primary waves-effect waves-light px-4">
                                        <i class="fa fa-spinner fa-spin mr-1"></i> Saving...
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection

@section('scriptsection')
    <script>
        (function ($) {
            'use strict';

            function showFormError(msg) {
                $('#Errors').html(msg).removeClass('d-none');
            }

            function clearFormError() {
                $('#Errors').html('').addClass('d-none');
            }

            function resetSubmitButtons() {
                $('#btn_save1').show();
                $('#btn_save2').hide();
            }

            // Live avatar preview & client-side file type validation
            $('#profileImageInput').on('change', function () {
                clearFormError();
                var file = this.files && this.files[0];
                if (!file) {
                    $('#uploadFileName').text('Choose JPEG or PNG image');
                    return;
                }

                if (file.type !== 'image/jpeg' && file.type !== 'image/png') {
                    showFormError('Please select a valid JPEG or PNG image.');
                    this.value = '';
                    $('#uploadFileName').text('Choose JPEG or PNG image');
                    return;
                }

                $('#uploadFileName').text(file.name);
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#avatarPreview').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            });

            // Profile update AJAX submission
            $('#SETTINGSFORM').on('submit', function (e) {
                e.preventDefault();
                clearFormError();

                if (this.checkValidity() === false) {
                    $(this).addClass('was-validated');
                    return;
                }

                $('#btn_save1').hide();
                $('#btn_save2').show();

                $.ajax({
                    url: '{{ route('admin.profileUp') }}',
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
                            showFormError(data.message);
                            resetSubmitButtons();
                        } else {
                            var errMsg = (data && data.message) ? data.message : 'Unable to update profile.';
                            if (Array.isArray(errMsg)) {
                                errMsg = errMsg.join('<br>');
                            }
                            $.NotificationApp.send('Warning!', errMsg, 'top-right', '#3b98b5', 'warning');
                            resetSubmitButtons();
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.status === 419)
                            ? 'Session expired. Please refresh the page and try again.'
                            : 'Internal Server Error. Please try again.';
                        $.NotificationApp.send('Error!', msg, 'top-right', '#3b98b5', 'error');
                        resetSubmitButtons();
                    }
                });
            });
        })(window.jQuery);
    </script>
@endsection
