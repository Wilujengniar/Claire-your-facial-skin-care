<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{

    public function login()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make(
                $request->password
            ),

            'role' => 'customer'

        ]);

        return redirect('/login');
    }
    
       
        public function authenticate(Request $request)
        {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($credentials)) {

                $request->session()->regenerate();

                $role = Auth::user()->role;

                if ($role == 'admin') {
                    return redirect('/admin');
                }

                if ($role == 'customer') {
                    return redirect('/dashboard');
                }

                if ($role == 'therapist') {
                    return redirect('/therapist');
                }

                Auth::logout();

                return redirect('/login')->with(
                    'error',
                    'Role akun tidak dikenali.'
                );
            }

            return back()->with(
                'error',
                'Email atau Password salah'
            );
        }



    public function logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }




}