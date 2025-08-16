<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class RegistrasiUlangExport implements FromView, ShouldAutoSize
{
    protected $items;
    protected $title;

    public function __construct($items, $title)
    {
        $this->items = $items;
        $this->title = $title;
    }

    public function view(): View
    {
        return view('akademik.registrasi_ulang.print', [
            'items' => $this->items,
            'title' => $this->title,
        ]);
    }
}
