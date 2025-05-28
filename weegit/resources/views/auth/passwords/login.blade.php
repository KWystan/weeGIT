@extends('auth.loginLayout')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12">
    <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-teal-700 mb-4 text-center">Login</h2>
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div>
                <label class="block text-teal-700 mb-1">Username</label>
                <input
                    name="Username"
                    type="text"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
                    placeholder="Enter your username"
                    value="{{ old('Username') }}"
                />
                @error('Username')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-teal-700 mb-1">Password</label>
                <input
                    name="Password"
                    type="password"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
                    placeholder="Enter your password"
                />
                @error('Password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button
                type="submit"
                class="w-full py-2 mt-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
            >
                Login
            </button>
        </form>
        <div class="text-center mt-4 text-sm">
            Don't have an account? <a href="{{ route('signup.step1') }}" class="text-teal-700 font-bold hover:underline">Sign up here</a>
        </div>
    </div>
</div>
@endsection