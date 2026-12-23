<table class="table table-centered table-hover table-bordered mb-0">
    <thead class="thead">
        <tr>
            <th>#</th>
            <th>NAME</th>
            <th>MOBILE</th>
            <th>EMAIL</th>
            <th>SERVICES</th>
            <th>REQUESTED STYLIST</th>
            <th>STORE</th>
            <th>SCHEDULE PLAN TIME</th>
            <th>RESERVATION TIME</th>
            <th>TYPE</th>
            <th>Comment</th>
            <th>Res. From</th>
            <th>Status</th>
            <th>Form Details</th>
            <th>Mail</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; ?>
        @if (isset($data) && count($data) > 0)
            @foreach ($data as $dt)
                <?php
                if ($dt->st_type == 'Confirm') {
                    $tr = 'bg-soft-success';
                } elseif ($dt->st_type == 'Change') {
                    $tr = 'bg-soft-secondary';
                } elseif ($dt->st_type == 'Cancel') {
                    $tr = 'bg-soft-danger';
                } else {
                    $tr = '';
                }
                ?>
                <tr class="{{ $tr }}">
                    <td width="5%" class="text-center">{{ $i }}</td>
                    <td width="10%">{{ $dt->name . ' ' . $dt->l_name }}</td>
                    <td width="5%" class="text-center">{{ $dt->phone_number }}</td>
                    <td width="10%" class="text-center">{{ $dt->email }}</td>
                    <td width="30%" class="text-center">
                        @if ($dt->new_services == null || $dt->new_services == '')
                            {{ $dt->services }}
                        @else
                            @php
                                $serviceIds = json_decode($dt->new_services, true);
                                $serviceTitles = [];
                                if (is_array($serviceIds)) {
                                    foreach ($serviceIds as $st) {
                                        $stname = \App\Helper\Helper::getServicesName($st);
                                        if (count($stname) > 0) {
                                            $serviceTitles[] = $stname[0]->title;
                                        }
                                    }
                                }
                            @endphp
                            {{ implode(', ', $serviceTitles) }}
                        @endif
                    </td>
                    <td width="5%" class="text-center">{{ $dt->stylist }}</td>
                    <td width="5%" class="text-center">
                        {{ optional(\App\Helper\Helper::getStoreName($dt->store))->store_no }}
                    </td>
                    <td width="10%" class="text-center">
                        {{ date('d-m-Y', strtotime($dt->res_date1)) . ' ' . $dt->res_time }}
                    </td>
                    <td width="10%" class="text-center">
                        {{ date('d-m-Y h:i A', strtotime($dt->created_at)) }}
                    </td>
                    <td width="5%" class="text-center">{{ $dt->user_type }}</td>
                    <td width="10%" class="text-center">
                        @php
                            $commentWords = $dt->c_comment ? explode(' ', trim($dt->c_comment)) : [];
                        @endphp
                        @if (count($commentWords) > 4)
                            <p class="readm mb-0">
                                {{ implode(' ', array_slice($commentWords, 0, 4)) }} ...
                                <a href="javascript:void(0);" class="text-primary" style="cursor: pointer;">Show More</a>
                            </p>
                            <p class="readc mb-0" style="display: none;">
                                {{ $dt->c_comment }}
                                <a href="javascript:void(0);" class="text-primary" style="cursor: pointer;">Show Less</a>
                            </p>
                        @else
                            <p class="mb-0">{{ $dt->c_comment }}</p>
                        @endif
                    </td>
                    <td width="5%" class="text-center">{{ $dt->res_from }}</td>
                    <td width="5%" class="text-center">
                        @if ($dt->st_type == 'Confirm')
                            <span class="badge bg-soft-success text-success">Confirm</span>
                        @elseif ($dt->st_type == 'Change')
                            <span class="badge bg-soft-info text-info">Change</span>
                        @elseif ($dt->st_type == 'Cancel')
                            <span class="badge bg-soft-danger text-danger">Cancel</span>
                        @else
                            <span class="badge bg-soft-warning text-warning">Pending</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($dt->userID == '')
                            <a href="{{ route('consern.edit', ["M{$dt->phone_number}", $dt->res_date]) }}"
                                class="action-icon btn btn-icons EditButton" title="Form Details">
                                <i class="mdi mdi-square-edit-outline mr-0"></i>
                            </a>
                        @else
                            <a href="{{ route('consern.edit', [$dt->userID, $dt->res_date]) }}"
                                class="action-icon btn btn-icons EditButton" title="Form Details">
                                <i class="mdi mdi-square-edit-outline mr-0"></i>
                            </a>
                        @endif
                    </td>
                    <td width="5%" class="text-center">
                        @if ($dt->status == 0)
                            <button type="button" class="btn btn-sm btn-info waves-effect waves-light AppEdit"
                                link="{{ route('appointment.edit', [$dt->id]) }}">Mail</button>
                        @endif
                    </td>
                </tr>
                <?php $i++; ?>
            @endforeach
        @else
            <tr>
                <td colspan="15" class="text-center text-muted py-4">No appointments found.</td>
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
    $(".AppEdit").on('click', function(e) {
        var url = $(this).attr('link');

        $.get(url, {
            '_token': '{{ csrf_token() }}'
        }, function(data) {
            $("#app-modal").html(data);
            $("#CustomId").click();
            setTimeout(function() {
                $("#type").focus();
            }, 400);
        }).fail(function() {
            $.NotificationApp.send("Error !", "Failed to load mail form. Please try again.", "top-right",
                "#3b98b5", "error");
        });
    });

    $(".readm").on('click', function() {
        $(this).closest('td').find('.readc').show();
        $(this).hide();
    });

    $(".readc").on('click', function() {
        $(this).closest('td').find('.readm').show();
        $(this).hide();
    });

    /////////////////////////////////////// Delete Form ///////////////////////////////////////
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
                        window.location.href = '{{ route('appointment.index') }}';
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
                $.NotificationApp.send("Error !", "Something went wrong. Please try again.",
                    "top-right", "#3b98b5", "error");
            }
        });
    });
</script>
