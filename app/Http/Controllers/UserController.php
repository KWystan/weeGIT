<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function adminIndex()
    {
        return view('admin.index');
    }
    
    public function fetchUser()
    {
        // Fetch all users from the database
        $users = User::all();

        // Pass the data to the view
        return view('admin.sections.registered_users ', compact('users'));
    }
}
