<table class="table table-centered table-hover table-bordered mb-0">
    <thead class="thead">
        <tr>
            <th class="text-center">#</th>
            <th class="text-center">Image</th>
            <th class="text-center">Main Category</th>
            <th>Title</th>
            <th class="text-center">Date</th>
            <th class="text-center">Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; ?>
        @if (isset($data) && count($data) > 0)
            @foreach ($data as $dt)
                <tr>
                    <td width="5%" class="text-center">{{ $i }}</td>
                    <td width="10%" class="text-center">
                        <img src="{{ asset('uploads/blog') }}/{{ $dt->blog_photo }}" alt="{{ $dt->blog_title }}"
                            height="70" title="{{ $dt->blog_title }}" class="rounded" loading="lazy" />
                    </td>
                    <td width="15%" class="text-center">
                        {{ optional(\App\Helper\Helper::getMainCategoryName($dt->blog_cat))->title }}
                    </td>
                    <td width="25%">{{ $dt->blog_title }}</td>
                    <td width="10%" class="text-center">{{ $dt->blog_date }}</td>
                    <td width="5%" class="text-center">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status" id="status{{ $dt->id }}"
                                value="{{ $dt->id }}" @if ($dt->status == 1) checked @endif>
                            <label class="custom-control-label" for="status{{ $dt->id }}"></label>
                        </div>
                    </td>
                    <td width="10%" class="text-center text-nowrap">
                        <a href="{{ route('blog.edit', [$dt->id]) }}" class="action-icon btn btn-icons EditButton"
                            title="Edit">
                            <i class="mdi mdi-square-edit-outline mr-0"></i>
                        </a>
                        <form class="DELETEFORM d-inline-block">
                            @method('DELETE')
                            @csrf
                            <input type="hidden" name="url" value="{{ URL::route('blog.destroy', $dt->id) }}">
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
                <td colspan="7" class="text-center text-muted py-4">No blog posts found.</td>
            </tr>
        @endif
    </tbody>
</table>

@if (isset($data) && method_exists($data, 'links'))
    <ul class="pagination pagination-rounded justify-content-end my-2">
        {{ $data->links() }}
    </ul>
@endif

<script>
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
                    $.NotificationApp.send("Congratulation !", data.message, "top-right",
                        "#3b98b5", "success");
                    setTimeout(function() {
                        window.location.href = '{{ route('blog.index') }}';
                    }, 1000);
                } else {
                    $btn.prop('disabled', false).html(originalHtml);
                    if (data['statusCode'] == '101') {
                        $.NotificationApp.send("Warning !", data.message, "top-right",
                            "#3b98b5", "warning");
                    } else if (data['statusCode'] == '102') {
                        $.NotificationApp.send("Error !", data.message, "top-right",
                            "#3b98b5", "error");
                    } else {
                        $.NotificationApp.send("Warning !", data.message, "top-right",
                            "#3b98b5", "warning");
                    }
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(originalHtml);
                $.NotificationApp.send("Error !", "Unable to delete blog post. Please try again.",
                    "top-right", "#3b98b5", "error");
            }
        });
    });
</script>
