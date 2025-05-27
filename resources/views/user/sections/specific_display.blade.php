
@extends('user.user_sidebar')

@section('content')
        <a href="{{ url()->previous() }}" class="fas fa-arrow-left  mr-2"> back</a>
        <h1 class="text-xl font-bold">Found Items</h1>
    <section>
    
    <div>
        <img src="https://res.cloudinary.com/dfdgeumkz/image/upload/v1748161551/btujau0c7guurumk3bnf.jpg" alt="" class="h-48 object-cover">
    </div>
        <div class=card>
            <div class="card-title">{{ $item->ItemName }}</div>
            <p class="text-gray-600 mt-2">{{ $item->Location }}</p>
            <p class="text-gray-600 mt-2">{{ $item->Description }}</p>
            <p class="text-gray-600 mt-2">Found By: {{ $item->UserID }}</p>
            <p class="text-gray-600 mt-2">Date: {{ $item->Date }}</p>
            <form action="" method="get">
                <textarea type="text" name="" id="" required class="border border-gray-300 rounded" placeholder="Enter Description"></textarea>
                <input type="submit" value="Send Message">
            </form>
           
        </div>


        
    </section>
@endsection