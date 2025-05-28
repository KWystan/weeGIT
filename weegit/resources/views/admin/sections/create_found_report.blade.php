@extends('admin.admin_sidebar')

@section('content')
<div class="p-6 bg-white rounded shadow w-full">
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/reports')}}" class="mr-3 flex-shrink-0" title="Back">
             <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Found Report</h1>
    </div>

    <form method="POST" action="{{ route('admin.reports.submit') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="found_by" class="block text-[#0F9E99] font-medium">Found By</label>
                <input type="text" name="found_by" id="found_by" placeholder="Full Name"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>

            <div>
                <label for="item_type" class="block text-[#0F9E99] font-medium">Item Type</label>
                <input type="text" name="item_type" id="item_type" placeholder="Item type"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>

            <div>
                <label for="item_name" class="block text-[#0F9E99] font-medium">Item Name</label>
                <input type="text" name="item_name" id="item_name" placeholder="Item name"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>

            <div>
                <label for="area_found" class="block text-[#0F9E99] font-medium">Area Found</label>
                <input type="text" name="area_found" id="area_found" placeholder="Location found"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>

            <div>
                <label class="block text-[#0F9E99] font-medium">Add Images</label>
                <div class="flex space-x-4">
                    <label class="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                        <input type="file" name="images[]" class="hidden" accept="image/*">
                        <svg class="w-10 h-10 text-[#0F9E99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </label>
                    <label class="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                        <input type="file" name="images[]" class="hidden" accept="image/*">
                        <svg class="w-10 h-10 text-[#0F9E99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </label>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="date_found" class="block text-[#0F9E99] font-medium">Date Found</label>
                <input type="date" name="date_found" id="date_found"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>

            <div>
                <label for="description" class="block text-[#0F9E99] font-medium">Description</label>
                <textarea name="description" id="description" rows="4" placeholder="Enter description..."
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black"></textarea>
            </div>

            <div>
                <label for="contact_no" class="block text-[#0F9E99] font-medium">Contact No</label>
                <input type="text" name="contact_no" id="contact_no" placeholder="Contact number"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9E99] text-black">
            </div>
        </div>

        <div class="md:col-span-2 flex justify-end">
            <button style="background-color: #0F9E99;" type="submit"
                class="!bg-[#0F9E99] hover:bg-[#0d8c89] text-white font-medium px-6 py-2 rounded transition">
                Submit Report
            </button>
        </div>
    </form>
</div>
@endsection
