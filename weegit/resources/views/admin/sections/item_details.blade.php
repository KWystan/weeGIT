@extends('admin.admin_sidebar')

@section('content')
     <div class="flex items-center mb-4 mt-2">
    <a href="{{url()->previous() }}" class="mr-3 flex-shrink-0" title="Back">
        <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
    </a>
    <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Item Details</h1>
</div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
        <p><span class="font-semibold">Item ID:</span> {{ $item->ItemID }}</p>
        <p><span class="font-semibold">Type:</span> {{ $item->Type }}</p>
        <p><span class="font-semibold">Item Name:</span> {{ $item->ItemName }}</p>
        <p><span class="font-semibold">Found By:</span> {{ $item->FounderName }}</p>
        <p><span class="font-semibold">Date:</span> {{ $item->Date }}</p>
        <p><span class="font-semibold">Description:</span> {{ $item->Description }}</p>
        <p><span class="font-semibold">Area Found:</span> {{ $item->Location }}</p>
        <p><span class="font-semibold">Contact Number:</span> {{ $user ? $user->ContactNumber : 'N/A' }}</p>
        <p class="md:col-span-2"><span class="font-semibold">Status:</span> {{ $item->Status }}</p>
    </div>

    <h2 class="text-lg font-semibold mb-2">Item Images</h2>
    <div class="flex gap-4 mb-6">
        <img src="{{ $item->Image1 }}" alt="Image 1" class="w-64 border rounded shadow-sm">
        <img src="{{ $item->Image2 }}" alt="Image 2" class="w-64 border rounded shadow-sm">
    </div>

    <div class="flex gap-4">
        <form method="POST" action="{{ route('admin.items.delete', ['item' => $item->ItemID]) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                Delete
            </button>
        </form>

        <form method="GET" action="{{ route('admin.items.claims', ['item' => $item->ItemID]) }}">
            @csrf
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                View Claim Requests
            </button>
        </form>
    </div>
</div>
@endsection
