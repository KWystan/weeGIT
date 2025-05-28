@extends('loginLayout')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12">
    <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-teal-700 mb-4 text-center">Reset Password</h2>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label class="block text-teal-700 mb-1">Email</label>
            <input
                name="email"
                type="email"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
                placeholder="Enter your email"
                required
            />
            @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <button
                type="submit"
                class="w-full py-2 mt-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
            >
                Send Reset Password Link
            </button>
        </form>
        @if(session('success'))
        <div class="text-green-600 text-center mt-4">
            {{ session('success') }}<br> <a href="{{ route('showLoginForm') }}" class="text-teal-700 font-bold hover:underline">Login</a>
        </div>
        @endif
    </div>
</div>
@endsection