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
    /**
     * Menampilkan view registrasi.
     */
    public function create()
    {
        return view('auth.register'); 
    }

    /**
     * Menangani proses registrasi user baru.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'namaDepan' => ['required', 'string', 'max:255'],
            'namaBelakang' => ['nullable', 'string', 'max:255'], 
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'tgllahir' => ['required', 'date'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        
        $fullName = $request->namaDepan . ' ' . $request->namaBelakang;

        
        $user = User::create([
            'name' => $fullName, 
            'email' => $request->email,
            'tgllahir' => $request->tgllahir, 
            'password' => Hash::make($request->password),
        ]);

        
        event(new Registered($user));

        
        Auth::login($user);

       
        return redirect()->route('dashboard');
    }
}
