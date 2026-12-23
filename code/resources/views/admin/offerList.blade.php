@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Offers</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Manage promotional offers, banners, dates, and active status.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <button id="userId" type="button" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Offer
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-centered table-hover table-bordered mb-0">
                                    <thead class="thead">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Offer Image</th>
                                        <th>Offer Name</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @if(isset($data) && count($data) > 0)
                                        @foreach($data as $dt)
                                            <tr>
                                                <td class="text-center" width="2%">{{ $i }}</td>
                                                <td class="text-center" width="10%">
                                                    <img src="{{ asset('uploads/offer') }}/{{ $dt->image }}" alt="offer-img" height="70" title="{{ $dt->offer_name }}" class="rounded" loading="lazy" />
                                                </td>
                                                <td class="text-center" width="15%">{{ $dt->offer_name }}</td>
                                                <td class="text-center" width="10%">{{ $dt->sdate }}</td>
                                                <td width="5%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{ $dt->id }}" value="{{ $dt->id }}" @if($dt->status == 1) checked @endif>
                                                        <label class="custom-control-label" for="status{{ $dt->id }}"></label>
                                                    </div>
                                                </td>
                                                <td width="8%" class="text-center text-nowrap">
                                                    <button type="button" class="action-icon btn btn-icons offersEdit" link="{{ route('offers.edit', [$dt->id]) }}" title="Edit">
                                                        <i class="mdi mdi-square-edit-outline mr-0"></i>
                                                    </button>
                                                    <form class="DELETEFORM d-inline-block">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{ URL::route('offers.destroy', $dt->id) }}">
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
                                            <td colspan="6" class="text-center text-muted py-4">No offers found.</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>

                            @if(isset($data) && method_exists($data, 'links'))
                                <ul class="pagination pagination-rounded justify-content-end my-2">
                                    {{ $data->links() }}
                                </ul>
                            @endif
                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->

    <!-- Offer Modal -->
    <a href="#user-modal" id="CustomId" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a" style="display: none"></a>
    <div id="user-modal" class="modal-demo">

    </div>
@endsection

@section('stylesheetsection')
    <!-- Plugins css -->
    <link href="{{ asset('/panel/assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/panel/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection

@section('scriptsection')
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
    <script>
        var keys = {};
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                $("#userId").click();
                delete keys[78];
            }
        }).keyup(function(e) {
            delete keys[e.which];
        });

        $(".status").on('change', function() {
            $.post('{{ route('offers.status') }}', {
                id: $(this).val(),
                _token: '{{ csrf_token() }}'
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to update status.", "top-right", "#3b98b5", "error");
            });
        });

        $("#userId").click(function() {
            $.get('{{ route('offers.create') }}', function(data) {
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function() {
                    $("#name").focus();
                }, 1000);
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to load form.", "top-right", "#3b98b5", "error");
            });
        });

        $(".offersEdit").click(function() {
            var url = $(this).attr('link');
            $.get(url, { '_token': '{{ csrf_token() }}' }, function(data) {
                $("#user-modal").html(data);
                $("#CustomId").click();
                setTimeout(function() {
                    $("#name").focus();
                }, 1000);
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to load offer details.", "top-right", "#3b98b5", "error");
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
                        $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                        setTimeout(function() {
                            window.location.href = '{{ route('offers.index') }}';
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
                    $.NotificationApp.send("Error !", "Unable to delete offer. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
