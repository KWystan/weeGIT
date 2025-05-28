@forelse ($items as $item)
    <a href="{{ route('user.dashboard.display', ['id' => $item->ItemID]) }}" class="block">
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-200">
            <img src="{{ $item->Image2 }}" alt="Image of {{ $item->ItemName }}" class="w-full h-44 object-cover">
            <div class="p-4">
                <h2 class="text-teal-700 font-semibold truncate">{{ $item->ItemName }}</h2>
                <p class="text-gray-600 text-sm mt-1 truncate">{{ $item->Location }}</p>
            </div>
        </div>
    </a>
@empty
    <p class="text-gray-500 col-span-full">No items found.</p>
@endforelse