@extends('admin.layout.app')

@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-0">Consent Forms</h4>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-centered table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            {{-- <th>Id</th> --}}
                                            <th class="text-center">Contact No.</th>
                                            <th class="text-center">Date</th>
                                            <th>Registered App User Info</th>
                                            <th class="text-center">Actions</th>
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
                                                            <strong>{{ $row->firstname }} {{ $row->lastname }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $row->mobile.($row->email ? ' | '.$row->email : '') }}</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('consern.edit', [$userRegistered ? $row->id : "M{$row->phone}", $row->created_at]) }}" class="btn btn-sm btn-primary waves-effect waves-light">
                                                            <i class="mdi mdi-eye mr-1"></i> View Consent Form
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">No consent data recorded yet</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                                <p class="text-muted mb-0">
                                    Displaying {{ $consentData->count() }} of {{ $consentData->total() }} form(s).
                                </p>
                                <div>
                                    {{ $consentData->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection


@section('scriptsection')
@endsection