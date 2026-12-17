<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // 1. Check the input
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'digits:10'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // 2. Save the user (the User model hashes the password)
        $user = User::create($data);

        // 3. Log them in
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }
}