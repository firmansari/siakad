<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DataExport implements FromView, WithEvents, ShouldAutoSize
{
    protected $items;
    protected $templatePath;
    protected $otherData;

    public function __construct($items, $templatePath = 'akademik.export_data.mhs.export_excel', $otherData)
    {
        $this->items = $items;
        $this->templatePath = $templatePath;
        $this->otherData = $otherData;
    }

    public function view(): View 
    {
        return view($this->templatePath, [
            'items' => $this->items,
            'other_data' => $this->otherData,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // $event->sheet->getDelegate()->getProtection()->setPassword('stiegici');
                $event->sheet->getDelegate()->getProtection()->setSheet(true);
                $event->sheet->getDelegate()->getProtection()->setSort(true);
                $event->sheet->getDelegate()->getProtection()->setInsertRows(true);
                $event->sheet->getDelegate()->getProtection()->setFormatCells(true);
            }
        ];
    }
}
