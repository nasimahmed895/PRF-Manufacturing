<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function create(Request $request)
    {
        // get query params
        $name = $request->query('name');
        $email = $request->query('email');
        $password = $request->query('password');

        // validation
        if (!$name || !$email || !$password) {
            return response()->json([
                'message' => 'name, email, password required'
            ], 422);
        }

        // check if exists
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'message' => 'User already exists'
            ], 409);
        }

        // create user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ]);
    }
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.categories.index');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.categories.index'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email or password.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
