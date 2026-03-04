<?php
namespace App\Models;

use CodeIgniter\Model;

class RecruiterModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    protected $allowedFields = ['nama', 'email', 'password'];

    //  Ambil total lowongan dari recruiter saat ini
    public function getTotalLowongan($id_admin)
    {
        return $this->db->table('lowongan')
            ->where('id_admin', $id_admin)
            ->countAllResults();
    }

    //  Ambil total pelamar dari lowongan milik recruiter saat ini
    public function getTotalPelamar($id_admin)
    {
        return $this->db->table('lamaran l')
            ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan')
            ->where('lo.id_admin', $id_admin)
            ->countAllResults();
    }

    //  Ambil total lowongan aktif (deadline belum lewat)
    public function getLowonganAktif($id_admin)
    {
        return $this->db->table('lowongan')
            ->where('id_admin', $id_admin)
            ->where('deadline >=', date('Y-m-d'))
            ->countAllResults();
    }

    //  Pelamar cocok 
    public function getPelamarCocok($id_admin)
{
    $db = \Config\Database::connect();
    $lamaran = $db->table('lamaran l')
        ->select('l.id_mahasiswa, l.id_lowongan')
        ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan')
        ->where('lo.id_admin', $id_admin)
        ->get()->getResultArray();

    $countCocok = 0;
    $rekom = new \App\Models\RekomendasiModel();

    foreach ($lamaran as $item) {
        $skor = $rekom->hitungSkorMahasiswaTerhadapLowongan($item['id_mahasiswa'], $item['id_lowongan']);
        if ($skor >= 60) {
            $countCocok++;
        }
    }

    return $countCocok;
}



    //  Ambil data recruiter berdasarkan ID
    public function getProfile($id_admin)
    {
        return $this->find($id_admin);
    }

    //  Update data profil recruiter
    public function updateProfile($id_admin, $data)
    {
        return $this->update($id_admin, $data);
    }
    public function getLowonganByAdmin($id_admin)
    {
        return $this->db->table('lowongan')
            ->where('id_admin', $id_admin)
            ->orderBy('deadline', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function getLamaranTerbaru($id_admin, $limit = 5)
{
    $db = \Config\Database::connect();
    $lamaran = $db->table('lamaran l')
        ->select('l.id_mahasiswa, l.id_lowongan, m.nama AS nama_mahasiswa, lo.posisi, l.tanggal_lamar, l.status, m.domisili, lo.lokasi')
        ->join('mahasiswa m', 'm.id_mahasiswa = l.id_mahasiswa')
        ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan')
        ->where('lo.id_admin', $id_admin)
        ->orderBy('l.tanggal_lamar', 'DESC')
        ->get()->getResultArray();

    $result = [];
    $rekom = new \App\Models\RekomendasiModel();

    foreach ($lamaran as $row) {
        $skor = $rekom->hitungSkorMahasiswaTerhadapLowongan($row['id_mahasiswa'], $row['id_lowongan']);
        if ($skor >= 60) { 
            $row['skor_kecocokan'] = $skor;
            $result[] = $row;
        }
    }

    return array_slice($result, 0, $limit);
}

    public function getStatistikLowonganByAdmin($id_admin)
{
    $db = \Config\Database::connect();
    $lowongan = $this->getLowonganByAdmin($id_admin);
    $result = [];

    $rekom = new \App\Models\RekomendasiModel();

    foreach ($lowongan as $l) {
        $id_lowongan = $l['id_lowongan'];

        $pelamar = $db->table('lamaran l')
            ->join('mahasiswa m', 'm.id_mahasiswa = l.id_mahasiswa')
            ->where('l.id_lowongan', $id_lowongan)
            ->get()->getResultArray();

        $totalPelamar = count($pelamar);
        $totalCocok = 0;

        foreach ($pelamar as $p) {
            $skor = $rekom->hitungSkorMahasiswaTerhadapLowongan($p['id_mahasiswa'], $id_lowongan);
            if ($skor >= 60) {
                $totalCocok++;
            }
        }

        $result[] = array_merge($l, [
            'total_pelamar' => $totalPelamar,
            'total_cocok' => $totalCocok
        ]);
    }

    return $result;
}

}