@extends('admin.admin_sidebar')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md mt-6 space-y-6">

    <div class="flex items-center mb-4 mt-2">
    <a href="{{ url('/admin/dashboard') }}" class="mr-3 flex-shrink-0" title="Back">
        <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
    </a>
    <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Back to Dashboard</h1>
</div>

    <h1 class="text-2xl font-bold text-gray-800">Claim Details</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
        <p><strong>Claim ID:</strong> {{ $claim->ClaimID }}</p>
        <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
        <p><strong>Applicant:</strong> {{ $claim->ClaimerName }}</p>
        <p><strong>Date Requested:</strong> {{ $claim->ClaimDate }}</p>
        <p><strong>Time Requested:</strong> {{ $claim->ClaimTimestamp }}</p>
        <p><strong>Status:</strong> 
            <span class="inline-block px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                {{ $claim->ClaimStatus }}
            </span>
        </p>
        @if($claim->ClaimStatus === 'New')
        <form method="POST" action="{{ route('admin.claims.updateStatusInProcess', ['id' => $claim->ClaimID]) }}">
            @csrf
            @method('PUT')
            <button type="submit" class="mt-2 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Receive Request</button>
        </form>
        @endif
        <p class="md:col-span-2"><strong>Proof of Ownership:</strong> {{ $claim->Message }}</p>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-semibold mb-4">Item Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
            <p><strong>Name:</strong> {{ $item->ItemName }}</p>
            <p><strong>Description:</strong> {{ $item->Description }}</p>
            <p><strong>Date Found:</strong> {{ $item->Date }}</p>
            <p><strong>Location:</strong> {{ $item->Location }}</p>
        </div>

        <div class="mt-4">
            <p class="font-semibold mb-2">Item Images:</p>
            <a href="{{ route('admin.items.show', ['id' => $item->ItemID]) }}" class="text-indigo-600 hover:underline">View Item Details</a>
            <div class="flex gap-4 mt-2">
                <img src="{{ $item->Image1 }}" class="w-60 h-auto border rounded" alt="Image 1">
                <img src="{{ $item->Image2 }}" class="w-60 h-auto border rounded" alt="Image 2">
            </div>
        </div>
    </div>

    @if($claim->ClaimStatus === 'In Process')
    <div class="mt-8">
        <div class="flex gap-4">
            <button onclick="showInvoice('claim')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">CLAIM</button>
            <button onclick="showInvoice('reject')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">REJECT</button>
        </div>

        <div id="invoice-form" class="mt-6 p-4 bg-gray-100 border rounded hidden">
            <h3 class="text-lg font-semibold mb-2">Invoice Summary</h3>
            <div class="space-y-1 text-gray-800 text-sm">
                <p><strong>Claim ID:</strong> {{ $claim->ClaimID }}</p>
                <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
                <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
                <p><strong>Item Status:</strong> {{ $item->Status }}</p>
                <p><strong>Claimed By:</strong> {{ $user->FirstName }} {{ $user->LastName }} (ID: {{ $user->UserID }})</p>
                <p><strong>Claim Date:</strong> {{ $claim->ClaimDate }}</p>
                <p><strong>Description:</strong> {{ $item->Description }}</p>
                <p><strong>Location:</strong> {{ $item->Location }}</p>
            </div>

            <div class="mt-4 flex gap-4">
                <form id="claim-form" method="POST" action="{{ route('admin.claims.updateStatusClaimed', ['id' => $claim->ClaimID]) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded hidden">Confirm Claim</button>
                </form>

                <form id="reject-form" method="POST" action="{{ route('admin.claims.updateStatusRejected', ['id' => $claim->ClaimID]) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded hidden">Confirm Rejection</button>
                </form>

                <button onclick="hideInvoice()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</button>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    function showInvoice(action) {
        document.getElementById('invoice-form').style.display = 'block';
        document.querySelector('#claim-form button').style.display = action === 'claim' ? 'inline-block' : 'none';
        document.querySelector('#reject-form button').style.display = action === 'reject' ? 'inline-block' : 'none';
    }

    function hideInvoice() {
        document.getElementById('invoice-form').style.display = 'none';
    }
</script>
@endsection
