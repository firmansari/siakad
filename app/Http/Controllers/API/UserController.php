<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserDosenResource;
use App\Models\User;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi'
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error(null, $validator->errors()->first());
        }

        $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (auth()->attempt(array($fieldType => $input['username'], 'password' => $input['password']))) {

            $user = User::where('username', $input['username'])->where('user_type', 'superadmin')->first();

            if ($user == null) {
                return ResponseFormatter::error(null, 'Username atau password salah.');
            }

            $token = $user->createToken('auth_token_admin')->plainTextToken;

            $userResource = new UserDosenResource($user);

            return ResponseFormatter::success([
                'token_type' => 'Bearer',
                'access_token' => $token,
                'user' => $userResource
            ], 'berhasil');
        } else {
            return ResponseFormatter::error(null, 'Username atau password salah.');
        }
    }
}
