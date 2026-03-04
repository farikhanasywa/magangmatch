<?php

namespace App\Controllers;
use App\Models\RecruiterModel;

class Recruiter extends BaseController
{
    public function dashboard()
    {
        $id_admin = session()->get('id_admin'); // Pastikan ini diset saat login
        $model = new RecruiterModel();

        $data = [
            'nama' => session()->get('nama'),
            'totalLowongan' => $model->getTotalLowongan($id_admin),
            'totalPelamar' => $model->getTotalPelamar($id_admin),
            'pelamarCocok' => $model->getPelamarCocok($id_admin),
            'lowonganAktif' => $model->getLowonganAktif($id_admin),
            'lowonganList' => $model->getStatistikLowonganByAdmin($id_admin),
            'lamaranTerbaru' => $model->getLamaranTerbaru($id_admin),
        ];

        return view('recruiter/dashboard', $data);
    }

    public function profile()
    {
        $id_admin = session()->get('id_admin');
        if (!$id_admin) {
            return redirect()->to('/login');
        }

        $model = new RecruiterModel();
        $admin = $model->find($id_admin);

        return view('recruiter/profile', ['admin' => $admin]);
    }

    public function updateProfile()
    {
        $id_admin = session()->get('id_admin');

        $model = new RecruiterModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        $model->update($id_admin, $data);
        session()->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('/recruiter/profile');
    }

    public function lowongan()
    {
        $id_admin = session()->get('id_admin');
        $request = \Config\Services::request();
        $db = \Config\Database::connect();

        $search = $request->getGet('search');
        $lokasi = $request->getGet('lokasi');
        $perPage = (int) ($request->getGet('perPage') ?? 10);
        $page = (int) ($request->getGet('page') ?? 1);
        $aktif = $request->getGet('aktif');
        $status = $request->getGet('status'); // ⬅️ ambil dari form

        $query = $db->table('lowongan')->where('id_admin', $id_admin);

        if (!empty($search)) {
            $query->groupStart()
                ->like('posisi', $search)
                ->orLike('perusahaan', $search)
                ->groupEnd();
        }

        if (!empty($lokasi)) {
            $query->where('lokasi', $lokasi);
        }
        if ($status === 'aktif') {
            $query->where('deadline >=', date('Y-m-d'));
        } elseif ($status === 'tidak_aktif') {
            $query->where('deadline <', date('Y-m-d'));
        }

        $total = $query->countAllResults(false); // tanpa reset
        $query->orderBy('id_lowongan', 'DESC')->limit($perPage, ($page - 1) * $perPage);
        $lowonganList = $query->get()->getResultArray();

        // Ambil semua lokasi unik dari lowongan yang pernah dibuat oleh recruiter ini
        $lokasiList = $db->table('lowongan')
            ->select('lokasi')
            ->where('id_admin', $id_admin)
            ->groupBy('lokasi')
            ->get()->getResultArray();

        return view('recruiter/lowongan', [
            'lowonganList' => $lowonganList,
            'search' => $search,
            'lokasi' => $lokasi,
            'lokasiList' => $lokasiList,
            'perPage' => $perPage,
            'page' => $page,
            'total' => $total,
            'status' => $status,
        ]);
    }

    public function tambahLowongan()
    {
        $db = \Config\Database::connect();
        $skillList = $db->table('skill')->get()->getResultArray();

        // ✅ Ambil kota dari file JSON
        $kotaPath = FCPATH . 'public/assets/data/kota_indonesia.json';
        $kotaList = file_exists($kotaPath) ? json_decode(file_get_contents($kotaPath), true) : [];

        return view('recruiter/tambah_lowongan', [
            'skillList' => $skillList,
            'kotaList' => $kotaList
        ]);
    }


