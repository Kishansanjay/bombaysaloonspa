@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Coupons</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Create and manage discount coupon codes, validity dates, and usage limits.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('coupon.create') }}" id="ModalButtonId" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Coupon
                    </a>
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
                                        <th class="text-center">Sr No</th>
                                        <th>Coupon Name</th>
                                        <th class="text-center">Coupon Code</th>
                                        <th class="text-center">Coupon On</th>
                                        <th class="text-center">Per/Fix Amt</th>
                                        <th class="text-center">Start Date</th>
                                        <th class="text-center">End Date</th>
                                        <th class="text-center">Use</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @if(isset($data) && count($data) > 0)
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="5%" class="text-center">{{ $i }}</td>
                                                <td width="15%" class="text-center">{{ $dt->coupon_name }}</td>
                                                <td width="8%" class="text-center">{{ $dt->coupon_code }}</td>
                                                <td width="8%" class="text-center">{{ $dt->coupon_on }}</td>
                                                <td width="10%" class="text-center">{{ $dt->discount }}</td>
                                                <td width="10%" class="text-center">{{ $dt->sdate }}</td>
                                                <td width="10%" class="text-center">{{ $dt->edate }}</td>
                                                <td width="5%" class="text-center">{{ $dt->use_code }}</td>
                                                <td width="5%" class="text-center">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input status" id="status{{ $dt->id }}" value="{{ $dt->id }}" @if($dt->status == 1) checked @endif>
                                                        <label class="custom-control-label" for="status{{ $dt->id }}"></label>
                                                    </div>
                                                </td>
                                                <td width="10%" class="text-center text-nowrap">
                                                    <a href="{{ route('coupon.edit', [$dt->id]) }}" class="action-icon btn btn-icons EditButton" title="Edit">
                                                        <i class="mdi mdi-square-edit-outline mr-0"></i>
                                                    </a>
                                                    <form class="DELETEFORM d-inline-block">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{ URL::route('coupon.destroy', $dt->id) }}">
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
                                            <td colspan="10" class="text-center text-muted py-4">No coupons found.</td>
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
@endsection

@section('stylesheetsection')
@endsection

@section('scriptsection')
    <script>
        var keys = {};
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                location.href = '{{ route('coupon.create') }}';
                delete keys[78];
                delete keys[18];
            }
        }).keyup(function(e) {
            delete keys[e.which];
        });

        $(".status").on('change', function() {
            $.post('{{ route('admin.couponstatus') }}', {
                id: $(this).val(),
                _token: '{{ csrf_token() }}'
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to update status.", "top-right", "#3b98b5", "error");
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
                            window.location.href = '{{ route('coupon.index') }}';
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
                    $.NotificationApp.send("Error !", "Unable to delete coupon. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
