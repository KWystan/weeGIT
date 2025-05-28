@extends('admin.admin_sidebar')

@section('content')
<div class="p-6 bg-white rounded shadow w-full">
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/reports')}}" class="mr-3 flex-shrink-0" title="Back">
             <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Item List</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($items as $item)
            <a href="{{ route('admin.reports.items.show', ['id' => $item->ItemID]) }}"
               class="bg-gray-100 hover:bg-gray-200 transition rounded-lg p-4 shadow-sm border border-gray-200">
                <img src="{{ $item->Image1 }}" alt="Item Image"
                     class="w-full h-40 object-cover rounded mb-3 border border-gray-300">
                <h3 class="text-lg font-semibold text-gray-800 truncate">{{ $item->ItemName }}</h3>
                <p class="text-sm text-gray-600">{{ $item->Location }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