    public function simpanLowongan()
    {
        $id_admin = session()->get('id_admin');


        $data = [
            'posisi' => $this->request->getPost('posisi'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'lokasi' => $this->request->getPost('lokasi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'deadline' => $this->request->getPost('deadline'),
            'id_admin' => $id_admin
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('lowongan');
        $builder->insert($data);

        // Ambil ID lowongan terakhir
        $id_lowongan = $db->insertID();

        // Simpan ke lowongan_skill
        $skills = $this->request->getPost('skill_id');
        $levels = $this->request->getPost('level_dibutuhkan');

        foreach ($skills as $i => $id_skill) {
            $db->table('lowongan_skill')->insert([
                'id_lowongan' => $id_lowongan,
                'id_skill' => $id_skill,
                'level_dibutuhkan' => $levels[$i]
            ]);
        }

        return redirect()->to(base_url('recruiter/lowongan'))->with('success', 'Lowongan berhasil ditambahkan.');
    }
    public function tambahSkillBaru()
    {
        $nama = $this->request->getPost('nama_skill');
        $db = \Config\Database::connect();
        $builder = $db->table('skill');

        // Cek apakah sudah ada
        $existing = $builder->where('nama_skill', $nama)->get()->getRow();
        if ($existing) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Sudah ada']);
        }

        $builder->insert(['nama_skill' => $nama]);
        $id = $db->insertID();

        return $this->response->setJSON(['status' => 'success', 'id' => $id, 'nama' => $nama]);
    }
    public function editLowongan($id)
    {
        $db = \Config\Database::connect();
        $lowongan = $db->table('lowongan')->where('id_lowongan', $id)->get()->getRowArray();
        $skillList = $db->table('skill')->get()->getResultArray();
        $kotaList = json_decode(file_get_contents(FCPATH . 'public/assets/data/kota_indonesia.json'), true);

        // Ambil skill yang sudah dipilih
        $lowonganSkills = $db->table('lowongan_skill')
            ->where('id_lowongan', $id)
            ->get()->getResultArray();

        return view('recruiter/edit_lowongan', [
            'lowongan' => $lowongan,
            'skillList' => $skillList,
            'lowonganSkills' => $lowonganSkills,
            'kotaList' => $kotaList
        ]);
    }
    public function hapusLowongan($id)
    {
        $db = \Config\Database::connect();

        // Hapus skill terkait dulu
        $db->table('lowongan_skill')->where('id_lowongan', $id)->delete();

        // Baru hapus lowongan-nya
        $db->table('lowongan')->where('id_lowongan', $id)->delete();

        return redirect()->to(base_url('recruiter/lowongan'))->with('success', 'Lowongan berhasil dihapus.');
    }
    public function updateLowongan($id)
    {
        $db = \Config\Database::connect();

        // Update data utama
        $data = [
            'posisi' => $this->request->getPost('posisi'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'lokasi' => $this->request->getPost('lokasi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'deadline' => $this->request->getPost('deadline')
        ];
        $db->table('lowongan')->where('id_lowongan', $id)->update($data);

        // Hapus skill lama & simpan ulang
        $db->table('lowongan_skill')->where('id_lowongan', $id)->delete();
        $skills = $this->request->getPost('skill_id');
        $levels = $this->request->getPost('level_dibutuhkan');

        foreach ($skills as $i => $id_skill) {
            $db->table('lowongan_skill')->insert([
                'id_lowongan' => $id,
                'id_skill' => $id_skill,
                'level_dibutuhkan' => $levels[$i]
            ]);
        }

        return redirect()->to(base_url('recruiter/lowongan'))->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function pelamar()
{
    $id_admin = session()->get('id_admin');
    if (!$id_admin) {
        return redirect()->to(base_url('login-recruiter'));
    }

    $request = \Config\Services::request();
    $db = \Config\Database::connect();

    // Ambil parameter filter & pagination
    $keyword = $request->getGet('keyword');
    $status = $request->getGet('status');
    $skor_min = $request->getGet('skor_min');
    $tanggal_dari = $request->getGet('tanggal_dari');
    $tanggal_sampai = $request->getGet('tanggal_sampai');
    $page = (int)($request->getGet('page') ?? 1);
    $perPage = (int)($request->getGet('perPage') ?? 10);

    // Query dasar: ambil semua pelamar untuk lowongan dari admin ini
    $builder = $db->table('lamaran l')
        ->select('l.*, m.nama as nama_mahasiswa, m.email, lo.posisi, lo.perusahaan, m.domisili, lo.lokasi')
        ->join('mahasiswa m', 'm.id_mahasiswa = l.id_mahasiswa')
        ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan')
        ->where('lo.id_admin', $id_admin);

    // Filter pencarian
    if (!empty($keyword)) {
        $builder->groupStart()
            ->like('m.nama', $keyword)
            ->orLike('m.email', $keyword)
            ->groupEnd();
    }

    if (!empty($status)) {
        $builder->where('l.status', $status);
    }

    if (!empty($tanggal_dari)) {
        $builder->where('l.tanggal_lamar >=', $tanggal_dari);
    }

    if (!empty($tanggal_sampai)) {
        $builder->where('l.tanggal_lamar <=', $tanggal_sampai);
    }

    $builder->orderBy('l.tanggal_lamar', 'DESC');
    $pelamarFull = $builder->get()->getResultArray();

    // Hitung skor untuk masing-masing pelamar
    $rekom = new \App\Models\RekomendasiModel();
foreach ($pelamarFull as &$row) {
    $row['skor'] = $rekom->hitungSkorMahasiswaTerhadapLowongan($row['id_mahasiswa'], $row['id_lowongan']);
}

    // Filter berdasarkan skor minimal
    if (!empty($skor_min)) {
        $pelamarFull = array_filter($pelamarFull, function ($row) use ($skor_min) {
            return $row['skor'] >= (float)$skor_min;
        });
    }

    // Pagination
    $pelamarFull = array_values($pelamarFull); // Reindex
    $total = count($pelamarFull);
    $start = ($page - 1) * $perPage;
    $pelamarSlice = array_slice($pelamarFull, $start, $perPage);

    return view('recruiter/pelamar', [
        'pelamarList' => $pelamarSlice,
        'keyword' => $keyword,
        'status' => $status,
        'skor_min' => $skor_min,
        'tanggal_dari' => $tanggal_dari,
        'tanggal_sampai' => $tanggal_sampai,
        'total' => $total,
        'perPage' => $perPage,
        'page' => $page
    ]);
}

   public function pencocokan()
{
    $id_admin = session()->get('id_admin');
    if (!$id_admin) {
        return redirect()->to(base_url('login-recruiter'));
    }

    $request = \Config\Services::request();
    $db = \Config\Database::connect();

    $skor_min = $request->getGet('skor_min');
    $page = (int)($request->getGet('page') ?? 1);
    $perPage = (int)($request->getGet('perPage') ?? 10);

    // Ambil semua lamaran ke lowongan milik recruiter
    $lamaran = $db->table('lamaran l')
        ->select('l.*, m.nama as nama_mahasiswa, m.domisili, lo.posisi, lo.perusahaan, lo.lokasi, l.status')
        ->join('mahasiswa m', 'm.id_mahasiswa = l.id_mahasiswa')
        ->join('lowongan lo', 'lo.id_lowongan = l.id_lowongan')
        ->where('lo.id_admin', $id_admin)
        ->orderBy('l.tanggal_lamar', 'DESC')
        ->get()->getResultArray();

    $hasil = [];
    $rekom = new \App\Models\RekomendasiModel();

    foreach ($lamaran as $item) {
        $skor = $rekom->hitungSkorMahasiswaTerhadapLowongan($item['id_mahasiswa'], $item['id_lowongan']);
        if ($skor >= 60) {
            $item['skor'] = $skor;
            $hasil[] = $item;
        }
    }

    // Urutkan berdasarkan skor tertinggi
    usort($hasil, function ($a, $b) {
        return $b['skor'] <=> $a['skor'];
    });

    // Filter tambahan berdasarkan input skor minimal dari user (opsional)
    if (!empty($skor_min)) {
        $hasil = array_filter($hasil, function ($row) use ($skor_min) {
            return $row['skor'] >= (float)$skor_min;
        });
    }

    // Pagination manual
    $hasil = array_values($hasil); // reset index array
    $total = count($hasil);
    $start = ($page - 1) * $perPage;
    $lamaranSlice = array_slice($hasil, $start, $perPage);

    return view('recruiter/pencocokan', [
        'hasil' => $lamaranSlice,
        'skor_min' => $skor_min,
        'perPage' => $perPage,
        'page' => $page,
        'start' => $start,
        'total' => $total
    ]);
}

    public function detailLowongan($id)
    {
        $db = \Config\Database::connect();

        // Ambil data lowongan
        $lowongan = $db->table('lowongan')
            ->where('id_lowongan', $id)
            ->get()->getRowArray();

        if (!$lowongan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Lowongan tidak ditemukan.");
        }

        // Ambil skill yang dibutuhkan
        $skillList = $db->table('lowongan_skill ls')
            ->select('s.nama_skill, ls.level_dibutuhkan')
            ->join('skill s', 's.id_skill = ls.id_skill')
            ->where('ls.id_lowongan', $id)
            ->get()->getResultArray();

        // Ambil pelamar yang melamar
        $pelamar = $db->table('lamaran l')
            ->select('m.nama, m.email, l.tanggal_lamar, l.status')
            ->join('mahasiswa m', 'm.id_mahasiswa = l.id_mahasiswa')
            ->where('l.id_lowongan', $id)
            ->orderBy('l.tanggal_lamar', 'desc')
            ->get()->getResultArray();

        return view('recruiter/detail_lowongan', [
            'lowongan' => $lowongan,
            'skillList' => $skillList,
            'pelamarList' => $pelamar
        ]);
    }
    public function detailPelamar($id_mahasiswa, $id_lowongan)
    {
        $db = \Config\Database::connect();

        // Ambil data mahasiswa
        $mahasiswa = $db->table('mahasiswa')->where('id_mahasiswa', $id_mahasiswa)->get()->getRowArray();

        // Ambil skill mahasiswa
        $skill = $db->table('mahasiswa_skill ms')
            ->select('s.nama_skill, ms.level_skill')
            ->join('skill s', 's.id_skill = ms.id_skill')
            ->where('ms.id_mahasiswa', $id_mahasiswa)
            ->get()->getResultArray();

        // Ambil info lowongan yg dilamar
        $lowongan = $db->table('lowongan')->where('id_lowongan', $id_lowongan)->get()->getRowArray();

        // Ambil status lamaran
        $lamaran = $db->table('lamaran')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->where('id_lowongan', $id_lowongan)
            ->get()->getRowArray();

        return view('recruiter/detail_pelamar', [
            'mahasiswa' => $mahasiswa,
            'skill' => $skill,
            'lowongan' => $lowongan,
            'lamaran' => $lamaran
        ]);
    }
    public function update_status_lamaran()
    {
        $id_mahasiswa = $this->request->getPost('id_mahasiswa');
        $id_lowongan = $this->request->getPost('id_lowongan');
        $status = $this->request->getPost('status');

        $db = \Config\Database::connect();
        $db->table('lamaran')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->where('id_lowongan', $id_lowongan)
            ->update(['status' => $status]);

        // Gunakan redirect()->back() untuk kembali ke halaman asal (pelamar/pencocokan)
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }
}
