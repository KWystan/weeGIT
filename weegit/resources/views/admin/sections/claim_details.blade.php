
@extends('admin.admin_sidebar')

@section('content')
<a href="{{ url('/admin/dashboard') }}" class="fas fa-arrow-left mr-2"> back</a>
    <h1>Claim Details</h1>
    <p><strong>ClaimID:</strong> {{ $claim->ClaimID }}</p>
    <p><strong>ItemID:</strong> {{ $item->ItemID }}</p>
    <p><strong>Claim Applicant:</strong> {{ $claim->ClaimerName }}</p>
    <p><strong>DateRequested:</strong> {{ $claim->ClaimDate }}</p>
    <p><strong>TimeRequested:</strong> {{ $claim->ClaimTimestamp }}</p>
    <p style="display:inline-block"><strong>Status:</strong> {{ $claim->ClaimStatus }}</p>
    @if($claim->ClaimStatus === 'New')
    <form method="POST" action="{{ route('admin.claims.updateStatusInProcess', ['id' => $claim->ClaimID]) }}" style="display:inline;" class="form">
        @csrf
        @method('PUT')
        <button type="submit">Receive Request</button>
    </form>
    @endif
    <p><strong>Proof of Ownership:</strong>{{ $claim->Message }}</p>

    <h2>Item Details</h2>
    <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
    <p><strong>Description:</strong> {{ $item->Description }}</p>
    <p><strong>Date Found:</strong> {{ $item->Date }}</p>
    <p><strong>Location:</strong> {{ $item->Location }}</p>

    <p style="display:inline-block"><strong>Item Image:</strong></p> <a href="{{ route('admin.items.show', ['id' => $item->ItemID]) }}">View Item Details</a> <br>
    <img src="{{ $item->Image1 }}" style="width: 300px; height: auto; border: 1px solid black" alt="">
    <img src="{{ $item->Image2 }}" style="width: 300px; height: auto; border: 1px solid black" alt=""><br>

    @if($claim->ClaimStatus === 'In Process')
    <button type="button" onclick="showInvoice('claim')">CLAIM</button>
    <button type="button" onclick="showInvoice('reject')">REJECT</button>

    <div id="invoice-form" style="display:none; border: 1px solid #ccc; padding: 20px; margin-top: 20px;">
        <h3>Invoice</h3>
        <p><strong>Claim ID:</strong> {{ $claim->ClaimID }}</p>
        <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
        <p><strong>Item Name:</strong> {{ $item->ItemName }}</p>
        <p><strong>Item Status:</strong> {{ $item->Status }}</p>
        <p><strong>Claimed By (User ID):</strong> {{ $user->UserID }}</p>
        <p><strong>Claimed By (User Full Name):</strong> {{ $user->FirstName}} {{ $user->LastName}}</p>
        <p><strong>Claim Date:</strong> {{ $claim->ClaimDate }}</p>
        <p><strong>Status:</strong> {{ $claim->ClaimStatus }}</p>
        <p><strong>Description:</strong> {{ $item->Description }}</p>
        <p><strong>Location:</strong> {{ $item->Location }}</p>
        <br>

        <form id="claim-form" method="POST" action="{{ route('admin.claims.updateStatusClaimed', ['id' => $claim->ClaimID]) }}" style="display:none;">
            @csrf
            @method('PUT')
            <button type="submit">Confirm Claim</button>
        </form>

        <form id="reject-form" method="POST" action="{{ route('admin.claims.updateStatusRejected', ['id' => $claim->ClaimID]) }}" style="display:none;">
            @csrf
            @method('PUT')
            <button type="submit">Confirm Rejection</button>
        </form>

        <button onclick="hideInvoice()">Cancel</button>
    </div>

    <script>
        function showInvoice(action) {
            document.getElementById('invoice-form').style.display = 'block';
            document.getElementById('claim-form').style.display = action === 'claim' ? 'inline' : 'none';
            document.getElementById('reject-form').style.display = action === 'reject' ? 'inline' : 'none';
        }

        function hideInvoice() {
            document.getElementById('invoice-form').style.display = 'none';
        }
    </script>
    @endif
</script>
@endsection