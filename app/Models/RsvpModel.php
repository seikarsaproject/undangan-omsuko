<?php

namespace App\Models;

use CodeIgniter\Model;

class RsvpModel extends Model
{
    protected $table            = 'rsvp_tamu'; // Pastikan namanya rsvp_tamu
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['tamu_id', 'nama_pengisi', 'kehadiran', 'pesan'];
    protected $useTimestamps    = false; // Karena kita pakai DEFAULT current_timestamp() di DB

    public function getPesanByTamuId($tamu_id)
    {
        return $this->where('tamu_id', $tamu_id)->orderBy('created_at', 'DESC')->findAll();
    }
}