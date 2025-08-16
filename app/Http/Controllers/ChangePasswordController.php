<?php

namespace App\Http\Controllers;

use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $this->validate($request, [
            'new_password' => 'required',
            'confirm_new_password' => 'required',
            'current_password' => 'required'
        ], [
            'new_password.required' => 'Password Baru harus diisi',
            'confirm_new_password.required' => 'Ulangi Password Baru harus diisi',
            'current_password.required' => 'Password saat ini harus diisi',
        ]);

        if ($request->new_password != $request->confirm_new_password) {
            return ResponseFormatter::error(null, 'Ulangi password baru tidak sesuai');
        }

        $user = Auth::user();
        if (Hash::check($request->current_password, $user->password) == false) {
            return ResponseFormatter::error(null, 'Password saat ini tidak sesuai');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return ResponseFormatter::success(null, 'Password berhasil diubah');
    }
}
