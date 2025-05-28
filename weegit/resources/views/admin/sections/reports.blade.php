@extends('admin.admin_sidebar')

@section('content')
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/dashboard')}}" class="mr-3 flex-shrink-0" title="Back">
            <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Lost and Found Reports</h1>
    </div>
    <div class="flex flex-col gap-16 mt-20 items-center">
        <a href="{{ route('admin.reports.found')}}">
            <div class="w-full max-w-2xl rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-5 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                <div class="card-title">Create Found Report</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <i class="fa-solid fa-box-open text-2xl" style="color: #0F9E99;"></i>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.reports.items')}}">
            <div class="w-full max-w-2xl rounded-xl shadow-md p-6 bg-white text-[#0F9E99] flex flex-col gap-5 transition duration-500 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                <div class="card-title">Create Claim Report</div>
                <div class="card-content flex items-center justify-between mt-2">
                    <i class="fa-solid fa-clipboard-check text-2xl" style="color: #0F9E99;"></i>
                </div>
            </div>
        </a>
    </div>
@endsection