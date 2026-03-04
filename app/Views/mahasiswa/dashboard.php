<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Dashboard Mahasiswa</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/feather/feather.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/ti-icons/css/themify-icons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/font-awesome/css/font-awesome.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/typicons/typicons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/simple-line-icons/css/simple-line-icons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/css/vendor.bundle.base.css') ?>">
  <link rel="stylesheet"
    href="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') ?>">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css') ?>">
  <link rel="stylesheet" type="text/css" href="<?= base_url('public/assets/js/select.dataTables.min.css') ?>">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?= base_url('public/assets/css/style.css') ?>">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?= base_url('public/assets/images/favicon.png') ?>" />
</head>

<body class="with-welcome-text">
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
            <span class="icon-menu"></span>
          </button>
        </div>
        <div class="brand-logo">
          <a class="navbar-brand brand-logo" href="<?= base_url('beranda') ?>">
            <span class="fw-bolder text-primary fs-5 d-none d-lg-inline">MagangMatch</span>
          </a>
          <a class="navbar-brand brand-logo-mini" href="<?= base_url('beranda') ?>">
            <span class="fw-bolder text-primary fs-5 d-inline d-lg-none">M</span>
          </a>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-top">
        <ul class="navbar-nav">
          <h1 class="welcome-text fs-3">Welcome, <span class="text-black fw-bold"><?= esc($nama) ?></span></h1>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item d-none d-lg-block">
            <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
              <span class="input-group-addon input-group-prepend border-right">
                <span class="icon-calendar input-group-text calendar-icon"></span>
              </span>
              <input type="text" class="form-control">
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="icon-bell"></i>
              <?php if (session()->getFlashdata('notif')): ?>
                <span class="count bg-success"></span>
              <?php endif; ?>
            </a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list pb-0"
              aria-labelledby="notificationDropdown">
              <?php if (session()->getFlashdata('notif')): ?>
                <a class="dropdown-item py-3 border-bottom">
                  <p class="mb-0 fw-medium"><?= session()->getFlashdata('notif'); ?></p>
                </a>
              <?php else: ?>
                <a class="dropdown-item py-3 border-bottom text-center">
                  <p class="mb-0 fw-light">Tidak ada notifikasi</p>
                </a>
              <?php endif; ?>
            </div>
          </li>
          <li class="nav-item dropdown d-none d-lg-block user-dropdown">
            <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="mdi mdi-account-circle mdi-36px text-primary"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end navbar-dropdown" aria-labelledby="UserDropdown">
              <div class="dropdown-header text-center">
                <i class="mdi mdi-account-circle mdi-48px text-primary"></i>
                <p class="mb-1 mt-3 fw-semibold"><?= session('nama') ?></p>
                <p class="fw-light text-muted mb-0"><?= session('email') ?></p>
              </div>
              <a class="dropdown-item" href="<?= base_url('mahasiswa/profil') ?>">
                <i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i> Profil Saya
              </a>
              <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                <i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i> Log Out
              </a>
            </div>
          </li>

        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
          data-bs-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('mahasiswa/dashboard') ?>">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('mahasiswa/rekomendasi') ?>">
              <i class="icon-star menu-icon"></i>
              <span class="menu-title">Rekomendasi Magang</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('mahasiswa/lowongan') ?>">
              <i class="icon-briefcase menu-icon"></i>
              <span class="menu-title">Lowongan</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('mahasiswa/lamaran') ?>">
              <i class="icon-folder menu-icon"></i>
              <span class="menu-title">Riwayat Lamaran</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/logout') ?>">
              <i class="icon-power menu-icon"></i>
              <span class="menu-title">Logout</span>
            </a>
          </li>
        </ul>
      </nav>
      <div class="main-panel" style="width: 100%;">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-12">
              <div class="home-tab">
                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
                    <div class="row justify-content-center"> <!-- Rekomendasi -->
                      <div class="col-md-3 mx-2">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Rekomendasi Cocok</p>
                            <h3 class="rate-percentage mb-2"><?= $totalRekomendasi ?></h3>
                            <p class="text-success mt-1 mb-0" style="font-size: 0.6rem;"> <i
                                class="mdi mdi-briefcase-check me-1"></i> Berdasarkan profil Anda </p>
                          </div>
                        </div>
                      </div> <!-- Lamaran Dikirim -->
                      <div class="col-md-3 mx-2">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Lamaran Dikirim</p>
                            <h3 class="rate-percentage mb-2"><?= $totalLamaran ?></h3>
                            <p class="text-primary mt-1 mb-0" style="font-size: 0.6rem;"> <i
                                class="mdi mdi-send me-1"></i> Semua lamaran yang Anda kirim </p>
                          </div>
                        </div>
                      </div> <!-- Diterima -->
                      <div class="col-md-3 mx-2">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Diterima</p>
                            <h3 class="rate-percentage mb-2"><?= $totalDiterima ?></h3>
                            <p class="text-info mt-1 mb-0" style="font-size: 0.6rem;"> <i
                                class="mdi mdi-check-circle-outline me-1"></i> Lamaran yang lolos seleksi </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card card-rounded mt-4">
                      <div class="card-body">
                        <div class="d-sm-flex justify-content-between align-items-start">
                          <div>
                            <h4 class="card-title card-title-dash">Top 3 Rekomendasi Magang untuk Anda</h4>
                          </div>
                          <div>
                            <a href="<?= base_url('mahasiswa/rekomendasi') ?>"
                              class="btn btn-outline-primary btn-lg text-primary mb-0 me-0">
                              <i class="mdi mdi-magnify"></i> Lihat Semua
                            </a>
                          </div>
                        </div>

                        <?php if (!empty($topRekomendasi)): ?>
                          <div class="row mt-4">
                            <?php foreach ($topRekomendasi as $rekom): ?>
                              <div class="col-md-4 mb-3">
                                <div class="card h-100 border border-primary">
                                  <div class="card-body">
                                    <h6 class="fw-bold"><?= esc($rekom['posisi']) ?></h6>
                                    <p class="mb-1 text-muted"><i class="mdi mdi-office-building"></i>
                                      <?= esc($rekom['perusahaan']) ?></p>
                                    <p class="mb-1 text-muted"><i class="mdi mdi-map-marker"></i>
                                      <?= esc($rekom['lokasi']) ?></p>
                                    <p class="mb-1 text-muted"><i class="mdi mdi-chart-line"></i> Skor Kecocokan:
                                      <span class="badge bg-success"><?= number_format($rekom['skor'], 2) ?></span>
                                    </p>
                                    <hr>
                                    <?php
  $isExpired = strtotime($rekom['deadline']) < strtotime(date('Y-m-d'));
