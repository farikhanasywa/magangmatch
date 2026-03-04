<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';

    protected $allowedFields = ['nama', 'email', 'password', 'domisili'];
    public function getRiwayatLamaran($id_mahasiswa)
{
    return $this->db->table('lamaran l')
        ->select('l.*, lo.posisi, lo.perusahaan, lo.lokasi, lo.deadline')
        ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan', 'left')
        ->where('l.id_mahasiswa', $id_mahasiswa)
        ->orderBy('l.tanggal_lamar', 'DESC')
        ->get()
        ->getResultArray();
}

}
