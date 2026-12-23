<button type="button" class="close" onclick="Custombox.modal.close();">
    <span>&times;</span><span class="sr-only">Close</span>
</button>
@if (isset($data))
    <h4 class="custom-modal-title">Edit User Access</h4>
@else
    <h4 class="custom-modal-title">Add User Access</h4>
@endif
<form id="SUBMITFORM">
    <div class="custom-modal-text text-left">
        @csrf
        @if (isset($data))
            @method('PUT')
        @endif
        <input type="hidden" name="cid" id="cid" value="{{ $id }}">

        <div class="form-group mb-3">
            <label for="password" class="mb-1">Generate Password</label>
            <div class="input-group">
                <input type="text" name="password" id="password" class="form-control"
                    placeholder="Enter or generate password"
                    value="{{ count($cdata) > 0 ? $cdata[0]->pwd : '' }}">
                <div class="input-group-append">
                    <button type="button" name="pwdbtn" id="pwdbtn" class="btn btn-info"
                        onclick="generatepass(7);">
                        <i class="fe-refresh-cw mr-1"></i> Generate
                    </button>
                </div>
            </div>
            <small class="form-text text-danger">This password can be used to view customer's personal information.</small>
        </div>

        @php
            $chmenu = (count($cdata) > 0 && !empty($cdata[0]->modules)) ? (json_decode($cdata[0]->modules, true) ?? []) : [];
            $csmenu = (count($cdata) > 0 && !empty($cdata[0]->sub_modules)) ? (json_decode($cdata[0]->sub_modules, true) ?? []) : [];
        @endphp

        <div id="table" class="table-responsive">
            <table class="table table-bordered table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th class="text-center align-middle"><input type="checkbox" class="allcheck"></th>
                        <th class="align-middle">MAIN HEADER</th>
                        <th class="align-middle">SUB HEADER</th>
                        <th class="text-center">READ/ADD<br>
                            <input type="checkbox" class="allcheckread">
                        </th>
                        <th class="text-center">WRITE/UPDATE<br>
                            <input type="checkbox" class="allcheckwrite">
                        </th>
                        <th class="text-center">REMOVE/DELETE<br>
                            <input type="checkbox" class="allcheckremove">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menu as $mn)
                        @php
                            $addP = \App\DaxitHelper\helper::checkPr($id, 'p_read', $mn->id);
                            $updateP = \App\DaxitHelper\helper::checkPr($id, 'p_write', $mn->id);
                            $removeP = \App\DaxitHelper\helper::checkPr($id, 'p_remove', $mn->id);
                        @endphp
                        <tr>
                            <td class="text-center"><input type="checkbox" class="suball" name="hmenu[]" value="{{ $mn->id }}"
                                    {{ in_array($mn->id, $chmenu) ? 'checked' : '' }}></td>
                            <td><strong class="font-weight-bold">{{ strtoupper($mn->mname) }}</strong></td>
                            <td></td>
                            <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="addm" name="addm[]"
                                    value="{{ $mn->id }}" {{ $addP > 0 ? 'checked' : '' }}></td>
                            <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="updatem" name="updatem[]"
                                    value="{{ $mn->id }}" {{ $updateP > 0 ? 'checked' : '' }}></td>
                            <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="removem" name="removem[]"
                                    value="{{ $mn->id }}" {{ $removeP > 0 ? 'checked' : '' }}></td>
                        </tr>
                        @foreach (\App\DaxitHelper\helper::submenuList($mn->id) as $sub)
                            @php
                                $addP = \App\DaxitHelper\helper::checkPr($id, 'p_read', $sub->id);
                                $updateP = \App\DaxitHelper\helper::checkPr($id, 'p_write', $sub->id);
                                $removeP = \App\DaxitHelper\helper::checkPr($id, 'p_remove', $sub->id);
                            @endphp
                            <tr>
                                <td class="text-center"><input type="checkbox" class="suball" name="submenu[]"
                                        value="{{ $sub->id }}" {{ in_array($sub->id, $csmenu) ? 'checked' : '' }}></td>
                                <td></td>
                                <td>{{ strtoupper($sub->mname) }}</td>
                                <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="adds" name="addm[]"
                                        value="{{ $sub->id }}" {{ $addP > 0 ? 'checked' : '' }}></td>
                                <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="updates" name="updatem[]"
                                        value="{{ $sub->id }}" {{ $updateP > 0 ? 'checked' : '' }}></td>
                                <td class="text-center"><input type="checkbox" style="cursor: pointer;" class="removes" name="removem[]"
                                        value="{{ $sub->id }}" {{ $removeP > 0 ? 'checked' : '' }}></td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="custom-modal-footer">
        <div class="custom-modal-button text-right py-2">
            <button type="submit" class="btn btn-success waves-effect waves-light" id="btnsub1">Save</button>
            <button type="button" class="btn btn-success waves-effect waves-light" disabled style="display:none;"
                id="btnsub2">
                <i class="fa fa-spinner fa-spin mr-1"></i> Please Wait...
            </button>
            <button type="button" class="btn btn-danger waves-effect waves-light ml-2"
                onclick="Custombox.modal.close();">Cancel</button>
        </div>
    </div>
