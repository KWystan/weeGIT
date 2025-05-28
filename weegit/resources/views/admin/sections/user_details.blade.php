@extends('admin.admin_sidebar')

@section('content')
    <a href="{{ url('/admin/users') }}" class="fas fa-arrow-left mr-2"> back</a>
    <h1>User Details</h1>
    <p><strong>UserID:</strong> {{ $user->UserID }}</p>
    <p><strong>Password:</strong> {{ $user->Password }}</p>
    <p><strong>Contact:</strong> {{ $user->ContactNumber }}</p>
    <p><strong>User Type:</strong> {{ $user->UserType }}</p>
    <p><strong>Full Name:</strong> {{ $user->FirstName }} {{ $user->LastName }}</p>
    <p><strong>Email:</strong> {{ $user->Email }}</p>
    <p><strong>Contact Number:</strong> {{ $user->ContactNumber }}</p>
    <p><strong>Created Date:</strong> {{ $user->CreatedAt }}</p>

    <h1>User Transactions</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Item ID</th>
                <th>Item Status</th>
                <th>ClaimID</th>
                <th>Claim Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($claims as $claim)
                <tr>
                    <td>{{ $claim->item->ItemID }}</td>
                    <td>{{ $claim->item->Status }}</td>
                    <td>{{ $claim->ClaimID }}</td>
                    <td>{{ $claim->ClaimStatus }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <form method="POST" action="{{ route('admin.users.delete', ['user' => $user->UserID]) }}" class="form">
        @csrf
        @method('DELETE')
            <button type="submit">Delete User</button>
    </form>
    <form action="{{ route('admin.users.toggleType', $user->UserID) }}" method="POST">
        @csrf
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            {{ $user->UserType === 'admin' ? 'Demote to User' : 'Promote to Admin' }}
        </button>
    </form>
@endsection