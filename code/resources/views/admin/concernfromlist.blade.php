@extends('admin.layout.app')

@section('stylesheetsection')
    <style>
        .btn-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 75px;
            right: 40px;
            /* background-color: #0C9;
                color: #FFF; */
            border-radius: 50px;
            text-align: center;
            box-shadow: 2px 2px 3px #999;
            text-decoration: none;
        }

        .btn-float .text {
            margin-top: 22px;
            font-size: 20px;
        }

    </style>
@endsection

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Concern Form List</h4>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('admin.consentFormLists') }}" class="btn btn-light border waves-effect">
                        <i class="fe-arrow-left mr-1"></i> Back to Consent Forms
                    </a>
                </div>
            </div>

            <form id="BLOGFORM">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">Customer Info</h5>
                                @if ($cdata)
                                    @php($df = $cdata)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm mb-0">
                                            <tr>
                                                <th class="bg-light" width="35%">Name</th>
                                                <td>{{ $df->firstname }} {{ $df->lastname }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Email</th>
                                                <td>{{ $df->email }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Mobile No</th>
                                                <td>{{ $df->mobile }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Services</th>
                                                <td>
                                                    @if (isset($rdata) && $rdata)
                                                        @foreach ($rdata as $rf)
                                                            @foreach ((json_decode($rf->new_services, true) ?? []) as $st)
                                                                <?php
                                                                $stname = \App\Helper\Helper::getServicesName($st);
                                                                if (count($stname) > 0) {
                                                                    echo $stname[0]->title;
                                                                }
                                                                ?>
                                                                <br>
                                                            @endforeach
                                                        @endforeach
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <select id="store" name="store" class="form-control" autocomplete="country" style="width: 100%">
                                                        <option selected value="">----- Select Store -----</option>
                                                        @if (isset($rdata))
                                                            @foreach ($rdata as $rf)
                                                                @foreach (\App\Helper\Helper::GetServiceConcerns($rf->id) as $st)
                                                                    <option value="{{ $st->u_id }}">
                                                                        {{ $st->service_id }}
                                                                    </option>
                                                                @endforeach
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-muted">
                                        No customer data found
                                        {{ $contactNo ? " with contact no. {$contactNo}" : '' }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="header-title mb-3">Consent Form Responses</h5>
                                <div class="table-responsive">
                                    <table id="demo-foo-filtering" class="table table-bordered table-hover toggle-circle mb-0" data-page-size="15">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Description</th>
                                                <th class="text-center">Answer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                            @if ($data->count())
                                                @foreach ($data as $dt)
                                                    <tr>
                                                        <td width="5%" class="text-center">{{ $i }}</td>
                                                        <td>{{ $dt->check_label }}</td>
                                                        <td width="15%" class="text-center">
                                                            <?php
                                                            $ans = $dt->check_value;
                                                            if ($ans == '0') {
                                                                echo 'No';
                                                            } elseif ($ans == '1') {
                                                                echo 'Yes';
                                                            } else {
                                                                echo $ans;
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="3">
                                                        <div class="text-muted text-center py-3">
                                                            No consent form data available
                                                            for the date {{ $dataDate }} and contact no.
                                                            {{ $contactNo }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                        <tfoot>
                                            <tr class="active">
                                                <td colspan="3">
                                                    <div class="text-right">
                                                        <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div> <!-- end .table-responsive-->

                                @if (isset($dt->phone))
                                    <a href="{{ route('admin.printConsentForm', ['waxing', Carbon\Carbon::parse($dataDate)->format('Y-m-d'), $dt->phone ?? '-']) }}"
                                        class="btn-link btn-success btn-float" target="_blank" title="Print Consent Form">
                                        <i class="fa fa-print text"></i>
                                    </a>
                                @endif
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                    </div>
                </div>
            </form>
        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->
@endsection
@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{ asset('/panel/assets/libs/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>
    <!-- Init js-->
    <script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
    <!-- Plugin js-->
    <script src="{{ asset('/panel/assets/libs/parsleyjs/parsley.min.js') }}"></script>
    <!-- Validation init js-->
    <script src="{{ asset('/panel/assets/js/pages/form-validation.init.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>

@endsection
