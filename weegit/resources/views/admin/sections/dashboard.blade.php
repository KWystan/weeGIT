
@extends('admin.admin_sidebar')

@section('content')
    <header>
        <h1>Overview</h1>
    </header>
    <section class="cards grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
        <!-- Registered Users Card -->
        <a href="{{ route('admin.users') }}">
            <div class="rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ...">
                <div class="card-title">Registered Users</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold" style="color: #0F9E99">{{ $registeredUsersCount }}</span>
                    <i class="fa-solid fa-user text-2xl"></i>
                </div>
                <div class="mt-4 border-b-4 border-blue rounded"></div>
            </div>
        </a>

        <!-- Listed Found Items Card -->
        <a href="{{ route('admin.items') }}">
            <div class="rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ...">
                <div class="card-title">Listed Found Items</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold" style="color: #0F9E99">{{ $listedItemsCount }}</span>
                    <i class="fa-solid fa-person-walking-luggage text-2xl"></i>
                </div>
                <div class="mt-4 border-b-4 border-[#0F9E99] rounded"></div>
            </div>
        </a>

        <!-- Total Claim Requests Card -->
        <a href="{{ route('admin.claims') }}">
            <div class="rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ...">
                <div class="card-title" style="color: #0F9E99">Total Claim Requests</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold" style="color: #0F9E99">{{ $totalClaimsCount }}</span>
                    <i class="fa-solid fa-id-badge text-2xl"></i>
                </div>
                <div class="mt-4 border-b-4 border-[#0F9E99] rounded"></div>
            </div>
        </a>

        <!-- New Request Card -->
        <a href="{{ route('admin.claims.new') }}">
            <div class="rounded-xl shadow-md p-6 flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ..." style="background-color: #0F9E99;">
                <div class="card-title text-white">New Requests</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold text-white">{{ $newClaimsCount }}</span>
                    <i class="fa-solid fa-user-plus text-2xl" style="color: #FFFFFF;"></i>
                </div>
                <div class="mt-4 border-b-4 border-white rounded"></div>
            </div>
        </a>

        <!-- In Process Request Card -->
        <a href="{{ route('admin.claims.inProcess') }}">
            <div class="rounded-xl shadow-md p-6 flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ..." style="background-color: #EBBD34;">
                <div class="card-title text-white">In-Process Requests</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold text-white">{{ $inProcessClaimsCount }}</span>
                    <i class="fa-solid fa-user-clock text-2xl" style="color: #FFFFFF;"></i>
                </div>
                <div class="mt-4 border-b-4 border-white rounded"></div>
            </div>
        </a>

        <!-- Claimed Items Card -->
        <a href="{{ route('admin.claims.claimed') }}">
            <div class="rounded-xl shadow-md p-6 flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ..." style="background-color: #2AD43B;">
                <div class="card-title text-white">Claimed Items</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold text-white">{{ $claimedItemsCount }}</span>
                    <i class="fa-solid fa-check-square text-2xl" style="color: #FFFFFF;"></i>
                </div>
                <div class="mt-4 border-b-4 border-white rounded"></div>
            </div>
        </a>

        <!-- Rejected Request Card -->
        <a href="{{ route('admin.claims.rejected') }}">
            <div class="rounded-xl shadow-md p-6 flex flex-col gap-2 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105 ..." style="background-color: #AB361F;">
                <div class="card-title text-white">Rejected Request</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold text-white">{{ $rejectedClaimsCount }}</span>
                    <i class="fa-solid fa-user-xmark text-2xl" style="color: #FFFFFF;"></i>
                </div>
                <div class="mt-4 border-b-4 border-white rounded"></div>
            </div>
        </a>
    </section>
@endsection