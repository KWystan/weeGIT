@extends('admin.admin_sidebar')

@section('content')
    <a href="{{ url()->previous() }}" class="fas fa-arrow-left  mr-2"> back</a>
    <h1>Items List</h1>

    @foreach ($items as $item)
        <a href="{{ route('admin.reports.items.show', ['id' => $item->ItemID]) }}">        
            <div>            
                <img src="{{ $item->Image1 }}" alt="Item Image" style="width: 200px; height: auto; display: block; margin-bottom: 10px;">
                <p>{{ $item->ItemName }}</p>
                <p>{{ $item->Location }}</p>
            </div>
        </a>
    @endforeach
@endsection
    