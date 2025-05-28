@extends('user.user_sidebar')

@section('content')
<a href="{{ url('/user/claims')}}" class="fas fa-arrow-left  mr-2"> back</a>
    <h1>Claim Request</h1>
    <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
    <p><strong>Item Type:</strong> {{ $item->Type }}</p>
    <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
    <p><strong>Date Found:</strong> {{ $item->Date }}</p>
    <p><strong>Description:</strong> {{ $item->Description }}</p>
    <p><strong>Area Found:</strong> {{ $item->Location }}</p>
    <p><strong>Status:</strong> {{ $claim->ClaimStatus }}</p>
    <p><strong>Proof of Ownership:</strong> {{ $claim->Message }}</p><br>
    <form action="{{ route('user.claims.delete', $claim->ClaimID) }}" method="POST" class="form">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Delete Claim</button>
    </form>

    <p><strong>Item Image: </strong></p><br>
    <img src="{{ $item->Image1 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">
    <img src="{{ $item->Image2 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">

@endsection