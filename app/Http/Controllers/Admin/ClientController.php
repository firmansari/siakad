<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreRequest;
use App\Models\Client;
use App\Space\ResponseFormatter;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $search ?? '';
            $offset = $request->start;
            $limit = $request->length;

            $datas = Client::query();

            $recordsTotal = $datas->count('id');

            if ($search) {
                $datas = $datas->where('name', 'like', '%'.$search.'%');
            }

            $recordsFiltered = $datas->count('id');

            $datas = $datas->offset($offset)->limit($limit)->get();
            $items = new Collection();
            foreach ($datas as $row) {
                $items->push([
                    'id' => $row->id,
                    'DT_RowId' => 'row_'.$row->id,
                    'name' => $row->name,
                    'is_active' => $row->is_active,
                    'is_active_text' => $row->is_active_text,
                    'uuid' => $row->uuid,
                    'access_key' => Str::limit($row->access_key, 20, '*****'),
                    'access_key_raw' => $row->access_key,
                    'created_at' => $row->created_at->translatedFormat('d-M-Y H:i'),
                    'updated_at' => $row->updated_at->translatedFormat('d-M-Y H:i'),
                ]);
            }

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
            ]);
        }
        return view('admin.client.index');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $data['uuid'] = (string)Str::uuid();

        $client = Client::create($data);

        $token = $client->createToken('simakGiCi')->plainTextToken;

        $tokenEncrypt = Crypt::encryptString($token);

        $client->update([
            'access_key' => $tokenEncrypt
        ]);

        return ResponseFormatter::success(null, 'Data berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $data = $request->getData();

        $client->update($data);

        return ResponseFormatter::success(null, 'Data berhasil diupdate');
    }

    public function updateCommand(Request $request, $id)
    {
        $client = Client::find($id);

        if ($client == null) {
            return ResponseFormatter::error(null, 'Data tidak ditemukan');
        }

        switch ($request->type) {
            case 'remove':
                $client->delete();
                return ResponseFormatter::success(null, 'Data berhasil dihapus');

                break;
            case 'active':
                $client->update(['is_active' => 1]);
                return ResponseFormatter::success(null, 'Data berhasil diaktifkan');

                break;
            case 'nonactive':
                $client->update(['is_active' => 0]);
                return ResponseFormatter::success(null, 'Data berhasil dinonaktifkan');
                break;
            case 'decrypt':
                try {
                    $decrypted = Crypt::decryptString($client->access_key);

                    return ResponseFormatter::success(null, 'Access Key Success');
                } catch (DecryptException $e) {
                    return ResponseFormatter::error(null, $e->getMessage());
                }
                break;
            default:
                return ResponseFormatter::error(null, 'Tipe tidak valid');
                break;
        }
    }
}
