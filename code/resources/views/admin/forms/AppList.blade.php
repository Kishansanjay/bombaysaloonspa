<table class="table table-centered table-bordered mb-0">
    {{-- <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50"> --}}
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
            <th>mail</th>
            {{-- <th>Action</th> --}}
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; ?>
        @if (isset($data))
            @foreach ($data as $dt)
                <?php if ($dt->st_type == 'Confirm') {
                $tr = 'bg-soft-success';
                } elseif ($dt->st_type == 'Change') {
                $tr = 'bg-soft-secondary';
                } elseif ($dt->st_type == 'Cancel') {
                $tr = 'bg-soft-danger';
                } else {
                $tr = '';
                } ?>
                <tr class="<?php echo $tr; ?>">
                    <td width="5%" class="text-center">{{ $i }}</td>

                    <td width="10%">{{ $dt->name . ' ' . $dt->l_name }}</td>
                    <td width="5%" class="text-center">{{ $dt->phone_number }}</td>
                    <td width="10%" class="text-center">{{ $dt->email }}</td>
                    <td width="30%" class="text-center">
                        @if ($dt->new_services == null || $dt->new_services == '')
                            {{ $dt->services }}
                        @else
                            @foreach (json_decode($dt->new_services, true) as $st)
                                <?php
                                $stname = \App\Helper\Helper::getServicesName($st);
                                if (count($stname) > 0) {
                                echo $stname[0]->title . ' ,';
                                }
                                ?>

                            @endforeach
                        @endif
                    </td>
                    <td width="5%" class="text-center">
                        <!--   {{ \App\Helper\Helper::getStylistName($dt->stylist) }}-->
                        {{ $dt->stylist }}
                    </td>
                    <td width="5%" class="text-center">
                        {{ \App\Helper\Helper::getStoreName($dt->store)->store_no }}
                    </td>
                    <td width="10%" class="text-center"><?php echo date('d-m-Y',
                        strtotime($dt->res_date1)) . ' ' . $dt->res_time; ?></td>
                    <td width="10%" class="text-center"><?php echo date('d-m-Y h:i A',
                        strtotime($dt->created_at)); ?></td>
                    <td width="5%" class="text-center">{{ $dt->user_type }}</td>
                    <td width="10%" class="text-center" id="readc1">
                        <p class="readm">
                            <?php
                            $comment = explode(' ', $dt->c_comment);
                            foreach ($comment as $key => $value) {
                            if ($key != 4) {
                            echo $value . ' ';
                            } else {
                            ?> ....
                            <a style="color: blue; cursor: pointer;" class="">Show More</a>
                            <?php break;
                            }
                            }
                            ?>
                        </p>
                        <p class="readc" style="display: none;">
                            {{ $dt->c_comment }}
                            <a style="color: blue; cursor: pointer;" class="">Show Less</a>
                        </p>
                    </td>
                    {{-- <td width="5%" class="text-center"> --}}
                    {{-- <div class="custom-control custom-switch"> --}}
                    {{-- <input type="checkbox" class="custom-control-input status" id="status{{$dt->id}}" value="{{$dt->id}}" @if ($dt->status == 1) checked @endif> --}}
                    {{-- <label class="custom-control-label" for="status{{$dt->id}}"></label> --}}
                    {{-- </div> --}}
                    {{-- </td> --}}
                    <td width="5%" class="text-center">{{ $dt->res_from }}</td>
                    <td width="5%" class="text-center">
                        @if ($dt->st_type == 'Confirm')
                            <span class="badge bg-soft-success text-success">Confirm</span>
                        @elseif($dt->st_type=="Change")
                            <span class="badge bg-soft-info text-success">Change</span>
                        @elseif($dt->st_type=="Cancel")
                            <span class="badge bg-soft-danger text-success">Cancel</span>
                        @else
                            <span class="badge bg-soft-danger text-danger">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if ($dt->userID == '')
                            <a href="{{ route('consern.edit', ["M{$dt->phone_number}", $dt->res_date]) }}"
                                class="action-icon btn btn-icons EditButton">
                                <i class="mdi mdi-square-edit-outline mr-0"></i>
                            </a>
                        @else
                            {{-- <a href="{{ route('consern.edit', [$dt->userID, $dt->res_date, $dt->id]) }}"
                                class="action-icon btn btn-icons EditButton"> 
                                <i class="mdi mdi-square-edit-outline mr-0"></i> 
                            </a> --}}
                            <a href="{{ route('consern.edit', [$dt->userID, $dt->res_date]) }}"
                                class="action-icon btn btn-icons EditButton">
                                <i class="mdi mdi-square-edit-outline mr-0"></i>
                            </a>
                        @endif

                    </td>
                    <td width="5%" class="text-center">
                        @if ($dt->status == 0)
                            <button type="button" class="btn btn-info waves-effect waves-light AppEdit"
                                link="{{ route('appointment.edit', [$dt->id]) }}">Mail</button>
                        @endif
                    </td>

                    <!--<td width="5%" class="text-center">
                <form class="DELETEFORM" style="display:inline-block;">
                    @method('DELETE')
                    @csrf
                    <input type="hidden" name="url" value="{{ URL::route('appointment.destroy', $dt->id) }}">
                    <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                </form>
            </td> -->
                </tr>
                <?php $i++; ?>
            @endforeach
        @endif
    </tbody>
</table>

<ul class="pagination pagination-rounded justify-content-end my-2">
    {{ $data->links() }}
</ul>


<script>
    $(".AppEdit").click(function(e) {
        var url = ($(this).attr('link'));

        $.get(url, {
            '_token': '{{ csrf_token() }}'
        }, function(data) {
            $("#app-modal").html(data);
            $("#CustomId").click();
            setTimeout(function(e) {
                $("#name").focus();
            }, 1000);
        });
    });

    $(".readm").on('click', function(e) {
        $(this).closest('tr').find('.readc').show();
        $(this).hide();
    });

    $(".readc").on('click', function(e) {
        $(this).closest('tr').find('.readm').show();
        $(this).hide();
    });

    /////////////////////////////////////// Delete Form ///////////////////////////////////////
    $(".DELETEFORM").on('submit', (function(e) {
        //console.log(e);
        if (e.isDefaultPrevented()) {} else {
            if (!confirm('Are sure you want to delete ?')) {
                return false;
            }
            var url = $(this).find("input[name=url]").val();
            e.preventDefault();
            $.ajax({
                url: url, // Url to which the request is send
                type: "POST", // Type of request to be send, called as method
                data: new FormData(
                    this
                ), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                contentType: false, // The content type used when sending data to the server.
                cache: false, // To unable request pages to be cached
                processData: false, // To send DOMDocument or non processed data file it is set to false
                success: function(data) // A function to be called if request succeeds
                {
                    if (data['status']) {
                        $.NotificationApp.send("Congratulation !", data.message, "top-right",
                            "#3b98b5", "success");
                        setTimeout(function(e) {
                            window.location.href = '{{ route('appointment.index') }}';
                        }, 1000);
                    } else {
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
                }
            });
        }
    }));

</script>
