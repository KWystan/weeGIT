@extends('admin.admin_sidebar')

@section('content')
    <a href="{{ url()->previous() }}" class="fas fa-arrow-left  mr-2"> back</a>
    <h1>Item Details</h1>
    <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
    <p><strong>Type:</strong> {{ $item->Type }}</p>
    <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
    <p><strong>Found By:</strong> {{ $item->FounderName }}</p>
    <p><strong>Date:</strong> {{ $item->Date }}</p>
    <p><strong>Description:</strong> {{ $item->Description }}</p>
    <p><strong>Area Found:</strong> {{ $item->Location }}</p>
    <p><strong>Contact Number:</strong> {{ $user ? $user->ContactNumber : 'N/A' }}</p>
    <p><strong>Status:</strong> {{ $item->Status }}</p><br>

    <p><strong>Item Image: </strong></p><br>
    <img src="{{ $item->Image1 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">
    <img src="{{ $item->Image2 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">


    <form method="post" action="{{ route('admin.items.delete', ['item' => $item->ItemID]) }}" class="form">
    @csrf
        @method('delete')
        <input type="submit" value="delete" >
    </form>
    <form method="get" action="{{ route('admin.items.claims', ['item' => $item->ItemID]) }}">
        @csrf
        <input type="submit" value="View Claim Requests">
    </form>
@endsection