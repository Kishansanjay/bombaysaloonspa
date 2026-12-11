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


    <div class="">
        <div class="container-fluid">


            <div class="wrapper">

                <div class="container-fluid">

                    <form id="BLOGFORM">
                        <input type="hidden" name="_token" value="GY1kUVvMWsjs3qJNT8bmrD0yt1Go7EVGl58lIRJH"> <input
                            type="hidden" name="_method" value="PUT">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class='card-box'>
                                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">Customer Info</h5>
                                    @if ($cdata)
                                        @php($df = $cdata)
                                            <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0"
                                                data-page-size="15">
                                                <tr>
                                                    <td>Name</td>
                                                    <td>{{ $df->firstname }} {{ $df->lastname }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td>{{ $df->email }} </td>
                                                </tr>
                                                <tr>
                                                    <td> Mobile No</td>
                                                    <td>{{ $df->mobile }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Services</td>
                                                    <td>@method('PUT')
                                                        @csrf
                                                        @if (isset($rdata) && $rdata)
                                                            @foreach ($rdata as $rf)

                                                                @foreach (json_decode($rf->new_services, true) as $st)
                                                                    <?php
                                                                    $stname = \App\Helper\Helper::getServicesName($st);
                                                                    if (count($stname) > 0) { ?>
                                                                    <?php echo $stname[0]->title; ?>

                                                                    <?php }
                                                                    ?>
                                                                    <br>
                                                                @endforeach
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        <select id="store" name="store" class="" autocomplete="country"
                                                            tabindex="-1" aria-hidden="true" style="width: 100%">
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
                                            {{-- @foreach ($cdata as $df)
                                        @endforeach --}}
                                        @else
                                            <tr>
                                                <td colspan="4">
                                                    <div class="text-muted">
                                                        No customer data found
                                                        {{ $contactNo ? " with contact no. {$contactNo}" : '' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    </div>

                                </div>
                                <div class="col-lg-9" style='background:#fff;'>
                                    <h4>
                                        Concern Form List
                                    </h4>
                                    <div class="table-responsive">
                                        <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0"
                                            data-page-size="15">
                                            <thead class="thead">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Description</th>
                                                    <th>Answer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                @if ($data->count())
                                                    @foreach ($data as $dt)
                                                        <tr>
                                                            <td width="2%" class="text-center">{{ $i }}</td>
                                                            <td width="5%" class="text-center">{{ $dt->check_label }}</td>
                                                            <td width="5%" class="text-center">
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
                                                        <td colspan="4">
                                                            <div class="text-muted text-center">No consent form data available
                                                                for the date {{ $dataDate }} and contact no.
                                                                {{ $contactNo }}</span>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr class="active">
                                                    <td colspan="9">
                                                        <div class="text-right">
                                                            <ul
                                                                class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0">
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div> <!-- end .table-responsive-->

                                    @if (isset($dt->phone))
                                        <a href="{{ route('admin.printConsentForm', ['waxing', Carbon\Carbon::parse($dataDate)->format('Y-m-d'), $dt->phone ?? '-']) }}"
                                            class="btn-link btn-success btn-float" target="_blank">
                                            <i class="fa fa-print text"></i>
                                        </a>
                                    @endif
                                    <ul class="pagination pagination-rounded justify-content-end my-2">

                                    </ul>

                                </div> <!-- end card-body-->
                            </div>
                    </div>
                </div>
                </form>
                <br>

                <!--  <div class="col-6">
                                        <p>Taken Services </p>
                                        @if (isset($twallet))
                                                        @foreach ($twallet as $td)
                                                       
                                                            @foreach (json_decode($td->service, true) as $ts)
                                                                <?php
                                                                $stname = \App\Helper\Helper::getServicesName($ts);
                                                                if (count($stname) > 0) { ?>
                                                                            <?php echo $stname[0]->title; ?>
                                                              
                                                                <?php }
                                                                ?>
                                                                <br>
                                                            @endforeach
                                                        @endforeach
                                                    @endif
                                    </div> -->
                <div class="col-12">
                    <div class="card">

                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->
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
