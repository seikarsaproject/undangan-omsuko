<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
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

        // --- INI DIA YANG HILANG SAYANG! ---
        // Tarik data pesan dari database berdasarkan ID tamu
        $daftarPesan = $this->rsvpModel->getPesanByTamuId($dataTamu['id']);

        // Siapkan data untuk dikirim ke view
        $data = [
            'title'       => 'Undangan Spesial - ' . $dataTamu['nama_komunitas'],
            'tamu'        => $dataTamu,
            'daftarPesan' => $daftarPesan // Kirim daftar pesan ke view
        ];

        return view('undangan', $data);
    }

    public function daftarLink()
    {
        $tamuModel = new TamuModel();
        
        $data = [
            'title' => 'Admin - Daftar Link Undangan',
            'semua_tamu' => $tamuModel->findAll() // Mengambil semua data dari tabel tamu
        ];

        return view('admin_tamu', $data);
    }

    public function tambahTamu()
    {
        $tamuModel = new TamuModel();
        $nama = $this->request->getPost('nama_komunitas');
        
        // Generate slug otomatis (Mawar Pati -> mawar-pati)
        $slug = url_title($nama, '-', true);

        $tamuModel->save([
            'nama_komunitas' => $nama,
            'slug'           => $slug,
            'token'          => bin2hex(random_bytes(4)), // Token acak 8 karakter
            'status'         => 'aktif'
        ]);

        return redirect()->to('/rahasia-link-tamu')->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function kirimRsvp()
    {
        if ($this->request->isAJAX()) {
            $data = [
                'tamu_id'      => $this->request->getPost('tamu_id'),
                'nama_pengisi' => $this->request->getPost('nama_pengisi'),
                'kehadiran'    => $this->request->getPost('kehadiran'),
                'pesan'        => $this->request->getPost('pesan'),
            ];

            if ($this->rsvpModel->save($data)) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Konfirmasi berhasil dikirim! Matur nuwun, Lur.',
                    'data'    => $data
                ]);
            }
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal simpan ke database.']);
        }
    }
}