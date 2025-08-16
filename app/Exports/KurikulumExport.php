<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class KurikulumExport implements FromView, ShouldAutoSize
{
    protected $data;
    protected $columns;
    protected $title;

    public function __construct($columns, Collection $data, $title)
    {
        $this->columns = $columns;
        $this->data = $data;
        $this->title = $title;
    }

    public function view(): View 
    {
        return view('admin.kurikulum.print', [
            'columns' => $this->columns,
            'items' => $this->data,
            'title' => $this->title,
        ]);
    }
}
