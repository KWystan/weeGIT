@extends('admin.admin_sidebar')

@section('content')
<div class="flex items-center mb-4 mt-2">
    <a href="{{ url('/admin/user') }}" class="mr-3 flex-shrink-0" title="Back">
        <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
    </a>
    <h1 class="font-freeman text-2xl" style="color: #0F9E99;">User Details</h1>
</div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 mb-6">
        <p><span class="font-semibold">User ID:</span> {{ $user->UserID }}</p>
        <p><span class="font-semibold">Password:</span> {{ $user->Password }}</p>
        <p><span class="font-semibold">Contact:</span> {{ $user->ContactNumber }}</p>
        <p><span class="font-semibold">User Type:</span> {{ $user->UserType }}</p>
        <p class="md:col-span-2"><span class="font-semibold">Full Name:</span> {{ $user->FirstName }} {{ $user->LastName }}</p>
        <p><span class="font-semibold">Email:</span> {{ $user->Email }}</p>
        <p><span class="font-semibold">Created Date:</span> {{ $user->CreatedAt }}</p>
    </div>

    <h2 class="text-xl font-semibold mt-6 mb-3">User Transactions</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300 text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="px-4 py-2 border">Item ID</th>
                    <th class="px-4 py-2 border">Item Status</th>
                    <th class="px-4 py-2 border">Claim ID</th>
                    <th class="px-4 py-2 border">Claim Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($claims as $claim)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $claim->item->ItemID }}</td>
                        <td class="px-4 py-2 border">{{ $claim->item->Status }}</td>
                        <td class="px-4 py-2 border">{{ $claim->ClaimID }}</td>
                        <td class="px-4 py-2 border">{{ $claim->ClaimStatus }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex gap-4 mt-6">
        <form method="POST" action="{{ route('admin.users.delete', ['user' => $user->UserID]) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                Delete User
            </button>
        </form>

        <form action="{{ route('admin.users.toggleType', $user->UserID) }}" method="POST">
            @csrf
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                {{ $user->UserType === 'admin' ? 'Demote to User' : 'Promote to Admin' }}
            </button>
        </form>
    </div>
</div>
@endsection
