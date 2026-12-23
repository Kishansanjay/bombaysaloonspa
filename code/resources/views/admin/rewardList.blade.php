@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Reward Points</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Configure service loyalty points, redemption values, and offer codes.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <button id="TestId" type="button" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Reward Point
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="row align-items-center">
                                    <div class="col-12 form-inline">
                                        <div class="form-group mr-2 mb-2 mb-sm-0">
                                            <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                                <option value="">Show all</option>
                                            </select>
                                        </div>
                                        <div class="form-group mb-0">
                                            <input id="demo-foo-search" type="text" placeholder="Search"
                                                class="form-control form-control-sm" autocomplete="on">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="demo-foo-filtering" class="table table-centered table-hover table-bordered toggle-circle mb-0"
                                    data-page-size="30">
                                    <thead class="thead">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Services</th>
                                            <th class="text-center">Point</th>
                                            <th class="text-center">Value</th>
                                            <th class="text-center">Valid From</th>
                                            <th class="text-center">Valid To</th>
                                            <th class="text-center">Offer Code</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @if (isset($data) && count($data) > 0)
                                            @foreach ($data as $dt)
                                                <tr>
                                                    <td width="3%" class="text-center">{{ $i }}</td>
                                                    <td width="20%" class="text-center">
                                                        <?php
                                                        $stitle = \App\Helper\Helper::getServicesName($dt->service);
                                                        if (count($stitle) > 0) {
                                                            echo $stitle[0]->title;
                                                        }
                                                        ?>
                                                    </td>
                                                    <td width="10%" class="text-center">{{ $dt->point . ' Point' }}</td>
                                                    <td width="10%" class="text-center">{{ $dt->value }}</td>
                                                    <td width="10%" class="text-center">{{ $dt->ValidFrom }}</td>
                                                    <td width="10%" class="text-center">{{ $dt->ValidTo }}</td>
                                                    <td width="10%" class="text-center">{{ $dt->OfferCode }}</td>
                                                    <td width="8%" class="text-center text-nowrap">
                                                        <button type="button" class="action-icon btn btn-icons rewardEdit"
                                                            link="{{ route('reward.edit', [$dt->id]) }}" title="Edit">
                                                            <i class="mdi mdi-square-edit-outline mr-0"></i>
                                                        </button>
                                                        <form class="DELETEFORM d-inline-block">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="url"
                                                                value="{{ URL::route('reward.destroy', $dt->id) }}">
                                                            <button type="submit" class="action-icon btn btn-icons" title="Delete">
                                                                <i class="mdi mdi-delete mr-0"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">No reward points found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr class="active">
                                            <td colspan="8">
                                                <div class="text-right">
                                                    <ul
                                                        class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0">
                                                    </ul>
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

    <!-- Reward Modal -->
    <a href="#test-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein"
        data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="test-modal" class="modal-demo">

    </div>

@endsection
@section('stylesheetsection')
    <!-- Plugins css-->
    <link href="{{ asset('panel/assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/summernote/summernote-bs4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Footable css -->
    <link href="{{ asset('panel/assets/libs/footable/footable.core.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
    <!-- Summernote js -->
    <script src="{{ asset('panel/assets/libs/summernote/summernote-bs4.min.js') }}"></script>
    <!-- Select2 js-->
    <script src="{{ asset('panel/assets/libs/select2/select2.min.js') }}"></script>
    <!-- Dropzone file uploads-->
    <script src="{{ asset('panel/assets/libs/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('/panel/assets/libs/dropify/dropify.min.js') }}"></script>

    <script src="{{ asset('panel/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Footable js -->
    <script src="{{ asset('panel/assets/libs/footable/footable.all.min.js') }}"></script>
    <!-- Init js -->
    <script src="{{ asset('panel/assets/js/pages/add-product.init.js') }}"></script>
    <script src="{{ asset('panel/assets/js/pages/foo-tables.init.js') }}"></script>
    <script src="{{ asset('/panel/assets/js/pages/form-fileuploads.init.js') }}"></script>
    <!-- Plugin js-->
    <script src="{{ asset('/panel/assets/libs/parsleyjs/parsley.min.js') }}"></script>
    <!-- Validation init js-->
    <script src="{{ asset('/panel/assets/js/pages/form-validation.init.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/custombox/custombox.min.js') }}"></script>
    <script>
        var keys = {};
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                $("#TestId").click();
                delete keys[78];
            }
        }).keyup(function(e) {
            delete keys[e.which];
        });

        $("#TestId").click(function() {
            $.get('{{ route('reward.create') }}', function(data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function() {
                    $("#name").focus();
                }, 1000);
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to load form.", "top-right", "#3b98b5", "error");
            });
        });

        $(".rewardEdit").click(function() {
            var url = $(this).attr('link');
            $.get(url, {
                '_token': '{{ csrf_token() }}'
            }, function(data) {
                $("#test-modal").html(data);
                $("#CustomId").click();
                setTimeout(function() {
                    $("#name").focus();
                }, 1000);
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to load reward details.", "top-right", "#3b98b5", "error");
            });
        });

        $(".DELETEFORM").on('submit', function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete ?')) {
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
                success: function(data) {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('reward.index') }}';
                        }, 1000);
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (data['statusCode'] == '101') {
                            $.NotificationApp.send("Warning !", data.message, "top-right",
                                "#3b98b5", "warning");
                        } else if (data['statusCode'] == '102') {
                            $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5",
                                "error");
                        } else {
                            $.NotificationApp.send("Warning !", data.message, "top-right",
                                "#3b98b5", "warning");
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html(originalHtml);
                    $.NotificationApp.send("Error !", "Unable to delete reward point. Please try again.",
                        "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
