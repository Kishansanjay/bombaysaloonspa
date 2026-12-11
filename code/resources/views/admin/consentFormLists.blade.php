@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">
            <h3 class="text-center">Consent Forms</h3>
            <table class="table table-centered table-bordered">
                <thead>
                    <tr>
                        {{-- <th>Id</th> --}}
                        <th>Contact No.</th>
                        <th>Date</th>
                        <th>Registered App User Info</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($consentData->count() > 0)
                        @foreach ($consentData as $row)
                            {{-- create flag as user registered if user data found --}}
                            @php($userRegistered = $row->id ? true : false)
                            <tr>
                                {{-- <td class="text-center">{{ $row->concern_form_id }}</td> --}}
                                <td class="text-center">{{ $row->phone ? $row->phone : '-' }}</td>
                                <td class="text-center">{{ Carbon\Carbon::parse($row->created_at)->format('d M, Y') }}</td>
                                <td>
                                    @if ($userRegistered)
                                        {{ $row->firstname }}
                                        {{ $row->lastname }}
                                        <br> {{ $row->mobile.($row->email ? ' | '.$row->email : '')}}
                                    @else
                                        <div class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('consern.edit', [$userRegistered ? $row->id : "M{$row->phone}", $row->created_at]) }}">View Consent Form</a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center">No consent data recorded yet</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <div class="mx-auto">
                {{ $consentData->links() }}
                <p>
                    Displaying {{ $consentData->count() }} of {{ $consentData->total() }} form(s).
                </p>
            </div>
            

        </div>
    </div>
@endsection


@section('scriptsection')
@endsection