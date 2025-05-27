@extends('admin.admin_sidebar')

@section('content')
    <a href=" {{ route('admin.reports') }} ">Back</a>
    <h1>Claim Request</h1>
    <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
    <p><strong>Item Type:</strong> {{ $item->Type }}</p>
    <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
    <p><strong>Found By:</strong> {{ $item->FounderName }}</p>
    <p><strong>Date Found:</strong> {{ $item->Date }}</p>
    <p><strong>Description:</strong> {{ $item->Description }}</p>
    <p><strong>Area Found:</strong> {{ $item->Location }}</p>
    <p><strong>Contact Number:</strong> {{ $founder ? $founder->ContactNumber : 'N/A or you can go at ADMIN\'s Office' }}</p>
    <p><strong>Status:</strong> {{ $item->Status }}</p><br>

    <p><strong>Item Image: </strong></p><br>
    <img src="{{ $item->Image1 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">
    <img src="{{ $item->Image2 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">


    <form method="post" action="{{ route('admin.claims.form', ['id' => $item->ItemID]) }}">
    @csrf
        <button type="submit">Request Claim</button>
    </form>

@endsection