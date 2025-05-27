@extends('admin.admin_sidebar')

@section('content')
    <a href="{{ url('/admin/dashboard')}}" class="fas fa-arrow-left mr-2"> back</a>
    <h1>Registered Users</h1>
    <table border="1">
        <thead>
            <tr>
                <th>UserID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->UserID }}</td>
                    <td>{{ $user->FirstName }} {{ $user->LastName }}</td>
                    <td>{{ $user->Email }}</td>
                    <td>
                    <a href="{{ route('admin.users.show', ['id' => $user->UserID]) }}">
                        <button>Details</button>
                    </a>                        
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection