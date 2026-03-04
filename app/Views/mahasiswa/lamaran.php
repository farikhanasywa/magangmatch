<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Riwayat Lamaran</h3>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Posisi</th>
                  <th>Perusahaan</th>
                  <th>Lokasi</th>
                  <th>Tanggal Lamar</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
  <?php if (empty($lamaran)): ?>
    <tr>
      <td colspan="5" class="text-center text-muted">
        Anda belum melamar lowongan apa pun.
      </td>
    </tr>
  <?php else: ?>
    <?php foreach ($lamaran as $l): ?>
      <tr>
        <td><?= esc($l['posisi']) ?></td>
        <td><?= esc($l['perusahaan']) ?></td>
        <td><?= esc($l['lokasi']) ?></td>
        <td><?= date('d-m-Y', strtotime($l['tanggal_lamar'])) ?></td>
        <td>
         <?php if ($l['status'] == 'Diterima'): ?>
  <span class="badge badge-success">Diterima</span>
<?php elseif ($l['status'] == 'Ditolak'): ?>
  <span class="badge badge-danger">Ditolak</span>
<?php elseif ($l['status'] == 'Menunggu'): ?>
  <span class="badge badge-warning">Menunggu</span>
<?php else: ?>
  <span class="badge badge-secondary">-</span>
<?php endif; ?>
<td>
  <a href="<?= base_url('mahasiswa/lowongan/' . $l['id_lowongan']) ?>" class="btn btn-info btn-sm">
    Detail
  </a>
</td>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php endif; ?>
</tbody>

            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
