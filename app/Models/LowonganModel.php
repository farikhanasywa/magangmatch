<?php

namespace App\Models;

use CodeIgniter\Model;

class LowonganModel extends Model
{
    protected $table = 'lowongan';
    protected $primaryKey = 'id_lowongan';
    protected $allowedFields = ['posisi', 'perusahaan', 'lokasi', 'deskripsi', 'deadline', 'id_admin'];

    public function get_all()
    {
        return $this->findAll();
    }
}
