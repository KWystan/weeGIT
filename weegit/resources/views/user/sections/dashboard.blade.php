
@extends('user.user_sidebar')

@section('content')
    <!-- Search Bar -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#123841] mb-4">Found Items</h1>
        <form action="{{ route('user.dashboard') }}" method="GET" class="relative w-1/3">
            <input
                type="text"
                id="search"
                name="search"
                placeholder="Search weeGIT..."
                autocomplete="off"
                class="w-full pl-4 pr-10 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#2F5D8A]"
            />
            <button type="submit" class="absolute right-3 top-2 text-[#2F5D8A]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    </div>

    <!-- Cards Section -->
    <section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 cards">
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
    </section>

    <script>
        const search = document.getElementById('search');
        const cardsSection = document.querySelector('.cards');

        async function fetchClaims() {
            try {
                const res = await fetch(`/user/claims/search?keyword=${encodeURIComponent(search.value)}`);
                if (!res.ok) throw new Error('Network response was not ok');
                const html = await res.text();
                cardsSection.innerHTML = html;
            } catch (error) {
                console.error('Fetch error:', error);
                cardsSection.innerHTML = '<p class="text-red-500 col-span-full">Error loading results.</p>';
            }
        }

        search.addEventListener('input', () => {
            if (search.value.length > 0) {
                fetchClaims();
            } else {
                location.reload();
            }
        });
    </script>
@endsection