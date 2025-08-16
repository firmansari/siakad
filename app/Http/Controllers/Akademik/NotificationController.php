<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {

    }

    public function show($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();

            if ($notification->type == 'App\Notifications\SubmitNilaiNotification') {
                return redirect(route('akademik.nilai.show', ['id' => $notification->data['id_kls']]));
            }
        }
    }
}
