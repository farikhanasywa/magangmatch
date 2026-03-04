<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container">
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Daftar Lowongan</h3>
</div>
<!-- Filter dan Tombol Tambah -->
<div class="container mb-3 d-flex justify-content-between align-items-end flex-wrap gap-2">
  <form method="get" class="d-flex flex-wrap gap-2 align-items-end">
    <!-- Filter Status -->
    <div class="me-2">
      <label for="status" class="form-label small mb-1">Status Lowongan</label>
      <select name="status" id="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
        <option value="">Semua</option>
        <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="tidak_aktif" <?= $status === 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
      </select>
    </div>

    <!-- Filter Lokasi -->
    <div class="me-2">
      <label for="lokasi" class="form-label small mb-1">Filter Lokasi</label>
      <select name="lokasi" id="lokasi" class="form-select form-select-sm" style="width: 180px;" onchange="this.form.submit()">
        <option value="">Semua Lokasi</option>
      </select>
    </div>

    <!-- Pencarian -->
    <div class="me-2">
      <label for="search" class="form-label small mb-1">Pencarian</label>
      <input type="text" name="search" id="search" class="form-control form-control-sm" style="width: 200px;"
             placeholder="Cari posisi/perusahaan..." value="<?= esc($search) ?>">
    </div>
  </form>

  <!-- Tombol Tambah -->
  <div>
    <a href="<?= base_url('recruiter/lowongan/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Lowongan</a>
  </div>
</div>

  <?php if (!empty($lowonganList)): ?>
    <div class="table-responsive">
      <table class="table table-hover table-striped">
        <thead>
          <tr>
            <th>Posisi</th>
            <th>Perusahaan</th>
            <th>Lokasi</th>
            <th>Deadline</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lowonganList as $row): ?>
            <tr>
              <td><?= esc($row['posisi']) ?></td>
              <td><?= esc($row['perusahaan']) ?></td>
              <td><?= esc($row['lokasi']) ?></td>
              <td><?= date('d M Y', strtotime($row['deadline'])) ?></td>
              <td>
                <a href="<?= base_url('recruiter/lowongan/detail/' . $row['id_lowongan']) ?>" class="btn btn-sm btn-info">Detail</a>
                <a href="<?= base_url('recruiter/lowongan/edit/' . $row['id_lowongan']) ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="<?= base_url('recruiter/lowongan/hapus/' . $row['id_lowongan']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Belum ada lowongan yang Anda buat.</div>
  <?php endif; ?>

  <!-- Pagination info -->
  <?php
    $totalPages = $perPage > 0 ? ceil($total / $perPage) : 1;
    $start = ($page - 1) * $perPage + 1;
    $end = min($start + $perPage - 1, $total);
    $queryWithoutPage = $_GET;
    unset($queryWithoutPage['page']);
    $baseUrl = current_url() . '?' . http_build_query($queryWithoutPage) . '&page=';
  ?>
  <div class="d-flex justify-content-between align-items-center mt-4">
    <div class="d-flex align-items-center">
      <form method="get" class="me-3">
        <?php foreach ($_GET as $key => $val): ?>
          <?php if ($key != 'perPage') : ?>
            <input type="hidden" name="<?= esc($key) ?>" value="<?= esc($val) ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <select name="perPage" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
          <option value="10" <?= $perPage == 10 ? 'selected' : '' ?>>10</option>
          <option value="20" <?= $perPage == 20 ? 'selected' : '' ?>>20</option>
          <option value="30" <?= $perPage == 30 ? 'selected' : '' ?>>30</option>
        </select>
        <span class="ms-2">data per halaman</span>
      </form>
    </div>
    <div><small>Menampilkan <?= $start ?> – <?= $end ?> dari <?= $total ?> data</small></div>
  </div>

  <!-- Pagination -->
  <nav class="mt-2">
    <ul class="pagination justify-content-center">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= $baseUrl . ($page - 1) ?>">« Previous</a>
      </li>
      <?php
        $maxPage = 7;
        $startPage = max(1, $page - 3);
        $endPage = min($totalPages, $startPage + $maxPage - 1);
        if ($endPage - $startPage < $maxPage - 1) {
            $startPage = max(1, $endPage - $maxPage + 1);
        }
        for ($i = $startPage; $i <= $endPage; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= $baseUrl . $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <?php if ($endPage < $totalPages): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <li class="page-item">
          <a class="page-link" href="<?= $baseUrl . $totalPages ?>"><?= $totalPages ?></a>
        </li>
      <?php endif; ?>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= $baseUrl . ($page + 1) ?>">Next »</a>
      </li>
    </ul>
  </nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const lokasiSelect = document.getElementById('lokasi');
  const currentLokasi = "<?= esc($lokasi) ?>";

  fetch("<?= base_url('public/assets/data/kota_indonesia.json') ?>")
    .then(response => response.json())
    .then(data => {
      lokasiSelect.innerHTML = '<option value="">Semua Lokasi</option>';
      data.forEach(kota => {
        const opt = document.createElement('option');
        opt.value = kota;
        opt.textContent = kota;
        if (kota === currentLokasi) opt.selected = true;
        lokasiSelect.appendChild(opt);
      });
    });
});
</script>

<?= $this->endSection() ?>
