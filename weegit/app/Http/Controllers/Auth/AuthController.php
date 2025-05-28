<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.pages.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required|string',
            'Password' => 'required|string',
        ]);

        $user = User::where('Username', $request->Username)->first();

        if (!$user || !Hash::check($request->Password, $user->Password)) {
            return redirect()->back()->withErrors(['Password' => 'Invalid username or password.']);
        }

        auth()->login($user);

        return $user->UserType === 'admin'? redirect()->route('admin.dashboard'):redirect()->route('user.dashboard');
    }

    public function showForgotPasswordForm()
    {
        return view('forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Send reset link logic
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => 'Reset link sent to your email.'])
            : back()->withErrors(['email' => 'Failed to send reset link.']);
    }

    // Signup Step 1 (AJAX validation only)
    public function signupStepOne(Request $request)
    {
        $request->validate([
            'FirstName' => 'required|string|max:100',
            'LastName'  => 'required|string|max:100',
            'ContactNumber' => 'required|string|max:20',
            'Email' => 'required|email|ends_with:@wvsu.edu.ph|unique:userswgt,Email',
        ]);
    
        // Store in session to carry to step two
        session(['signupStepOne' => $request->only('FirstName', 'LastName', 'ContactNumber', 'Email')]);
    
        return redirect()->route('signup.step2');
    }

    // Signup Step 2 (AJAX validation + user creation)
    public function signupStepTwo(Request $request)
    {
        $request->validate([
            'Username'         => 'required|string|max:50|unique:userswgt,Username',
            'Password'         => 'required|string|min:8',
            'ConfirmPassword'  => 'required|same:Password',
        ]);
    
        $stepOneData = session('signupStepOne');
    
        if (!$stepOneData) {
            return redirect()->route('signup.step1')->withErrors(['session' => 'Session expired. Please start again.']);
        }
    
        // Generate unique UserID
        do {
            $userId = strtoupper(bin2hex(random_bytes(5)));
        } while (User::where('UserID', $userId)->exists());
    
        User::create([
            'UserID'    => $userId,
            'FirstName' => $stepOneData['FirstName'],
            'LastName'  => $stepOneData['LastName'],
            'ContactNumber' => $stepOneData['ContactNumber'],
            'Email'     => $stepOneData['Email'],
            'Username'  => $request->Username,
            'Password'  => Hash::make($request->Password),
            'UserType'  => 'user',
            'CreatedAt' => now(),
        ]);
    
        session()->forget('signupStepOne');
    
        return redirect()->route('login')->with('success', 'Account created successfully. You can now log in.');
    }
    

}