<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card card-rounded">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h3 class="card-title">Data Pelamar</h3>
        </div>

        <!-- FILTER FORM -->
        <form method="get" class="row g-3 align-items-end mb-4">
          <div class="col-md-auto">
            <label for="keyword" class="form-label small mb-1">Cari Nama/Email</label>
            <input type="text" name="keyword" id="keyword" value="<?= esc($keyword) ?>" class="form-control form-control-sm" oninput="this.form.submit()">
          </div>

          <div class="col-md-auto">
            <label for="status" class="form-label small mb-1">Status Lamaran</label>
            <select name="status" id="status" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">Semua Status</option>
              <option value="Menunggu" <?= $status === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
              <option value="Diterima" <?= $status === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
              <option value="Ditolak" <?= $status === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
            </select>
          </div>

          <div class="col-md-auto">
            <label for="skor_min" class="form-label small mb-1">Skor Minimum</label>
            <input type="number" name="skor_min" id="skor_min" value="<?= esc($skor_min) ?>" class="form-control form-control-sm" min="0" max="100" onchange="this.form.submit()">
          </div>

          <div class="col-md-auto">
            <label for="tanggal_dari" class="form-label small mb-1">Tanggal Dari</label>
            <input type="date" name="tanggal_dari" id="tanggal_dari" value="<?= esc($tanggal_dari) ?>" class="form-control form-control-sm" onchange="this.form.submit()">
          </div>

          <div class="col-md-auto">
            <label for="tanggal_sampai" class="form-label small mb-1">Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="<?= esc($tanggal_sampai) ?>" class="form-control form-control-sm" onchange="this.form.submit()">
          </div>
        </form>

        <?php if (!empty($pelamarList)): ?>
          <div class="table-wrap">
            <table class="table table-hover table-striped">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Posisi</th>
                  <th>Perusahaan</th>
                  <th>Skor</th>
                  <th>Tanggal Lamar</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pelamarList as $row): ?>
                <tr>
                  <td><?= esc($row['nama_mahasiswa']) ?></td>
                  <td style="max-width: 180px; word-break: break-word;"><a href="mailto:<?= esc($row['email']) ?>"><?= esc($row['email']) ?></a></td>
                  <td><?= esc($row['posisi']) ?></td>
                  <td><?= esc($row['perusahaan']) ?></td>
                  <td>
                    <span class="badge <?= $row['skor'] >= 80 ? 'bg-success' : ($row['skor'] >= 60 ? 'bg-warning text-dark' : ($row['skor'] >= 30 ? 'bg-info' : 'bg-secondary')) ?>">
                      <?= $row['skor'] ?>%
                    </span>
                  </td>
                  <td><?= date('d M Y', strtotime($row['tanggal_lamar'])) ?></td>
                  <td>
                    <form method="post" action="<?= base_url('recruiter/update_status_lamaran') ?>">
                      <input type="hidden" name="id_mahasiswa" value="<?= $row['id_mahasiswa'] ?>">
                      <input type="hidden" name="id_lowongan" value="<?= $row['id_lowongan'] ?>">
                      <select name="status" class="form-select form-select-sm" style="min-width: 120px;" onchange="this.form.submit()">
                        <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="Diterima" <?= $row['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                        <option value="Ditolak" <?= $row['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                      </select>
                    </form>
                  </td>
                  <td>
                    <a href="<?= base_url('recruiter/pelamar/' . $row['id_mahasiswa'] . '/' . $row['id_lowongan']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- PAGINATION -->
         <!-- BOTTOM PAGINATION + INFO -->
<div class="row align-items-center mt-3">
  <div class="col-md-4">
    <form method="get" class="d-flex align-items-center gap-2">
      <select name="perPage" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        <?php foreach ([10, 20, 50] as $jumlah): ?>
          <option value="<?= $jumlah ?>" <?= $perPage == $jumlah ? 'selected' : '' ?>><?= $jumlah ?></option>
        <?php endforeach; ?>
      </select>
      <span class="small">data per halaman</span>

      <!-- Hidden inputs to preserve filter -->
      <?php foreach (['keyword','status','skor_min','tanggal_dari','tanggal_sampai'] as $key): ?>
        <?php if (!empty($_GET[$key])): ?>
          <input type="hidden" name="<?= $key ?>" value="<?= esc($_GET[$key]) ?>">
        <?php endif; ?>
      <?php endforeach; ?>
    </form>
  </div>

  <div class="col-md-4 text-center">
    <nav>
      <ul class="pagination pagination-sm justify-content-center mb-0">
        <?php
        $totalPages = ceil($total / $perPage);
        $baseParams = $_GET;
        for ($i = 1; $i <= $totalPages; $i++):
          $baseParams['page'] = $i;
          $url = current_url() . '?' . http_build_query($baseParams);
        ?>
        <li class="page-item <?= $page == $i ? 'active' : '' ?>">
          <a class="page-link" href="<?= $url ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>

  <div class="col-md-4 text-end small">
    <?php
      $from = $total == 0 ? 0 : ($page - 1) * $perPage + 1;
      $to = min($page * $perPage, $total);
    ?>
    Menampilkan <?= $from ?> – <?= $to ?> dari <?= $total ?> data
  </div>
</div>


        <?php else: ?>
          <div class="alert alert-info mb-0">Belum ada pelamar ditemukan.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<style>
  td {
    white-space: normal !important;
    word-wrap: break-word;
    vertical-align: middle;
  }
</style>

<?= $this->endSection() ?>
