<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules;;



class RegisterController extends Controller
{
        public function create()
        {
        return view('auth.register'); // Menampilkan file view auth/register.blade.php
        }
            public function store(Request $request)
            {
            $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        
        $user = User::create([
        'name' => $request->name, // Ambil nama dari form
        'email' => $request->email, // Ambil email dari form
        'password' => Hash::make($request->password), 
        ]);
        
        event(new Registered($user));
       
        Auth::login($user);

        return redirect()->route('dashboard');
        }

}
