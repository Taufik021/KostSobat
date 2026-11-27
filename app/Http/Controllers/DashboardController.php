<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.home', ['user' => Auth::user()]);
    }

    public function chat()
    {
        return view('dashboard.chat', ['user' => Auth::user()]);
    }

    public function profil()
    {
        return view('dashboard.profil', ['user' => Auth::user()]);
    }
}
