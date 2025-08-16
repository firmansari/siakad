<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make($input, [
            'username' => 'required',
            'password' => 'required',
            // 'g-recaptcha-response' => 'recaptcha',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi'
        ]);

        if ($validator->fails()) {
            $notif = [
                'message' => $validator->errors()->first(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notif);
        }

        // validasi user aktif
        $isValidUser = User::where('username', $request->username)->where('is_active', 1)->exists();
        if (!$isValidUser) {
            $notif = [
                'message' => 'User tidak aktif. Silahkan hubungi Akademik.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notif);
        }

        $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if(auth()->attempt(array($fieldType => $input['username'], 'password' => $input['password']))) {

            $request->session()->regenerate();
            $notif = [
                'message' => 'Login berhasil',
                'alert-type' => 'success'
            ];

            $url = '';
            if (auth()->user()->user_type == 'superadmin') {
                $url = '/admin';
            } elseif (auth()->user()->user_type == 'admin') {
                $url = '/akademik';
            } elseif (auth()->user()->user_type == 'teacher') {
                $url = '/dosen';
            } elseif (auth()->user()->user_type == 'student') {
                $url = 'dashboard';
            }

            return redirect($url)->with($notif);
        } else {
            $notif = [
                'message' => 'Username atau password salah.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notif);
        }
    }
}
