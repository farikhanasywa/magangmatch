<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-rounded">
      <div class="card-body">
        <h4 class="card-title"><?= esc($lowongan['posisi']) ?> - <?= esc($lowongan['perusahaan']) ?></h4>
        <p><strong>Lokasi:</strong> <?= esc($lowongan['lokasi']) ?></p>
        <p><strong>Deadline:</strong> <?= date('d M Y', strtotime($lowongan['deadline'])) ?></p>
        <hr>

        <h5>Deskripsi</h5>
        <div><?= $lowongan['deskripsi'] ?></div>

        <hr>
        <h5>Skill Dibutuhkan</h5>
        <ul>
          <?php foreach ($skillList as $skill): ?>
            <li><?= esc($skill['nama_skill']) ?> - Level <?= esc($skill['level_dibutuhkan']) ?></li>
          <?php endforeach; ?>
        </ul>

        <hr>
        <hr>
        <h5>Skor Kecocokan Anda</h5>
        <p class="fw-bold fs-5"><?= number_format($skor, 2) ?>%</p>

       <?php
  $isExpired = strtotime($lowongan['deadline']) < strtotime(date('Y-m-d'));
?>

<?php if ($isExpired): ?>
    <!-- LOWONGAN SUDAH KADALUARSA -->
    <button class="btn btn-danger btn-sm" disabled>Lowongan Kadaluarsa</button>

<?php elseif ($sudahLamar): ?>
    <!-- SUDAH MELAMAR -->
    <button class="btn btn-success btn-sm" disabled>Sudah Dilamar</button>

<?php else: ?>
    <!-- MASIH AKTIF & BELUM MELAMAR -->
    <form method="post" action="<?= base_url('mahasiswa/lamar/' . $lowongan['id_lowongan']) ?>">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary btn-sm">Lamar Sekarang</button>
    </form>
<?php endif; ?>


        <a href="<?= base_url('mahasiswa/lowongan') ?>" class="btn btn-secondary btn-sm mt-3">Kembali</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>