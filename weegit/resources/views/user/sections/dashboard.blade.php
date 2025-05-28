
@extends('user.user_sidebar')

@section('content')
        <h1 class="text-xl font-bold">Found Items</h1>
        <div style="margin: 20px 0;">
                <input type="text"  id="search" placeholder="Search weeGIT..." style="width: 100%; padding: 10px; border-radius: 20px; border: none;" />
            </div>
    <section class="cards">
        @foreach ($items as $item)
            <a href="{{ route('user.dashboard.display', ['id' => $item->ItemID]) }}" class="block">
    <div class="bg-white rounded-lg shadow-lg  transform hover:scale-105 hover:shadow-2xl transition-transform duration-300">
        <img src="{{$item->Image2}}" alt="" class="w-full h-48 object-cover">
        <div class="p-6 text-left">
            <div class="card-title">{{ $item->ItemName }}</div>
            <p class="text-gray-600 mt-2">{{ $item->Location }}</p>
        </div>
    </div>
</a>

        @endforeach      
    </section>

    <script>
    const search = document.getElementById('search');
    const cardsSection = document.querySelector('.cards');

    async function fetchClaims() {
        try {
            const res = await fetch(`/user/claims/search?keyword=${encodeURIComponent(search.value)}`);
            if (!res.ok) throw new Error('Network response was not ok');

            const html = await res.text(); // We're expecting HTML now
            cardsSection.innerHTML = html;
        } catch (error) {
            console.error('Fetch error:', error);
            cardsSection.innerHTML = '<p class="text-red-500">Error loading results.</p>';
        }
    }

    search.addEventListener('input', () => {    
        if (search.value.length > 0) {
            fetchClaims();
        } else {
            // Optional: reload original items if input is cleared
            location.reload();
        }
    });
</script>



@endsection

