@extends('user.user_sidebar')  

@section('content')
<div class="p-6 bg-white rounded shadow w-full">
    <h2 class="text-2xl font-semibold text-teal-700 mb-6 flex items-center">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        List an Item
    </h2>
    
    <form method="POST" action="{{ route('user.list.submit') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        
        <div class="space-y-4">
            <div>
                <label for="found_by" class="block text-teal-700 font-medium">Found By</label>
                <input type="text" name="found_by" id="found_by" placeholder="Fullname" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label for="item_type" class="block text-teal-700 font-medium">Item Type</label>
                <input type="text" name="item_type" id="item_type" placeholder="Item type" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label for="item_name" class="block text-teal-700 font-medium">Item Name</label>
                <input type="text" name="item_name" id="item_name" placeholder="Item name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label for="area_found" class="block text-teal-700 font-medium">Area Found</label>
                <input type="text" name="area_found" id="area_found" placeholder="Location found" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label class="block text-teal-700 font-medium">Add Images</label>
                <div class="flex space-x-4">
                    <label class="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                        <input type="file" name="images[]" class="hidden" accept="image/*">
                        <svg class="w-10 h-10 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </label>
                    <label class="w-32 h-32 flex items-center justify-center bg-gray-100 border rounded cursor-pointer hover:bg-gray-200">
                        <input type="file" name="images[]" class="hidden" accept="image/*">
                        <svg class="w-10 h-10 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </label>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="date_found" class="block text-teal-700 font-medium">Date Found</label>
                <input type="date" name="date_found" id="date_found" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label for="description" class="block text-teal-700 font-medium">Description</label>
                <textarea name="description" id="description" placeholder="Enter description..." rows="4" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
            </div>
            <div>
                <label for="contact_no" class="block text-teal-700 font-medium">Contact No</label>
                <input type="text" name="contact_no" id="contact_no" placeholder="Contact number" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label for="item_category" class="block text-teal-700 font-medium">Item Category</label>
                <select name="item_category" id="item_category" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">Category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Accessories">Accessories</option>
                </select>
            </div>
        </div>

        <div class="md:col-span-2 flex justify-end">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-black font-medium px-6 py-2 rounded">
                Submit Report
            </button>
        </div>
    </form>
</div>
@endsection
