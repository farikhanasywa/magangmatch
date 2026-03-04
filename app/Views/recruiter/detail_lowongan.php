<?= $this->extend('layout/template') ?>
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
            <li><?= esc($skill['nama_skill']) ?> - Level <?= $skill['level_dibutuhkan'] ?></li>
          <?php endforeach; ?>
        </ul>
        <hr>
        <h5>Pelamar</h5>
        <?php if (!empty($pelamarList)): ?>
          <ul>
            <?php foreach ($pelamarList as $p): ?>
              <li>
                <?= esc($p['nama']) ?> - <?= esc($p['email']) ?> |
                <?= date('d M Y', strtotime($p['tanggal_lamar'])) ?> |
                <strong><?= esc($p['status']) ?></strong>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted">Belum ada pelamar.</p>
        <?php endif; ?>
        <a href="<?= base_url('recruiter/lowongan') ?>" class="btn btn-secondary mt-3">Kembali</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
