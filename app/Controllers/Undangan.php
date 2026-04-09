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
        // Jika tidak ada nama komunitas di URL
        if ($slug === null) {
            return "<h1>Maaf, silakan gunakan link undangan eksklusif yang telah diberikan.</h1>";
        }

        $tamuModel = new TamuModel();
        
        // Gunakan fungsi dari TamuModel kamu yang udah nampilin status 'aktif'
        $dataTamu = $tamuModel->getTamuBySlug($slug);

        // Jika URL ngasal atau statusnya tidak aktif
        if (!$dataTamu) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Undangan Spesial - ' . $dataTamu['nama_komunitas'],
            'tamu'  => $dataTamu
        ];

        return view('undangan', $data);
    }

    // Fungsi tambahan untuk menangani kalau ada yang iseng cuma buka seikarsa.id doang
    public function kosong()
    {
        return "<h1>Maaf, silakan gunakan link undangan spesifik Anda.</h1>";
    }

    public function kirimRsvp()
    {
        // ... (fungsi kirimRsvp tetep sama, nggak ada perubahan)
    }
}