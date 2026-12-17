<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\EmailChecker;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // 1. Check the input
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                'unique:users',
                'not_regex:/@(mailinator\.com|yopmail\.com|guerrillamail\.com)$/i',
            ],
            'phone' => ['required', 'digits:10'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // 2. Check that the mailbox exists
        if (! EmailChecker::exists($data['email'])) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'This email address does not exist.']);
        }

        // 3. Save the user (the User model hashes the password)
        $user = User::create($data);

        // 4. Send the verification link
        event(new Registered($user));
return redirect()->route('register')
    ->with('status', 'Account created. Check your email to verify it.');
    }
}