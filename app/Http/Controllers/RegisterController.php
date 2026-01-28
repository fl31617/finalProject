<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function register():View{
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Password will be automatically hashed by the User model's cast
        $user = User::create($validatedData);

        //  Auth::login($user);

        return redirect()->route('home')->with('success', 'Registration successful You can now log in!');
    }

}
