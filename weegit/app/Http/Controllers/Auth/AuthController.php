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
            'FirstName' => 'required|string|max:50',
            'LastName'  => 'required|string|max:50',
            'ContactNumber' => 'required|string|max:20',
            'Email' => 'required|email|ends_with:@wvsu.edu.ph|unique:userswgt,Email',
        ]);
    
        // Store in session to carry to step two
        session(['signupStepOne' => $request->only('FirstName', 'LastName', 'ContactNumber', 'Email')]);
    
        return redirect()->route('signup.step2');
    }

    public function generateCustomID(string $prefix, $model, string $column)
    {
        // Ensure prefix is uppercase and limited to 3 characters
        $prefix = strtoupper(substr($prefix, 0, 3));
    
        do {
            // Generate 7 random digits
            $randomDigits = '';
            for ($i = 0; $i < 7; $i++) {
                $randomDigits .= random_int(0, 9);
            }
    
            $newID = $prefix . $randomDigits;
    
            // Check if the ID already exists in the specified model column
            $exists = $model::where($column, $newID)->exists();
    
        } while ($exists);
    
        return $newID;
    }

    // Signup Step 2 (AJAX validation + user creation)
    public function signupStepTwo(Request $request)
    {
        $request->validate([
            'Username' => 'required|string|max:30|unique:userswgt,Username|regex:/^[a-zA-Z0-9.]+$/',
            'Password' => 'required|string|min:8|max:20|regex:/^(?=.*[.?!@])[A-Za-z\d.?!@]{8,20}$/',
            'ConfirmPassword'  => 'required|same:Password',
        ]);
    
        $stepOneData = session('signupStepOne');
    
        if (!$stepOneData) {
            return redirect()->route('signup.step1')->withErrors(['session' => 'Session expired. Please start again.']);
        }
    
        // Generate unique UserID
        $userId = $this->generateCustomID('USR', \App\Models\User::class, 'UserID');

    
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