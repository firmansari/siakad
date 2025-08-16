<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $url = '';
        if (auth()->user()->user_type == 'superadmin') {
            $url = '/admin';
            return redirect($url);
        } elseif (auth()->user()->user_type == 'admin') {
            $url = '/akademik';
            return redirect($url);
        } elseif (auth()->user()->user_type == 'teacher') {
            $url = '/dosen';
            return redirect($url);
        }
        
        return view('home');
    }

    public function profile()
    {
        $user = Auth::user();
        $mhs = $user->mahasiswa;
        
        return view('mhs.profile', [
            'mhs' => $mhs
        ]);
    }
}
