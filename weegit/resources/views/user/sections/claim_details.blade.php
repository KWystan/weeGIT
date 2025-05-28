@extends('user.user_sidebar')

@section('content')
<div class="flex items-center mb-4 mt-2">
    <a href="{{ url('admin/dashboard') }}" class="mr-3 flex-shrink-0" title="Back">
        <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
    </a>
    <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Claim Request</h1>
</div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
        <p><span class="font-semibold">Item ID:</span> {{ $item->ItemID }}</p>
        <p><span class="font-semibold">Item Type:</span> {{ $item->Type }}</p>
        <p><span class="font-semibold">Item Name:</span> {{ $item->ItemName }}</p>
        <p><span class="font-semibold">Date Found:</span> {{ $item->Date }}</p>
        <p class="md:col-span-2"><span class="font-semibold">Description:</span> {{ $item->Description }}</p>
        <p><span class="font-semibold">Area Found:</span> {{ $item->Location }}</p>
        <p><span class="font-semibold">Status:</span> {{ $claim->ClaimStatus }}</p>
        <p class="md:col-span-2"><span class="font-semibold">Proof of Ownership:</span> {{ $claim->Message }}</p>
    </div>

    <form action="{{ route('user.claims.delete', $claim->ClaimID) }}" method="POST" class="mb-6 form">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg">
            Delete Claim
        </button>
    </form>

    <div>
        <p class="font-semibold mb-2">Item Images:</p>
        <div class="flex gap-4 flex-wrap">
            <img src="{{ $item->Image1 }}" alt="Image 1" class="w-72 h-auto border border-gray-300 rounded shadow">
            <img src="{{ $item->Image2 }}" alt="Image 2" class="w-72 h-auto border border-gray-300 rounded shadow">
        </div>
    </div>
</div>
@endsection
