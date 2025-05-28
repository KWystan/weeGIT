
@extends('user.user_sidebar')

@section('content')
        <a href="{{ url('/user/dashboard')}}" class="fas fa-arrow-left  mr-2"> back</a>
        <h1 class="text-xl font-bold">Found Items</h1>
    <section>
     <form action="{{ route('user.claims.submit', ['id' => $item->ItemID]) }}" method="post" class="form">
    <div>
        <img src="{{$item->Image2}}" alt="" class="h-48 object-cover">
    </div>
        <div class=card>
            <div class="card-title">{{ $item->ItemName }}</div>
            <p class="text-gray-600 mt-2">{{ $item->Location }}</p>
            <p class="text-gray-600 mt-2">{{ $item->Description }}</p>
            <p class="text-gray-600 mt-2">Found By: {{ $item->UserID }}</p>
            <p class="text-gray-600 mt-2">Date: {{ $item->Date }}</p>
           
                @csrf
                <p>Proof of Ownership:</p>
                <textarea type="text" name="message" id="" required class="border border-gray-300 rounded" placeholder="Enter Description"></textarea>
                <button type="submit">Send Message</button>
            </form>
           
        </div>
           
    </section>
@endsection