<?php
namespace App\Models;
use CodeIgniter\Model;

class TamuModel extends Model
{
    protected $table            = 'tamu';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_komunitas', 'slug', 'token', 'kuota', 'status'];

    public function getTamuBySlug($slug)
    {
        return $this->where('slug', $slug)->where('status', 'aktif')->first();
    }
}