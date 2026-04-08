<?php

namespace App\Controllers;

use App\Models\TamuModel;
use App\Models\RsvpModel;

class Undangan extends BaseController
{
    protected $tamuModel;
    protected $rsvpModel;

    public function __construct()
    {
        $this->tamuModel = new TamuModel();
        $this->rsvpModel = new RsvpModel();
    }

    public function index($slug = null)
    {
        if ($slug === null) {
            return view('errors/html/error_404', ['message' => 'Tamu tidak ditemukan.']);
        }

        $tamu = $this->tamuModel->getTamuBySlug($slug);

        if (!$tamu) {
            return view('errors/html/error_404', ['message' => 'Link undangan tidak valid atau sudah dinonaktifkan.']);
        }

        $daftarPesan = $this->rsvpModel->getPesanByTamuId($tamu['id']);

        $data = [
            // UPDATE JUDUL & DRAF PESAN WA (UDAH DISESUAIKAN)
            'title'       => 'Undangan Eksklusif Milad ke-12 PUSKOM PATI',
            'tamu'        => $tamu,
            'daftarPesan' => $daftarPesan,
            'wa_message'  => "Yth. Ketua {$tamu['nama_komunitas']},\n\nAssalamu'alaikum Wr. Wb.\n\nDengan hormat, kami mengundang perwakilan rombongan {$tamu['nama_komunitas']} untuk hadir dalam acara sakral kami: *Milad ke-12 PUSKOM PATI & Halal Bihalal*.\n\nDetail lengkap acara dan konfirmasi kehadiran dapat diakses melalui link undangan digital eksklusif berikut:\n\n" . base_url('undangan/' . $slug) . "\n\nKehadiran dan doa restu Bapak/Ibu/Saudara/i sangat berarti bagi kami.\n\nWassalamu'alaikum Wr. Wb.\n\n*Panitia Milad 12 PUSKOM PATI*"
        ];

        return view('undangan', $data);
    }

    public function kirimRsvp()
    {
        // ... (fungsi kirimRsvp tetep sama, nggak ada perubahan)
    }
}