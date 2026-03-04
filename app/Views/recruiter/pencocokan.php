<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card card-rounded">
      <div class="card-body">
        <h1 class="card-title mb-4">Hasil Pencocokan Magang</h1>

        <!-- Filter & per page -->
        <form method="get" class="row g-3 mb-3">
  <div class="col-auto">
    <label for="skor_min" class="form-label small">Skor minimal</label>
    <input type="number" name="skor_min" id="skor_min" class="form-control form-control-sm"
           value="<?= esc($skor_min) ?>" min="0" max="100" onchange="this.form.submit()">
  </div>
</form>


        <?php if (!empty($hasil)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>Nama Mahasiswa</th>
                  <th>Domisili</th>
                  <th>Posisi</th>
                  <th>Perusahaan</th>
                  <th>Skor</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($hasil as $row): ?>
                  <tr>
                    <td><?= esc($row['nama_mahasiswa']) ?></td>
                    <td><?= esc($row['domisili']) ?></td>
                    <td><?= esc($row['posisi']) ?></td>
                    <td><?= esc($row['perusahaan']) ?></td>
                    <td>
                      <span class="badge 
                        <?= $row['skor'] >= 80 ? 'bg-success' : 
                            ($row['skor'] >= 60 ? 'bg-warning text-dark' : 
                            ($row['skor'] >= 30 ? 'bg-info text-white' : 'bg-secondary')) ?>">
                        <?= $row['skor'] ?>%
                      </span>
                    </td>
                    <td>
                      <form method="post" action="<?= base_url('recruiter/update_status_lamaran') ?>">
                        <input type="hidden" name="id_mahasiswa" value="<?= $row['id_mahasiswa'] ?>">
                        <input type="hidden" name="id_lowongan" value="<?= $row['id_lowongan'] ?>">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                          <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                          <option value="Diterima" <?= $row['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                          <option value="Ditolak" <?= $row['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                      </form>
                    </td>
                    <td>
                      <a href="<?= base_url('recruiter/pelamar/' . $row['id_mahasiswa'] . '/' . $row['id_lowongan']) ?>"
                         class="btn btn-sm btn-outline-primary">Lihat Profil</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

                  <!-- Pagination & PerPage -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <form method="get" class="d-flex align-items-center">
            <select name="perPage" class="form-select form-select-sm me-2" onchange="this.form.submit()">
              <option value="10" <?= $perPage == 10 ? 'selected' : '' ?>>10</option>
              <option value="20" <?= $perPage == 20 ? 'selected' : '' ?>>20</option>
              <option value="50" <?= $perPage == 50 ? 'selected' : '' ?>>50</option>
            </select>
           <span class="small">data per halaman</span>
            <input type="hidden" name="skor_min" value="<?= esc($skor_min) ?>">
          </form>

          <nav>
            <ul class="pagination pagination-sm mb-0">
              <?php
              $totalPages = ceil($total / $perPage);
              for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                  <a class="page-link" href="<?= base_url('recruiter/pencocokan') . '?page=' . $i . '&perPage=' . $perPage . '&skor_min=' . $skor_min ?>">
                    <?= $i ?>
                  </a>
                </li>
              <?php endfor; ?>
            </ul>
          </nav>

          <div>
            <small>
              Menampilkan <?= $start + 1 ?> - <?= min($start + $perPage, $total) ?> dari <?= $total ?> data
            </small>
          </div>
        </div>

        <?php else: ?>
          <div class="alert alert-info mt-3">Belum ada hasil pencocokan atau lamaran.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
