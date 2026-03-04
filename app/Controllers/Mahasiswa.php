<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\SkillModel;
use App\Models\RekomendasiModel;
use App\Models\LowonganModel;

class Mahasiswa extends BaseController
{
    public function dashboard()
    {
        $id = session()->get('id_mahasiswa');
        if (!$id)
            return redirect()->to(base_url('login'));

        $db = \Config\Database::connect();

        // Cek profil
        $hasProfile = $db->table('mahasiswa_skill')
            ->where('id_mahasiswa', $id)
            ->countAllResults() > 0;

        if (!$hasProfile) {
            session()->setFlashdata('notif', 'Silakan lengkapi profil Anda terlebih dahulu.');
            return redirect()->to(base_url('mahasiswa/isi_profil'));
        }

        // Statistik
        $totalLamaran = $db->table('lamaran')->where('id_mahasiswa', $id)->countAllResults();
        $totalDiterima = $db->table('lamaran')
            ->where('id_mahasiswa', $id)
            ->where('status', 'Diterima')
            ->countAllResults();

        // Rekomendasi
        $model = new \App\Models\RekomendasiModel();
        $semuaRekomendasi = $model->getSemuaRekomendasiUntukMahasiswa($id);
        $jumlahRekomendasiLayak = count($semuaRekomendasi);

        $topRekomendasi = array_slice($semuaRekomendasi, 0, 3);
        foreach ($topRekomendasi as &$rekom) {
    // Cek sudah melamar
    $cek = $db->table('lamaran')
        ->where('id_mahasiswa', $id)
        ->where('id_lowongan', $rekom['id_lowongan'])
        ->countAllResults();
    $rekom['sudahLamar'] = $cek > 0;

    // Tambah flag kedaluwarsa
    $rekom['isExpired'] = strtotime($rekom['deadline']) < strtotime(date('Y-m-d'));
}

        // Buat mapping id_lowongan => skor
        $skorMap = [];
        foreach ($semuaRekomendasi as $rek) {
            $skorMap[$rek['id_lowongan']] = $rek['skor'];
        }

        // Riwayat lamaran + skor
        $riwayatLamaran = $db->table('lamaran')
            ->select('lamaran.*, lowongan.posisi, lowongan.perusahaan, lowongan.lokasi')
            ->join('lowongan', 'lowongan.id_lowongan = lamaran.id_lowongan')
            ->where('lamaran.id_mahasiswa', $id)
            ->orderBy('lamaran.tanggal_lamar', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($riwayatLamaran as &$row) {
            $idLowongan = $row['id_lowongan'];
            $row['skor'] = isset($skorMap[$idLowongan]) ? $skorMap[$idLowongan] : 0;
        }

        return view('mahasiswa/dashboard', [
            'nama' => session()->get('nama'),
            'email' => session()->get('email'),
            'totalRekomendasi' => $jumlahRekomendasiLayak, // ← GANTI INI
            'totalLamaran' => $totalLamaran,
            'totalDiterima' => $totalDiterima,
            'topRekomendasi' => $topRekomendasi,
            'riwayatLamaran' => $riwayatLamaran,
            'notif' => session()->getFlashdata('notif')
        ]);
    }


    public function profil_form()
    {
        $id = session()->get('id_mahasiswa');
        if (!$id)
            return redirect()->to(base_url('login'));

        $db = \Config\Database::connect();
        $mahasiswa = $db->table('mahasiswa')->where('id_mahasiswa', $id)->get()->getRowArray();
        $skillList = $db->table('skill')->get()->getResultArray();
        $mahasiswaSkill = $db->table('mahasiswa_skill')->where('id_mahasiswa', $id)->get()->getResultArray();

        return view('mahasiswa/profil', [
            'mahasiswa' => $mahasiswa,
            'skillList' => $skillList,
            'mahasiswaSkill' => $mahasiswaSkill
        ]);
    }

    public function update_profil()
    {
        $id = session()->get('id_mahasiswa');
        if (!$id)
            return redirect()->to(base_url('login'));

        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $domisili = $this->request->getPost('domisili');
        $password = $this->request->getPost('password');
        $skills = $this->request->getPost('skill_id');
        $levels = $this->request->getPost('level_skill');

        if (!$domisili) {
            return redirect()->back()->with('error', 'Pilih domisili terlebih dahulu.');
        }

        $updateData = [
            'nama' => $nama,
            'email' => $email,
            'domisili' => $domisili
        ];
        if ($password) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $db = \Config\Database::connect();
        $db->table('mahasiswa')->where('id_mahasiswa', $id)->update($updateData);

        // Update skills
        $db->table('mahasiswa_skill')->where('id_mahasiswa', $id)->delete();
        if ($skills && $levels) {
            foreach ($skills as $i => $skillId) {
                if ($i >= 5)
                    break;
                $db->table('mahasiswa_skill')->insert([
                    'id_mahasiswa' => $id,
                    'id_skill' => $skillId,
                    'level_skill' => $levels[$i]
                ]);
            }
        }

        return redirect()->to(base_url('mahasiswa/profil'))->with('success', 'Profil berhasil diperbarui.');
    }

    public function tambahSkill()
    {
        $nama_skill = $this->request->getPost('nama_skill');

        // Validasi (optional)
        if (!$nama_skill) {
            return $this->response->setStatusCode(400)->setBody('Nama skill kosong');
        }

        // Simpan ke tabel skill (jika belum ada)
        $skillModel = new SkillModel();
        $existing = $skillModel->where('nama_skill', $nama_skill)->first();
        if (!$existing) {
            $skillModel->insert(['nama_skill' => $nama_skill]);
        }

        return $this->response->setStatusCode(200)->setBody('Berhasil');
    }


    public function isi_profil()
{
    $id = session()->get('id_mahasiswa');
    if (!$id)
        return redirect()->to(base_url('login-mahasiswa'));// perbaikan biar tepat

    $db = \Config\Database::connect();

    $mahasiswa = $db->table('mahasiswa')->where('id_mahasiswa', $id)->get()->getRowArray();
    $skillList = $db->table('skill')->get()->getResultArray();

    return view('mahasiswa/isi_profil', [
        'skillList'  => $skillList,
        'mahasiswa'  => $mahasiswa  
    ]);
}

    public function simpan_profil()
{
    $id = session()->get('id_mahasiswa');
    if (!$id) return redirect()->to('/login-mahasiswa');

    $db = \Config\Database::connect();

    // Simpan domisili JIKA dikirim dari form (khusus login via Google)
    if ($this->request->getPost('domisili')) {
        $db->table('mahasiswa')->where('id_mahasiswa', $id)
           ->update(['domisili' => $this->request->getPost('domisili')]);
    }

    // Simpan skill (tetap seperti sebelumnya)
    $skill_id = $this->request->getPost('skill_id');
    $level    = $this->request->getPost('level_skill');

    if ($skill_id) {
        $db->table('mahasiswa_skill')->where('id_mahasiswa', $id)->delete();

        foreach ($skill_id as $i => $sk) {
            $db->table('mahasiswa_skill')->insert([
                'id_mahasiswa' => $id,
                'id_skill'     => $sk,
                'level_skill'  => $level[$i]
            ]);
        }
    }

    return redirect()->to('/mahasiswa/dashboard')->with('success','Profil berhasil disimpan.');
}

    public function rekomendasi()
    {
        $id_mahasiswa = session('id_mahasiswa');
        $model = new RekomendasiModel();

        // Ambil parameter GET
        $search = $this->request->getGet('search') ?? '';
        $domisili = $this->request->getGet('domisili') ?? '';
        $perPage = (int) ($this->request->getGet('perPage') ?? 15);
        $page = (int) ($this->request->getGet('page') ?? 1);

        // Ambil semua rekomendasi (belum difilter)
        $semuaRekomendasi = $model->getSemuaRekomendasiUntukMahasiswa($id_mahasiswa);

        // 🔍 Filter berdasarkan pencarian (posisi/perusahaan)
        if ($search) {
            $semuaRekomendasi = array_filter($semuaRekomendasi, function ($row) use ($search) {
                return stripos($row['posisi'], $search) !== false || stripos($row['perusahaan'], $search) !== false;
            });
        }

        // 🏠 Filter berdasarkan domisili (lokasi)
        if ($domisili) {
            $semuaRekomendasi = array_filter($semuaRekomendasi, function ($row) use ($domisili) {
                return strtolower($row['lokasi']) === strtolower($domisili);
            });
        }

        // 🔢 Pagination
        $total = count($semuaRekomendasi);
        $offset = ($page - 1) * $perPage;
        $rekomendasi = array_slice($semuaRekomendasi, $offset, $perPage);

        return view('mahasiswa/rekomendasi', [
            'rekomendasi' => $rekomendasi,
            'search' => $search,
            'domisili' => $domisili,
            'perPage' => $perPage,
            'page' => $page,
            'total' => $total
        ]);
    }
    public function lowongan()
    {
        $id_mahasiswa = session()->get('id_mahasiswa');

        $lowonganModel = new LowonganModel();
        $rekomendasiModel = new RekomendasiModel();

        // Ambil semua lowongan
        $lowonganList = $lowonganModel->get_all();

        // Ambil semua skor kecocokan dari RekomendasiModel
       $skorList = $rekomendasiModel->getSemuaSkorLowonganUntukMahasiswa($id_mahasiswa);

// Gabungkan skor ke setiap lowongan
foreach ($lowonganList as &$lowongan) {
    $id = $lowongan['id_lowongan'];
    $lowongan['skor'] = $skorList[$id] ?? 0;
}
        // Urutkan lowongan dari skor tertinggi ke terendah
        usort($lowonganList, fn($a, $b) => $b['id_lowongan'] <=> $a['id_lowongan']);
        $search = $this->request->getGet('search');
        if ($search) {
            $lowonganList = array_filter($lowonganList, function ($row) use ($search) {
                return stripos($row['posisi'], $search) !== false || stripos($row['perusahaan'], $search) !== false;
            });
        }

        // 🏠 Filter domisili
        $domisili = $this->request->getGet('domisili');
        if ($domisili) {
            $lowonganList = array_filter($lowonganList, function ($row) use ($domisili) {
                return strtolower($row['lokasi']) === strtolower($domisili);
            });
        }

        $perPage = (int) ($this->request->getGet('perPage') ?? 10);
        $page = (int) ($this->request->getGet('page') ?? 1);
        $total = count($lowonganList);

        // Pagination
        $offset = ($page - 1) * $perPage;
        $lowonganList = array_slice($lowonganList, $offset, $perPage);

        return view('mahasiswa/lowongan', [
            'lowongan' => $lowonganList,
            'search' => $this->request->getGet('search') ?? '',
            'domisili' => $this->request->getGet('domisili') ?? '',
            'perPage' => $perPage,
            'page' => $page,
            'total' => $total
        ]);
    }
    public function lamaran()
    {
        $id = session()->get('id_mahasiswa');
        if (!$id)
            return redirect()->to(base_url('login'));

        $db = \Config\Database::connect();

        // Ambil semua lamaran mahasiswa
        $query = $db->table('lamaran')
            ->select('lamaran.*, lowongan.posisi, lowongan.perusahaan, lowongan.lokasi')
            ->join('lowongan', 'lowongan.id_lowongan = lamaran.id_lowongan')
            ->where('lamaran.id_mahasiswa', $id)
            ->get();

        $lamaran = $query->getResultArray();

        return view('mahasiswa/lamaran', ['lamaran' => $lamaran]);
    }
    public function detail_lowongan($id)
    {
        $db = \Config\Database::connect();
        $lowongan = $db->table('lowongan')->where('id_lowongan', $id)->get()->getRowArray();

        if (!$lowongan) {
            return redirect()->to(base_url('mahasiswa/lowongan'))->with('error', 'Lowongan tidak ditemukan');
        }

        // Skill yang dibutuhkan
        $skillList = $db->table('lowongan_skill')
            ->select('skill.nama_skill, lowongan_skill.level_dibutuhkan, skill.id_skill')
            ->join('skill', 'skill.id_skill = lowongan_skill.id_skill')
            ->where('id_lowongan', $id)
            ->get()
            ->getResultArray();

        // Ambil skill mahasiswa
        $id_mahasiswa = session()->get('id_mahasiswa');
        $mahasiswaSkill = $db->table('mahasiswa_skill')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->get()
            ->getResultArray();

        // Buat map skill mahasiswa
        $skillMap = [];
        foreach ($mahasiswaSkill as $ms) {
            $skillMap[$ms['id_skill']] = $ms['level_skill'];
        }

        // Hitung skor kecocokan sederhana
        // Ambil skor dari RekomendasiModel
        $rekomModel = new \App\Models\RekomendasiModel();
        $skor = $rekomModel->hitungSkorUntukLowongan($id_mahasiswa, $id);


        // Cek apakah sudah melamar
        $sudahLamar = $db->table('lamaran')
            ->where('id_lowongan', $id)
            ->where('id_mahasiswa', $id_mahasiswa)
            ->countAllResults() > 0;

        return view('mahasiswa/detail_lowongan', [
            'lowongan' => $lowongan,
            'skillList' => $skillList,
            'skor' => $skor,
            'sudahLamar' => $sudahLamar
        ]);
    }
    public function lamar($id_lowongan)
    {
        $id_mahasiswa = session()->get('id_mahasiswa');
        $db = \Config\Database::connect();

        // Cek apakah sudah pernah melamar
        $cek = $db->table('lamaran')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->where('id_lowongan', $id_lowongan)
            ->get()
            ->getRow();

        if ($cek) {
            return redirect()->back()->with('error', 'Anda sudah melamar lowongan ini.');
        }

        $db->table('lamaran')->insert([
            'id_mahasiswa' => $id_mahasiswa,
            'id_lowongan' => $id_lowongan,
            'tanggal_lamar' => date('Y-m-d'),
            'status' => 'Menunggu'
        ]);

        return redirect()->to(base_url('mahasiswa/lamaran'))->with('success', 'Lamaran berhasil dikirim!');
    }

}
