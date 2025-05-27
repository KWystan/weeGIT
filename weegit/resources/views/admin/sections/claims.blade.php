@extends('admin.admin_sidebar')

@section('content')
    <a href="{{ url('/admin/dashboard') }}" class="fas fa-arrow-left  mr-2"> back</a>
    <h1>Claim Requests</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ClaimID</th>
                <th>Claimed By</th>
                <th>ItemID</th>
                <th>Action</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($claims as $claim)
                <tr>
                    <td>{{ $claim->ClaimID }}</td>
                    <td>{{ $claim->UserID }}</td>
                    <td>{{ $claim->ItemID }}</td>
                    <td>
                        <a href="{{ route('admin.claims.show', ['id' => $claim->ClaimID]) }}">
                            <button>Details</button>
                        </a>
                    </td>
                    <td>{{ $claim->ClaimStatus }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection