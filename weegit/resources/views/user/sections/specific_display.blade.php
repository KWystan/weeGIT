@extends('user.user_sidebar')

@section('content')
<div class="flex items-center mb-4 mt-2">
    <a href="{{ url('/user/dashboard') }}" class="mr-3 flex-shrink-0" title="Back">
        <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
    </a>
    <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Found Item Details</h1>
</div>

<section>
    <form action="{{ route('user.claims.submit', ['id' => $item->ItemID]) }}" method="post" class="form">
        @csrf
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Image on the left -->
            <div class="md:w-1/2">
                <img src="{{ $item->Image2 }}" alt="Item Image" class="w-full h-auto object-cover border rounded">
            </div>

            <!-- Details on the right -->
            <div class="md:w-1/2 p-4 border rounded shadow">
                <div class="card-title text-xl font-semibold">{{ $item->ItemName }}</div>
                <p class="text-gray-600 mt-2">Location: {{ $item->Location }}</p>
                <p class="text-gray-600 mt-2">Description: {{ $item->Description }}</p>
                <p class="text-gray-600 mt-2">Found By (User ID): {{ $item->UserID }}</p>
                <p class="text-gray-600 mt-2">Date Found: {{ $item->Date }}</p>

                <label for="message" class="block mt-4 font-medium">Proof of Ownership:</label>
                <textarea name="message" required class="border border-gray-300 rounded w-full p-2 mt-1" placeholder="Enter description or details to prove ownership..."></textarea>

            <button style="background-color: #0F9E99;" type="submit"
                class="bg-[#0F9E99] hover:bg-[#127e7d] text-white font-medium px-6 py-2 rounded transition duration-200">
                Send Claim Request
            </button>

            </div>
        </div>
    </form>
</section>
@endsection
