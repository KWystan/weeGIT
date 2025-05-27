<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    // Step 1: Validate first name, last name, email
    public function signupStepOne(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'FirstName' => 'required|string|max:100',
            'LastName'  => 'required|string|max:100',
            'Email'     => 'required|email|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Optionally, check if email already exists
        // if (User::where('Email', $request->Email)->exists()) {
        //     return response()->json(['errors' => ['Email' => ['Email already registered.']]], 422);
        // }

        return response()->json(['success' => true]);
    }

    // Step 2: Validate username, password, confirm password, and create user
    public function signupStepTwo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'FirstName'        => 'required|string|max:100',
            'LastName'         => 'required|string|max:100',
            'Email'            => 'required|email|max:100|unique:userswgt,Email',
            'Username'         => 'required|string|max:50|unique:userswgt,Username',
            'Password'         => 'required|string|min:8',
            'ConfirmPassword'  => 'required|same:Password',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate a unique UserID (10-character string)
        do {
            $userId = strtoupper(bin2hex(random_bytes(5)));
        } while (User::where('UserID', $userId)->exists());

        $user = User::create([
            'UserID'      => $userId,
            'FirstName'   => $request->FirstName,
            'LastName'    => $request->LastName,
            'Email'       => $request->Email,
            'Username'    => $request->Username,
            'Password'    => Hash::make($request->Password),
            'UserType'    => 'user',
            'CreatedAt'   => now(),
            // 'ContactNumber' => null, // optional
        ]);

        return response()->json(['success' => true]);
    }

    // Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Username' => 'required|string',
            'Password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('Username', $request->Username)->first();

        if (!$user || !Hash::check($request->Password, $user->Password)) {
            return response()->json(['errors' => ['Password' => ['Invalid username or password.']]], 401);
        }

        return response()->json([
            'success' => true,
            'UserType' => $user->UserType,
        ]);
    }
}