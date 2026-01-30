<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegistration()
    {
        return view('auth.registration');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showAbout()
    {
        return view('auth.about');
    }
}