?>

<div class="d-flex justify-content-between">
  <a href="<?= base_url('mahasiswa/lowongan/' . $rekom['id_lowongan']) ?>"
    class="btn btn-sm btn-outline-primary">Detail</a>

  <?php if ($rekom['isExpired']): ?>
    <button class="btn btn-danger btn-sm" disabled>Kadaluarsa</button>
<?php elseif (!empty($rekom['sudahLamar'])): ?>
    <button class="btn btn-success btn-sm" disabled>Sudah Dilamar</button>
<?php else: ?>
    <form method="post" action="<?= base_url('mahasiswa/lamar/' . $rekom['id_lowongan']) ?>" class="d-inline">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary btn-sm">Lamar</button>
    </form>
<?php endif; ?>
</div>
                                  </div>
                                </div>
                              </div>
                            <?php endforeach; ?>
                          </div>
                        <?php else: ?>
                          <div class="card card-rounded p-4 text-center bg-light mt-4">
                            <h5 class="text-muted">Belum ada rekomendasi yang cocok untuk Anda saat ini.</h5>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <!-- Ringkasan Pelamar Terbaru -->
                        <div class="row mt-4">
                          <div class="col-12 stretch-card">
                            <div class="card card-rounded">
                              <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-start mb-3">
                                </div>
                                <div>
                                  <h4 class="card-title card-title-dash">Riwayat Lamaran</h4>
                                </div>
                                <div class="table-responsive w-100">
                                  <table class="table table-hover w-100">
                                    <thead>
                                      <tr>
                                        <th>Posisi</th>
                                        <th>Perusahaan</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th>Skor Kecocokan</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <?php foreach ($riwayatLamaran as $row): ?>
                                        <tr>
                                          <td><?= esc($row['posisi']) ?></td>
                                          <td><?= esc($row['perusahaan']) ?></td>
                                          <td><?= esc($row['tanggal_lamar']) ?></td>
                                          <td>
                                            <?php
                                            $status = $row['status'] ?? 'Menunggu';
                                            if ($status === 'Menunggu') {
                                              echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                                            } elseif ($status === 'Diterima') {
                                              echo '<span class="badge bg-success">Diterima</span>';
                                            } elseif ($status === 'Ditolak') {
                                              echo '<span class="badge bg-danger">Ditolak</span>';
                                            } else {
                                              echo '<span class="badge bg-secondary">-</span>';
                                            }
                                            ?>
                                          </td>
                                          <td><?= number_format($row['skor'], 2) ?>%</td>
                                        </tr>
                                      <?php endforeach; ?>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- jQuery (wajib sebelum plugin lain) -->
                  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                  <!-- Bootstrap dan plugin lainnya -->
                  <script src="<?= base_url('public/assets/vendors/js/vendor.bundle.base.js') ?>"></script>
                  <script
                    src="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') ?>"></script>
                  <!-- endinject -->
                  <!-- Plugin js for this page -->
                  <script src="<?= base_url('public/assets/vendors/chart.js/chart.umd.js') ?>"></script>
                  <script src="<?= base_url('public/assets/vendors/progressbar.js/progressbar.min.js') ?>"></script>
                  <!-- End plugin js for this page -->
                  <!-- inject:js -->
                  <script src="<?= base_url('public/assets/js/off-canvas.js') ?>"></script>
                  <script src="<?= base_url('public/assets/js/template.js') ?>"></script>
                  <script src="<?= base_url('public/assets/js/settings.js') ?>"></script>
                  <script src="<?= base_url('public/assets/js/hoverable-collapse.js') ?>"></script>
                  <script src="<?= base_url('public/assets/js/todolist.js') ?>"></script>
                  <!-- endinject -->
                  <!-- Custom js for this page-->
                  <script src="<?= base_url('public/assets/js/jquery.cookie.js') ?>" type="text/javascript"></script>
                  <script src="<?= base_url('public/assets/js/dashboard.js') ?>"></script>
                </div>
              </div>
              <!-- Inisialisasi datepicker -->
              <script>
                $(document).ready(function () {
                  $('#datepicker-popup').datepicker({
                    format: 'dd M yyyy',
                    todayHighlight: true,
                    autoclose: true
                  });
                });
              </script>
              <!-- SweetAlert2 CDN -->
              <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

              <?php if (!empty($notif)): ?>
                <script>
                  Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: '<?= esc($notif) ?>',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                  });
                </script>
              <?php endif; ?>
</body>