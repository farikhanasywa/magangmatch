<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<div class="container">
  <h3 class="mb-4">Rekomendasi Magang</h3>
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

  <?php if (empty($rekomendasi)): ?>
    <div class="alert alert-info">Belum ada rekomendasi tersedia untuk kamu.</div>
  <?php else: ?>
    <div class="row">
      <?php foreach ($rekomendasi as $item): ?>
        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title"><?= esc($item['posisi']) ?></h5>
              <p class="card-text">
                <strong>Perusahaan:</strong> <?= esc($item['perusahaan']) ?><br>
                <strong>Lokasi:</strong> <?= esc($item['lokasi']) ?><br>
                <strong>Skor Kecocokan:</strong> <?= esc($item['skor']) ?>
              </p>
             <a href="<?= base_url('mahasiswa/lowongan/' . $item['id_lowongan']) ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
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
        <option value="15" <?= $perPage == 15 ? 'selected' : '' ?>>15</option>
        <option value="30" <?= $perPage == 30 ? 'selected' : '' ?>>30</option>
        <option value="50" <?= $perPage == 60 ? 'selected' : '' ?>>60</option>
      </select>
      <span class="ms-2">data per halaman</span>
    </form>
  </div>

  <div>
    <small>Menampilkan <?= $start ?> – <?= $end ?> dari <?= $total ?> data</small>
  </div>
</div>

<nav class="mt-2">
  <ul class="pagination justify-content-center">
    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= $baseUrl . ($page - 1) ?>">« Previous</a>
    </li>

    <?php
      $maxPage = 7; // Tampilkan max 7 halaman terdekat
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

  // Auto-submit saat pilih domisili
  domisiliSelect.addEventListener('change', () => {
    domisiliSelect.form.submit();
  });

  // Auto-submit saat ketik search (on enter)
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
