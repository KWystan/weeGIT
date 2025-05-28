@extends('admin.admin_sidebar')

@section('content')
<div class="p-6 bg-white rounded shadow w-full">
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/reports')}}" class="mr-3 flex-shrink-0" title="Back">
             <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Found Report</h1>
    </div>

    <div class="space-y-4 text-gray-800">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <p><strong class="text-[#0F9E99]">Item ID:</strong> {{ $item->ItemID }}</p>
            <p><strong class="text-[#0F9E99]">Item Type:</strong> {{ $item->Type }}</p>
            <p><strong class="text-[#0F9E99]">Item Name:</strong> {{ $item->ItemName }}</p>
            <p><strong class="text-[#0F9E99]">Found By:</strong> {{ $item->FounderName }}</p>
            <p><strong class="text-[#0F9E99]">Date Found:</strong> {{ $item->Date }}</p>
            <p><strong class="text-[#0F9E99]">Area Found:</strong> {{ $item->Location }}</p>
            <p class="md:col-span-2"><strong class="text-[#0F9E99]">Description:</strong> {{ $item->Description }}</p>
            <p><strong class="text-[#0F9E99]">Status:</strong> {{ $item->Status }}</p>
        </div>

        <div>
            <h3 class="text-lg font-medium text-[#0F9E99] mb-2">Item Images</h3>
            <div class="flex gap-4 flex-wrap">
                @if ($item->Image1)
                    <img src="{{ $item->Image1 }}" alt="Image 1"
                        class="w-40 h-40 object-cover border border-gray-300 rounded-md">
                @endif
                @if ($item->Image2)
                    <img src="{{ $item->Image2 }}" alt="Image 2"
                        class="w-40 h-40 object-cover border border-gray-300 rounded-md">
                @endif
            </div>
        </div>

        <form class="md:col-span-2 flex justify-end" method="POST" action="{{ route('admin.claims.form', ['id' => $item->ItemID]) }}" class="mt-6">
            @csrf
            <button style="background-color: #0F9E99;" type="submit"
                class="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200">
                Request Claim
            </button>
        </form>
    </div>
</div>
@endsection
