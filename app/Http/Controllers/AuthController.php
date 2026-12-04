<?php

namespace App\Http\Controllers;

use App\Models\ShoppingCart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'name' => 'required|max:100',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::create($validated);
        ShoppingCart::create(['user_id' => $user->user_id]);
        Auth::login($user);

        return redirect('/products')->with('success', 'Successfully Registered.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/products')->with('success', 'You have been logged out.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/products')->with('success', 'Successful Login.');
        }

        return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');

    }
}
