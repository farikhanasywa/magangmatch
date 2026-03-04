<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<div class="container">
  <h3 class="mb-4">Daftar Lowongan</h3>

  <!-- Filter dan Search -->
  <div class="container mb-3">
    <form method="get" class="d-flex flex-wrap gap-2 align-items-end">

      <!-- Filter Domisili -->
      <div class="me-2">
        <label for="domisili" class="form-label small mb-1">Filter Domisili</label>
        <select name="domisili" id="domisili" class="form-select form-select-sm" style="width: 180px;">
          <option value="">Semua Domisili</option>
        </select>
      </div>

      <!-- Pencarian -->
      <div class="me-2">
        <label for="search" class="form-label small mb-1">Pencarian</label>
        <input type="text" name="search" id="search" class="form-control form-control-sm" style="width: 200px;"
               placeholder="Cari posisi/perusahaan..." value="<?= esc($search) ?>">
      </div>
    </form>
  </div>

  <?php if (empty($lowongan)): ?>
    <div class="alert alert-info">Tidak ada lowongan yang ditemukan.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Posisi</th>
            <th>Perusahaan</th>
            <th>Lokasi</th>
            <th>Deadline</th>
            <th><i class="icon-star"></i> Skor</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lowongan as $l): ?>
            <?php
              $skor = $l['skor'];
              $warna = match (true) {
                  $skor >= 80 => 'bg-success text-white',
                  $skor >= 60 => 'bg-warning text-dark',
                  $skor >= 30 => 'bg-info text-white',
                  default => 'bg-secondary text-white'
              };
            ?>
            <tr>
              <td><?= esc($l['posisi']) ?></td>
              <td><?= esc($l['perusahaan']) ?></td>
              <td><?= esc($l['lokasi']) ?></td>
              <td><?= esc($l['deadline']) ?></td>
              <td><span class="badge <?= $warna ?>"><?= number_format($skor, 2) ?>%</span></td>
              <td><a href="<?= base_url('mahasiswa/lowongan/' . $l['id_lowongan']) ?>" class="btn btn-info btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <!-- Pagination info -->
  <?php
    $totalPages = ceil($total / $perPage);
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

    <div>
      <small>Menampilkan <?= $start ?> – <?= $end ?> dari <?= $total ?> data</small>
    </div>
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
  const domisiliSelect = document.getElementById('domisili');
  const currentDomisili = "<?= esc($domisili) ?>";

  fetch("<?= base_url('public/assets/data/kota_indonesia.json') ?>")
    .then(response => response.json())
    .then(data => {
      data.forEach(kota => {
        const opt = document.createElement('option');
        opt.value = kota;
        opt.textContent = kota;
        if (kota === currentDomisili) opt.selected = true;
        domisiliSelect.appendChild(opt);
      });
    });

  domisiliSelect.addEventListener('change', () => domisiliSelect.form.submit());
  const searchInput = document.getElementById('search');
  searchInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      searchInput.form.submit();
    }
  });
});
</script>

<?= $this->endSection() ?>
