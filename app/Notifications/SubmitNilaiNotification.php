<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmitNilaiNotification extends Notification
{
    use Queueable;

    public $dataInputNilai;
    public $dataKls;
    public $namaDosen;

    /**
     * Create a new notification instance.
     */
    public function __construct($inputNilai, $kelas, $dosen)
    {
        $this->dataInputNilai = $inputNilai;
        $this->dataKls = $kelas;
        $this->namaDosen = $dosen;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id_kls' => $this->dataInputNilai->id_kls,
            'submit_date' => $this->dataInputNilai->submit_date->format('d M Y H:i'),
            'kode_mk' => $this->dataKls->matkul->kode_mk,
            'nm_mk' => $this->dataKls->matkul->nm_mk,
            'dosen' => $this->namaDosen,
        ];
    }
}