</form>

<script>
    $("#SUBMITFORM").on('submit', function(e) {
        if (e.isDefaultPrevented()) {
            return;
        }
        $("#btnsub1").hide();
        $("#btnsub2").show();
        e.preventDefault();
        $.ajax({
            url: @if (isset($data))
                '{{ URL::route('useraccess.update', $data->id) }}'
            @else
                '{{ URL::route('useraccess.store') }}'
            @endif,
            type: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            success: function(data) {
                if (data['status']) {
                    $.NotificationApp.send("Congratulation !", data.message, "top-right", "#3b98b5", "success");
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    if (data['statusCode'] == '101') {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                    } else if (data['statusCode'] == '102') {
                        $.NotificationApp.send("Error !", data.message, "top-right", "#3b98b5", "error");
                    } else {
                        $.NotificationApp.send("Warning !", data.message, "top-right", "#3b98b5", "warning");
                    }
                    $("#btnsub1").show();
                    $("#btnsub2").hide();
                }
            },
            error: function(xhr) {
                $("#btnsub1").show();
                $("#btnsub2").hide();
                var msg = (xhr.status == 500)
                    ? 'Internal Server Error'
                    : ((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong! Please try again.');
                $.NotificationApp.send("Error !", msg, "top-right", "#3b98b5", "error");
            }
        });
    });

    function generatepass(length) {
        var chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:?";
        var pass = "";
        for (var x = 0; x < length; x++) {
            var i = Math.floor(Math.random() * chars.length);
            pass += chars.charAt(i);
        }
        $("#password").val(pass);
    }

    $("#SUBMITFORM").on('click', '.toggle-password', function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });

    $("#SUBMITFORM").on('click', '.allcheck', function() {
        $(".suball").prop('checked', $(this).prop('checked'));
    });

    $("#SUBMITFORM").on('click', '.allcheckread,.allcheckwrite,.allcheckremove', function() {
        var isChecked = $(this).prop('checked');
        if ($(this).hasClass("allcheckread")) {
            $(".addm, .adds").prop('checked', isChecked);
        } else if ($(this).hasClass("allcheckwrite")) {
            $(".updatem, .updates").prop('checked', isChecked);
        } else if ($(this).hasClass("allcheckremove")) {
            $(".removem, .removes").prop('checked', isChecked);
        }
    });

    $("#SUBMITFORM").on('click', '.adds,.updates,.removes', function() {
        if (!$(this).closest('tr').find('.suball').prop('checked')) {
            $(this).prop('checked', false);
        }
    });

    $("#SUBMITFORM").on('click', '.suball', function() {
        var isChecked = $(this).prop('checked');
        $(this).closest('tr').find('.adds, .updates, .removes').prop('checked', isChecked);
    });
</script>
