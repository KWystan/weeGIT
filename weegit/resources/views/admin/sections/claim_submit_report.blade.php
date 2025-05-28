    @extends('admin.admin_sidebar')

    @section('content')
    <a href="{{ url('/admin/reports/claim/items') }}" class="fas fa-arrow-left  mr-2"> back</a>
    <form method="post" action="{{ route('admin.claims.submit', ['id' => $item->ItemID]) }}" enctype="multipart/form-data" class="form">
    @csrf
        <h1>Claim Request</h1>
        <p><strong>Claim ID:</strong> Generating...</p>
        <p><strong>Item ID:</strong> {{ $item->ItemID }}</p>
        <p><strong>DateRequested:</strong> {{ $now->format('Y-m-d') }}</p> <!-- For date only -->
        <p><strong>TimeRequested</strong> {{ $now->format('h:i A') }}</p> <!-- For time only -->
        <p><strong>Claim Status:</strong> In Process</p>
        <div>
                <label>Claimed By: </label>
                <input type="text" name="claimer_name">
            </div>
        <p><strong>Item Images:</strong></p>
        <img src="{{ $item->Image1 }}" width="300" style="border: 1px solid black;" alt="">
        <img src="{{ $item->Image2 }}" width="300" style="border: 1px solid black;" alt="">
            <br>
            <button type="submit">Submit Claim</button>
        </form>
    @endsection