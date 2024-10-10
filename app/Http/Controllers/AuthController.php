<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            //'captcha' => 'required|captcha'
        ]);

        // Attempt to authenticate the user (email and password only)
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect('admin/dashboard');
            } elseif ($user->role == 'mahasiswa') {
                return redirect('mhs/dashboard');
            } else {
                Auth::logout();
                Alert::toast('Login failed!', 'error');
                return redirect()->back();
            }
        } else {
            Alert::toast('Email or Password is wrong!', 'error');
            return redirect()->back();
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
