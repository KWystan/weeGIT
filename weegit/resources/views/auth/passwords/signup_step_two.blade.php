@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 relative overflow-hidden">
    <img
        src="{{ asset('assets/icons/qh.jpg') }}"
        alt="Background"
        class="absolute inset-0 w-full h-full object-cover opacity-90 pointer-events-none z-0"
    />
    <div class="flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden relative z-10">
        <div class="md:w-1/2 bg-teal-600 flex flex-col items-center justify-center p-8 text-white">
            <img src="{{ asset('assets/icons/primary.png') }}" alt="weeGIT Logo" class="w-24 h-24 mb-6 animate-bounce" />
            <div class="heading text-2xl md:text-3xl font-bold mb-2 text-center">Almost there!</div>
            <div class="text-lg mb-1 text-center">Create your account credentials</div>
            <img src="{{ asset('assets/icons/secondary.png') }}" alt="weeGIT Text Logo" class="w-32 mb-2" />
            <div class="text-sm opacity-80 text-center">it.</div>
        </div>
        <div class="md:w-1/2 flex flex-col justify-center p-8">
            <div class="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Sign Up</div>
            <form method="POST" action="{{ route('signup.step2') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-teal-700 mb-1">Username</label>
                    <input
                        name="Username"
                        type="text"
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition @error('Username') border-red-500 @enderror"
                        placeholder="Choose a username"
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
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition @error('Password') border-red-500 @enderror"
                        placeholder="Create a password"
                    />
                    @error('Password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-teal-700 mb-1">Confirm Password</label>
                    <input
                        name="ConfirmPassword"
                        type="password"
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition @error('ConfirmPassword') border-red-500 @enderror"
                        placeholder="Confirm your password"
                    />
                    @error('ConfirmPassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button
                    type="submit"
                    class="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
                >
                    Sign Up
                </button>
            </form>
            <div class="text-center mt-4 text-sm">
                Already have an account?
                <a href="{{ route('showLoginForm') }}" class="text-teal-700 font-bold hover:underline">Login here</a>
            </div>
        </div>
    </div>
</div>
@endsection