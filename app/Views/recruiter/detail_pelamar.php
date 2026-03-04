<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
  <h4>Detail Pelamar</h4>
  <p><strong>Nama:</strong> <?= esc($mahasiswa['nama']) ?></p>
  <p><strong>Email:</strong> <?= esc($mahasiswa['email']) ?></p>
  <p><strong>Domisili:</strong> <?= esc($mahasiswa['domisili']) ?></p>

  <hr>
  <h5>Skill Pelamar:</h5>
  <ul>
    <?php foreach ($skill as $s): ?>
      <li><?= esc($s['nama_skill']) ?> (Level <?= $s['level_skill'] ?>)</li>
    <?php endforeach; ?>
  </ul>

  <hr>
  <h5>Lamaran ke: <?= esc($lowongan['posisi']) ?> - <?= esc($lowongan['perusahaan']) ?></h5>
  <p><strong>Tanggal Lamar:</strong> <?= esc($lamaran['tanggal_lamar']) ?></p>
  <form method="post" action="<?= base_url('recruiter/update_status_lamaran') ?>">
  <input type="hidden" name="id_mahasiswa" value="<?= $lamaran['id_mahasiswa'] ?>">
  <input type="hidden" name="id_lowongan" value="<?= $lamaran['id_lowongan'] ?>">

  <label for="status"><strong>Status:</strong></label>
  <select name="status" id="status" class="form-select w-25 d-inline">
    <option value="Menunggu" <?= $lamaran['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
    <option value="Diterima" <?= $lamaran['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
    <option value="Ditolak" <?= $lamaran['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
  </select>
  <button type="submit" class="btn btn-primary btn-sm ms-2">Simpan</button>
</form>

  <a href="<?= base_url('recruiter/pelamar') ?>" class="btn btn-secondary mt-3">Kembali</a>
</div>

<?= $this->endSection() ?>
