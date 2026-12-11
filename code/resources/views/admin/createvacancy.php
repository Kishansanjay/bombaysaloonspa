@extends('admin.layout.app')
@section('content')
    <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Create Vacancy</h4>

                                <form class="needs-validation" novalidate>
                                    <div class="form-group position-relative mb-3">
                                        <label for="validationTooltip01">Role</label>
                                        <input type="text" class="form-control" id="Role" placeholder="Enter Role" name="Role"  required>
                                        <div class="invalid-tooltip">
                                            Please enter Role.
                                        </div>
                                    </div>
                                    <div class="form-group position-relative mb-3">
                                        <label for="validationTooltip02">Function</label>
                                        <input type="text" class="form-control" id="Function" placeholder="Enter Function" name="Function" required>
                                        <div class="invalid-tooltip">
                                            Please enter Function.
                                        </div>
                                    </div>
                                    <div class="form-group position-relative mb-3">
                                        <label for="validationTooltip03">Job Type</label>
                                        <input type="text" class="form-control" id="JobType" placeholder="Enter Job Type" name="JobType" required>
                                        <div class="invalid-tooltip">
                                            Please provide Jopb Type.
                                        </div>
                                    </div>
                                    <div class="form-group position-relative mb-3">
                                        <label for="validationTooltip04">Location</label>
                                        <input type="text" class="form-control" id="Location" placeholder="Enter Location" name="Location" required>
                                        <div class="invalid-tooltip">
                                            Please provide a Location.
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </form>
                                
                            </div> <!-- end card-body-->
                        </div>
@endsection
@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{asset('/panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
@endsection
@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{asset('/panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
    <!-- Plugin js-->
    <script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
    <!-- Validation init js-->
    <script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
@endsection  