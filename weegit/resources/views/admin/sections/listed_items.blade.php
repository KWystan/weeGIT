@extends('admin.admin_sidebar')

@section('content')
    <h1>Listed Items</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ItemID</th>
                <th>Item Category</th>
                <th>Item Type</th>
                <th>Date Posted</th>
                <th>Action</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->ItemID }}</td>
                    <td>{{ $item->Category }}</td>
                    <td>{{ $item->Type }}</td>
                    <td>{{ $item->Date }}</td>
                    <td>
                        <a href="{{ route('admin.items.show', ['id' => $item->ItemID]) }}"><button>Details</button></a>
                    </td>
                    <td>{{ $item->Status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection