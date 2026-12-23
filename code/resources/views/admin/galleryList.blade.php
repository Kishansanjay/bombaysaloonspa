@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Gallery</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Manage gallery photo collections organized by service category.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('gallery.create') }}" id="ModalButtonId" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Gallery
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
                                        <th class="text-center">#</th>
                                        <th>Main Category</th>
                                        <th>Image</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @if(isset($data) && count($data) > 0)
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="5%" class="text-center">{{ $i }}</td>
                                                <td width="15%" class="text-center">{{ optional(\App\Helper\Helper::getMainCategoryName($dt->category))->title }}</td>
                                                <td width="55%" class="text-center">
                                                    <?php $pimg = json_decode($dt->image, true); ?>
                                                    @if(is_array($pimg))
                                                        @foreach($pimg as $image)
                                                            <img alt="gallery-img" height="70" title="gallery-img" src="{{ asset('uploads/gallery') }}/{{ $image }}" class="rounded m-1" loading="lazy" />
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td width="10%" class="text-center text-nowrap">
                                                    <a href="{{ route('gallery.edit', [$dt->id]) }}" class="action-icon btn btn-icons EditButton" title="Edit">
                                                        <i class="mdi mdi-square-edit-outline mr-0"></i>
                                                    </a>
                                                    <form class="DELETEFORM d-inline-block">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{ URL::route('gallery.destroy', $dt->id) }}">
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
                                            <td colspan="4" class="text-center text-muted py-4">No gallery items found.</td>
                                        </tr>
                                    @endif
                                    </tbody>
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
                location.href = '{{ route('gallery.create') }}';
                delete keys[78];
                delete keys[18];
            }
        }).keyup(function(e) {
            delete keys[e.which];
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
                            window.location.href = '{{ route('gallery.index') }}';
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
                    $.NotificationApp.send("Error !", "Unable to delete gallery item. Please try again.", "top-right", "#3b98b5", "error");
                }
            });
        });
    </script>
@endsection
