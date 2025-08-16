<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserDosenResource;
use App\Models\Dosen;
use App\Models\Semester;
use App\Models\User;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DosenController extends Controller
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

            $user = User::where('username', $input['username'])
                ->where('user_type', 'teacher')
                ->where('is_active', 1)
                ->first();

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

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return ResponseFormatter::success(null, 'Berhasil logout');
    }

    public function myprofile(Request $request)
    {
        $user = User::with(['dosen'])->find($request->user()->id);
        $data = new UserDosenResource($user);

        return ResponseFormatter::success($data, 'ok');
    }

    public function kelas(Request $request)
    {
        $user = $request->user();
        $semesterAktif = Semester::aktif()->first();

        $dosen = Dosen::where('user_id', $user->id)->first();

        if ($dosen == null) {
            return ResponseFormatter::error(null, 'Data dosen tidak valid, silahkan hubungi Administrator.');
        }

        // ambil kelas kuliah yang ada di semester ini
        $data = DB::select("SELECT * FROM v_dosen_kelas
        WHERE nidn = ? AND id_smt = ?", [$dosen->nidn, $semesterAktif->id_semester]);
        $items = new Collection();
        foreach ($data as $key => $row) {
            $items->push([
                'id' => $row->id_kls,
                'nama_kelas' => $row->nm_kls,
                'kode_mk' => $row->kode_mk,
                'nama_mk' => $row->nm_mk,
                'rencana' => (int)$row->rencana,
                'sks' => (int)$row->sks_mk,
                'id_mk' => $row->id_mk,
                'nama_dosen' => Str::title($row->nm_sdm),
                'semester' => $semesterAktif->nm_smt,
            ]);
        }

        return ResponseFormatter::success($items, 'ok');
    }
}
