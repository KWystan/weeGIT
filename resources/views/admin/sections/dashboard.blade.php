@extends('admin.admin_sidebar')

@section('content')
    <header>
        <h1>Overview</h1>
        <i class="fa-solid fa-user-circle profile-icon"></i>
    </header>
    <section class="cards">
        <!-- Registered Users Card -->
        <a href="{{ route('admin.users') }}" class="card-link">
            <div class="card">
                <div class="card-title">Registered Users</div>
                <div class="card-content">
                    <span>{{ $registeredUsersCount }}</span>
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </a>

        <!-- Listed Found Items Card -->
        <a href="{{ route('admin.items') }}">
            <div class="card">
                <div class="card-title">Listed Found Items</div>
                <div class="card-content">
                    <span>{{ $listedItemsCount }}</span>
                    <i class="fa-solid fa-person-walking-luggage"></i>
                </div>
            </div>
        </a>

        <!-- Total Claim Requests Card -->
        <a href="{{ route('admin.claims') }}">
            <div class="card">
                <div class="card-title">Total Claim Requests</div>
                <div class="card-content">
                    <span>{{ $totalClaimsCount }}</span>
                    <i class="fa-solid fa-id-badge"></i>
                </div>
            </div>
        </a>

        <!-- New Request Card -->
        <a href="{{ route('admin.claims.new') }}">
            <div class="card">
                <div class="card-title">New Request</div>
                <div class="card-content">
                    <span>{{ $newClaimsCount }}</span>
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
        </a>

        <!-- In Process Request Card -->
        <a href="{{ route('admin.claims.inProcess') }}">
            <div class="card">
                <div class="card-title">In Process Request</div>
                <div class="card-content">
                    <span>{{ $inProcessClaimsCount }}</span>
                    <i class="fa-solid fa-user-clock"></i>
                </div>
            </div>
        </a>

        <!-- Claimed Items Card -->
        <a href="{{ route('admin.claims.claimed') }}">
            <div class="card">
                <div class="card-title">Claimed Items</div>
                <div class="card-content">
                    <span>{{ $claimedItemsCount }}</span>
                    <i class="fa-solid fa-check-square"></i>
                </div>
            </div>
        </a>

        <!-- Rejected Request Card -->
        <a href="{{ route('admin.claims.rejected') }}">
            <div class="card">
                <div class="card-title">Rejected Request</div>
                <div class="card-content">
                    <span>{{ $rejectedClaimsCount }}</span>
                    <i class="fa-solid fa-user-xmark"></i>
                </div>
            </div>
        </a>
    </section>
@endsection