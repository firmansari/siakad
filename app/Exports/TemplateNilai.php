<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeWriting;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Files\LocalTemporaryFile;

class TemplateNilai implements WithEvents
{
    public $idKls;
    public $item;
    public $prodi;
    public $bobot;
    public $mhs;
    public $dosen;

    public function __construct($idKls, $item, $prodi, $bobot, $mhs, $dosen)
    {
        $this->idKls = $idKls;
        $this->item = $item;
        $this->prodi = $prodi;
        $this->bobot = $bobot;
        $this->mhs = $mhs;
        $this->dosen = $dosen;
    }

    public function registerEvents(): array
    {
        return [
            BeforeWriting::class => function (BeforeWriting $event) {
                $file = storage_path('app/public/templateNilai.xlsx');
                $templateFile = New LocalTemporaryFile($file);

                $event->writer->reopen($templateFile, Excel::XLSX);
                $sheet = $event->writer->getSheetByIndex(0);

                $this->populateSheet($sheet);

                $event->writer->getSheetByIndex(0)->export($event->getConcernable());

                return $event->getWriter()->getSheetByIndex(0);
            }
        ];
    }

    private function populateSheet($sheet) {
        $namaProdi = $this->prodi->jenjang->nm_jenj_didik. ' '. $this->prodi->nm_lemb;
        $namaDosen = '';
        foreach ($this->dosen as $rowDosen) {
            $namaDosen .= $rowDosen['nm_sdm'] . ' ';
        }

        $sheet->setCellValue('E2', $namaProdi);
        $sheet->setCellValue('E3', $this->item->nm_kls);
        $sheet->setCellValue('A3', $this->idKls);
        $sheet->setCellValue('E4', $this->item->semester->nm_smt);
        $sheet->setCellValue('E5', $this->item->matkul->nm_mk);
        $sheet->setCellValue('E6', $namaDosen);

        $no = 1;
        $rowNo = 11;
        foreach ($this->mhs as $rowMhs) {

            $sheet->setCellValue('A'.$rowNo, $rowMhs['id_reg_pd']);
            $sheet->setCellValue('B'.$rowNo, $no);
            $sheet->setCellValue('C'.$rowNo, $rowMhs['nim']);
            $sheet->setCellValue('E'.$rowNo, $rowMhs['nm_mhs']);

            $no++;
            $rowNo++;
        }
    }
}
