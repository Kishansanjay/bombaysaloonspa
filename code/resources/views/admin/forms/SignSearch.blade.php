<table class="table table-centered table-bordered table-hover mb-0">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>CHECKIN DATE</th>
            <th>NAME</th>
            <th>ZIPCODE</th>
            <th>MOBILE</th>
            <th>APPT</th>
            <th>SERVICES</th>
            <th>KNOWN US FROM</th>
            <th>REQUESTED STYLIST</th>
            <th>SERVICE STYLIST</th>
            <th>STORE</th>
            <th>STATUS</th>
            <th>ACTION</th>
            <th>PRINT</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @if (isset($data))
            @foreach ($data as $dt)
                <tr>
                    <td width="2%" class="text-center">{{ $i }}</td>
                    <td width="5%" class="text-center">
                        {{ $dt->res_date1 ? date('d-m-Y', strtotime($dt->res_date1)) . ' ' . $dt->res_time : $dt->res_time }}
                    </td>
                    <td width="10%" class="text-center">{{ trim($dt->name . ' ' . $dt->l_name) }}</td>
                    <td width="5%" class="text-center">{{ $dt->zipcode }}</td>
                    <td width="5%" class="text-center">{{ $dt->phone_number }}</td>
                    <td width="2%" class="text-center"></td>
                    <td width="15%" class="text-center">
                        @if ($dt->new_services == null || $dt->new_services == '')
                            {{ $dt->services }}
                        @else
                            @foreach ((json_decode($dt->new_services, true) ?? []) as $st)
                                @php
                                    $stname = \App\Helper\Helper::getServicesName($st);
                                @endphp
                                @if (count($stname) > 0)
                                    <span class="badge badge-light mr-1 mb-1">{{ $stname[0]->title }}</span>
                                @endif
                            @endforeach
                        @endif
                    </td>
                    <td width="5%" class="text-center">{{ $dt->howknow }}</td>
                    <td width="5%" class="text-center">{{ $dt->stylist }}</td>
                    <td width="5%" class="text-center"></td>
                    <td width="3%" class="text-center"></td>
                    <td width="3%" class="text-center">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status" id="status{{ $dt->id }}"
                                value="{{ $dt->id }}" @if ($dt->status == 1) checked @endif>
                            <label class="custom-control-label" for="status{{ $dt->id }}"></label>
                        </div>
                    </td>
                    <td width="5%" class="text-center text-nowrap">
                        <a href="{{ route('signin.edit', [$dt->id]) }}" class="action-icon btn btn-icons EditButton"
                            title="Edit">
                            <i class="mdi mdi-square-edit-outline mr-0"></i>
                        </a>

                        <form class="DELETEFORM" style="display:inline-block;">
                            @method('DELETE')
                            @csrf
                            <input type="hidden" name="url" value="{{ URL::route('signin.destroy', $dt->id) }}">
                            <button type="submit" class="action-icon btn btn-icons" title="Delete">
                                <i class="mdi mdi-delete mr-0"></i>
                            </button>
                        </form>
                    </td>
                    <td width="2%" class="text-center">
                        <a href="{{ route('signinPrint', [$dt->id]) }}" target="_blank"
                            class="btn btn-sm btn-info waves-effect waves-light" title="Print">
                            <i class="mdi mdi-printer"></i>
                        </a>
                    </td>
                </tr>
                @php $i++; @endphp
            @endforeach
        @endif
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $data->links() }}
</div>

<script>
    $(document).off('submit', '.DELETEFORM').on('submit', '.DELETEFORM', function(e) {
        if (e.isDefaultPrevented()) {
            return;
        }
        e.preventDefault();
        if (!confirm('Are you sure you want to delete?')) {
            return false;
        }
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var url = $form.find("input[name=url]").val();
        $btn.prop('disabled', true);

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
                        window.location.href = '{{ route('signin.index') }}';
                    }, 1000);
                } else {
                    $btn.prop('disabled', false);
                    if (data['statusCode'] == '101') {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                    } else if (data['statusCode'] == '102') {
                        $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                    } else {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                    }
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong! Please try again.';
                $.NotificationApp.send("Error !", msg, "top-right", "#3b98b5", "error");
            }
        });
    });
</script>
