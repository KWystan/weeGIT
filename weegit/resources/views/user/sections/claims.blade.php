@extends('user.user_sidebar')

@section('content')
<h1 class="text-xl font-bold mb-6">Claims</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach ($claims as $claim)
        @php
            $item = $items->firstWhere('ItemID', $claim->ItemID);
        @endphp

        @if ($item)
            <a href="{{ route('user.claims.details', ['id' => $claim->ClaimID]) }}" class="block">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden transition duration-300 transform hover:scale-[1.03] hover:shadow-xl">
                    <img src="{{ $item->Image2 }}" alt="Item Image" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold">{{ $item->ItemName }}</h2>
                        <p class="text-gray-500 text-sm mt-1">{{ $item->Location }}</p>
                    </div>
                </div>
            </a>
        @endif
    @endforeach
</div>

@endsection
