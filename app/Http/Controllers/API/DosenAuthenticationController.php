<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserDosenResource;
use App\Models\User;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DosenAuthenticationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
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

            $user = User::where('username', $input['username'])->first();

            $token = $user->createToken('auth_token_dosen')->plainTextToken;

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
