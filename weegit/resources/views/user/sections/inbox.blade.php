@extends('user.user_sidebar')

@section('content')
<h1 class="text-xl font-bold mb-4">Inbox</h1>

@if ($messages->isEmpty())
    <p>No messages yet.</p>
@else
    <ul class="space-y-4">
        @foreach ($messages as $message)
            <a href="{{ route('user.claims.details', ['id' => $message->ClaimID]) }}">
                            <li class="border border-gray-300 rounded p-4 shadow-sm bg-white">
                    <p class="text-gray-800">{{ $message->MessageContent }}</p>
                    <small class="text-gray-500">{{ \Carbon\Carbon::parse($message->TimeStamp)->format('F j, Y g:i A') }}</small>
                </li>
            </a>
        @endforeach
    </ul>
@endif
@endsection
