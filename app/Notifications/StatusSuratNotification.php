<?php

namespace App\Notifications;

use App\Models\PengajuanSurat;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StatusSuratNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PengajuanSurat $pengajuanSurat
    ) {}

    /**
     * Menggunakan email sebagai saluran notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Membuat isi email berdasarkan status surat.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $surat = $this->pengajuanSurat;

        $status = $surat->status;

        $jenisSurat = $surat->jenisSurat?->nama_surat
            ?? 'Surat Desa';

        $nomorPengajuan = $surat->nomor_pengajuan;

        $pesan = match ($status) {
            'diproses' =>
                'Pengajuan surat Anda sedang diproses oleh petugas desa.',

            'ditolak' =>
                'Pengajuan surat Anda telah ditolak oleh petugas desa.',

            'selesai' =>
                'Pengajuan surat Anda telah selesai diproses.',

            default =>
                'Terdapat pembaruan status pengajuan surat Anda.',
        };

        $mail = (new MailMessage)
            ->subject(
                'Pembaruan Status Pengajuan Surat - '
                . ucfirst($status)
            )
            ->greeting(
                'Halo, ' . $notifiable->name
            )
            ->line(
                'Terdapat pembaruan pada pengajuan surat Anda.'
            )
            ->line('Jenis Surat: ' . $jenisSurat)
            ->line('Nomor Pengajuan: ' . $nomorPengajuan)
            ->line('Status Terbaru: ' . ucfirst($status))
            ->line($pesan);

        // Menampilkan alasan jika pengajuan ditolak
        if (
            $status === 'ditolak'
            && filled($surat->catatan_admin)
        ) {
            $mail->line(
                'Catatan Petugas: ' . $surat->catatan_admin
            );
        }

        // Informasi tambahan jika surat selesai
        if ($status === 'selesai') {
            if (filled($surat->nomor_surat)) {
                $mail->line(
                    'Nomor Surat: ' . $surat->nomor_surat
                );
            }

            $mail->line(
                'Silakan masuk ke website E-Surat Desa '
                . 'untuk melihat informasi pengajuan Anda.'
            );
        }

        return $mail
            ->salutation(
                "Hormat kami,\nPelayanan Surat Desa"
            );
    }
}
