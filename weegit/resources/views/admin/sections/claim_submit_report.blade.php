@extends('admin.admin_sidebar')

@section('content')
<div class="p-6 bg-white rounded shadow w-full">
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/reports')}}" class="mr-3 flex-shrink-0" title="Back">
             <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Claim Request</h1>
    </div>

    <form method="POST" action="{{ route('admin.claims.submit', ['id' => $item->ItemID]) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf

        <div class="space-y-4">
            <div class="flex items-center">
                <label class="w-1/3 font-medium text-[#0F9E99]">Claim ID:</label>
                <p class="w-2/3 text-gray-800">Generating...</p>
            </div>
            <div class="flex items-center">
                <label class="w-1/3 font-medium text-[#0F9E99]">Item ID:</label>
                <p class="w-2/3 text-gray-800">{{ $item->ItemID }}</p>
            </div>
            <div class="flex items-center">
                <label class="w-1/3 font-medium text-[#0F9E99]">Date Requested:</label>
                <p class="w-2/3 text-gray-800">{{ $now->format('Y-m-d') }}</p>
            </div>
            <div class="flex items-center">
                <label class="w-1/3 font-medium text-[#0F9E99]">Time Requested:</label>
                <p class="w-2/3 text-gray-800">{{ $now->format('h:i A') }}</p>
            </div>
            <div class="flex items-center">
                <label class="w-1/3 font-medium text-[#0F9E99]">Claim Status:</label>
                <p class="w-2/3 text-green-600 font-semibold">In Process</p>
            </div>
            <div class="flex items-center">
                <label for="claimer_name" class="w-1/3 font-medium text-[#0F9E99]">Claimed By:</label>
                <input type="text" id="claimer_name" name="claimer_name" required
                    class="w-2/3 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-[#0F9E99] font-medium mb-2">Item Images</label>
                <div class="flex gap-4 flex-wrap">
                    @if ($item->Image1)
                        <img src="{{ $item->Image1 }}" alt="Item Image 1"
                            class="w-40 h-40 object-cover border border-gray-300 rounded-md">
                    @endif
                    @if ($item->Image2)
                        <img src="{{ $item->Image2 }}" alt="Item Image 2"
                            class="w-40 h-40 object-cover border border-gray-300 rounded-md">
                    @endif
                </div>
            </div>
        </div>

        <div class="md:col-span-2 flex justify-end mt-4">
            <button style="background-color: #0F9E99;" type="submit"
                class="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200">
                Submit Claim
            </button>
        </div>
    </form>
</div>
@endsection
