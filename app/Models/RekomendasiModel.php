<?php  
namespace App\Models;

use CodeIgniter\Model;

class RekomendasiModel extends Model
{
    public function getSemuaRekomendasiUntukMahasiswa($id_mahasiswa) // menghasilkan daftar lowongan yg direkomendasikan untuk mhs tertentu berdasarkan skor
    {
        $db = \Config\Database::connect();
        //ambil data mhs
        $skillMahasiswa = $db->table('mahasiswa_skill')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->get()->getResultArray();
        $domisiliMahasiswa = $db->table('mahasiswa')
            ->select('domisili')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->get()->getRow('domisili');
            // ambil semua lowongan
        $lowonganList = $db->table('lowongan')->get()->getResultArray();
        $rekomendasi = [];

        foreach ($lowonganList as $lowongan) {
            $requiredSkills = $db->table('lowongan_skill') // ambil skill yang dibutuhkan lowongan
                ->where('id_lowongan', $lowongan['id_lowongan'])
                ->get()->getResultArray();
            $bobotGapTotal = 0;
            $jumlahKriteria = 0;

            foreach ($requiredSkills as $req) {
                $ditemukan = false;

                foreach ($skillMahasiswa as $mhsSkill) {
                    if ($mhsSkill['id_skill'] == $req['id_skill']) {
                        $gap = $mhsSkill['level_skill'] - $req['level_dibutuhkan']; // hitung gap
                        $bobotGap = match ($gap) { // konversi gap ke bobot
                            0 => 5,
                            -1, 1 => 4.5,
                            -2, 2 => 4,
                            -3, 3 => 3.5,
                            -4, 4 => 3,
                            default => 2
                        };
                        $bobotGapTotal += $bobotGap; 
                        $jumlahKriteria++;
                        $ditemukan = true;
                        break;
                    }
                }
                if (!$ditemukan) {
                    $bobotGapTotal += 1;
                    $jumlahKriteria++;
                }
            }

                    $CF = $jumlahKriteria > 0 ? $bobotGapTotal / $jumlahKriteria : 0; // hitung cf
                 $CF_Normalized = $CF / 5; // normalisasi cf
                 $SF = ($lowongan['lokasi'] === $domisiliMahasiswa) ? 1 : 0; // hitung sf
                  $skorAkhir = round((0.6* $CF_Normalized + 0.4 * $SF) * 100, 2); // hitung skor akhir 60:40
            if ($skorAkhir >= 60) { // filter rekomendasi yg lebih dr 60%
                $lowongan['skor'] = $skorAkhir;
                $rekomendasi[] = $lowongan;
            }
        }

        usort($rekomendasi, fn($a, $b) => $b['skor'] <=> $a['skor']); // perankingan
        return $rekomendasi;
    }
    public function hitungSkorUntukLowongan($id_mahasiswa, $id_lowongan) // menghitung nilai kecocokan satu mhs terhadap satu lowongan
{
    $db = \Config\Database::connect();
    $skillMahasiswa = $db->table('mahasiswa_skill')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getResultArray();
    $domisiliMahasiswa = $db->table('mahasiswa')
        ->select('domisili')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getRow('domisili');
    $lowongan = $db->table('lowongan')
        ->where('id_lowongan', $id_lowongan)
        ->get()->getRowArray();
    $requiredSkills = $db->table('lowongan_skill')
        ->where('id_lowongan', $id_lowongan)
        ->get()->getResultArray();
    $bobotGapTotal = 0;
    $jumlahKriteria = 0;

    foreach ($requiredSkills as $req) {
        $ditemukan = false;
        foreach ($skillMahasiswa as $mhsSkill) {
            if ($mhsSkill['id_skill'] == $req['id_skill']) {
                $gap = $mhsSkill['level_skill'] - $req['level_dibutuhkan'];
                $bobotGap = match ($gap) {
                    0 => 5,
                    -1, 1 => 4.5,
                    -2, 2 => 4,
                    -3, 3 => 3.5,
                    -4, 4 => 3,
                    default => 2
                };
                $bobotGapTotal += $bobotGap;
                $jumlahKriteria++;
                $ditemukan = true;
                break;
            }
        }

        if (!$ditemukan) {
            $bobotGapTotal += 1;
            $jumlahKriteria++;
        }
    }

    $CF = $jumlahKriteria > 0 ? $bobotGapTotal / $jumlahKriteria : 0;
    $CF_Normalized = $CF / 5;
    $SF = ($lowongan['lokasi'] === $domisiliMahasiswa) ? 1 : 0;
    return round((0.6 * $CF_Normalized + 0.4 * $SF) * 100, 2);
}
public function getSemuaSkorLowonganUntukMahasiswa($id_mahasiswa) //menghitung skor kecocokan mhs terhadap semmua lowongan tanpa filter dan tanpa rank rekomendasi
{
    $db = \Config\Database::connect();
    $skillMahasiswa = $db->table('mahasiswa_skill')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getResultArray();

    $domisiliMahasiswa = $db->table('mahasiswa')
        ->select('domisili')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getRow('domisili');

    $lowonganList = $db->table('lowongan')->get()->getResultArray();
    $skorList = [];

    foreach ($lowonganList as $lowongan) {
        $requiredSkills = $db->table('lowongan_skill')
            ->where('id_lowongan', $lowongan['id_lowongan'])
            ->get()->getResultArray();
        $bobotGapTotal = 0;
        $jumlahKriteria = 0;

        foreach ($requiredSkills as $req) {
            $ditemukan = false;
            foreach ($skillMahasiswa as $mhsSkill) {
                if ($mhsSkill['id_skill'] == $req['id_skill']) {
                    $gap = $mhsSkill['level_skill'] - $req['level_dibutuhkan'];
                    $bobotGap = match ($gap) {
                        0 => 5,
                        -1, 1 => 4.5,
                        -2, 2 => 4,
                        -3, 3 => 3.5,
                        -4, 4 => 3,
                        default => 2
                    };
                    $bobotGapTotal += $bobotGap;
                    $jumlahKriteria++;
                    $ditemukan = true;
                    break;
                }
            }

            if (!$ditemukan) {
                $bobotGapTotal += 1;
                $jumlahKriteria++;
            }
        }

        $CF = $jumlahKriteria > 0 ? $bobotGapTotal / $jumlahKriteria : 0;
        $CF_Normalized = $CF / 5;
        $SF = ($lowongan['lokasi'] === $domisiliMahasiswa) ? 1 : 0;
        $skorAkhir = round((0.6 * $CF_Normalized + 0.4 * $SF) * 100, 2);
        $skorList[$lowongan['id_lowongan']] = $skorAkhir;
    }

    return $skorList; 
}
public function hitungSkorMahasiswaTerhadapLowongan($id_mahasiswa, $id_lowongan) // menghitung skor kecocokan mhs terhadap 1 lowongan
{
    $db = \Config\Database::connect();
    $skillMahasiswa = $db->table('mahasiswa_skill')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getResultArray();
    $domisiliMahasiswa = $db->table('mahasiswa')
        ->select('domisili')
        ->where('id_mahasiswa', $id_mahasiswa)
        ->get()->getRow('domisili');
    $lowongan = $db->table('lowongan')
        ->where('id_lowongan', $id_lowongan)
        ->get()->getRowArray();
    $requiredSkills = $db->table('lowongan_skill')
        ->where('id_lowongan', $id_lowongan)
        ->get()->getResultArray();
    $bobotGapTotal = 0;
    $jumlahKriteria = 0;

    foreach ($requiredSkills as $req) {
        $ditemukan = false;

        foreach ($skillMahasiswa as $mhsSkill) {
            if ($mhsSkill['id_skill'] == $req['id_skill']) {
                $gap = $mhsSkill['level_skill'] - $req['level_dibutuhkan'];
                $bobotGap = match ($gap) {
                    0 => 5,
                    -1, 1 => 4.5,
                    -2, 2 => 4,
                    -3, 3 => 3.5,
                    -4, 4 => 3,
                    default => 2
                };
                $bobotGapTotal += $bobotGap;
                $jumlahKriteria++;
                $ditemukan = true;
                break;
            }
        }

        if (!$ditemukan) {
            $bobotGapTotal += 1;
            $jumlahKriteria++;
        }
    }

    $CF = $jumlahKriteria > 0 ? $bobotGapTotal / $jumlahKriteria : 0;
    $CF_Normalized = $CF / 5;
    $SF = ($lowongan['lokasi'] === $domisiliMahasiswa) ? 1 : 0;
    return round((0.6 * $CF_Normalized + 0.4 * $SF) * 100, 2);
}
}