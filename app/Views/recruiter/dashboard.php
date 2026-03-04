<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Dashboard Recruiter</title>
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
            <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
              <i class="icon-bell"></i>
              <?php if (session()->getFlashdata('notif')): ?>
                <span class="count bg-success"></span>
              <?php endif; ?>
            </a>

            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
              aria-labelledby="notificationDropdown">
              <?php if (session()->getFlashdata('notif')): ?>
                <a class="dropdown-item py-3 border-bottom">
                  <p class="mb-0 fw-medium float-start"><?= session()->getFlashdata('notif'); ?></p>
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
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
              <div class="dropdown-header text-center">
                <i class="mdi mdi-account-circle mdi-48px text-primary"></i>
                <p class="mb-1 mt-3 fw-semibold"><?= session('nama') ?></p>
                <p class="fw-light text-muted mb-0"><?= session('email') ?></p>
              </div>
              <a class="dropdown-item" href="<?= base_url('recruiter/profile') ?>">
                <i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i>
                My Profile
              </a>
              <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                <i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i>Log Out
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
            <a class="nav-link" href="<?= base_url('recruiter/dashboard') ?>">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('recruiter/lowongan') ?>">
              <i class="icon-briefcase menu-icon"></i>
              <span class="menu-title">Kelola Lowongan</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('recruiter/pelamar') ?>">
              <i class="icon-user menu-icon"></i>
              <span class="menu-title">Data Pelamar</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('recruiter/pencocokan') ?>">
              <i class="mdi mdi-check-decagram-outline menu-icon"></i>
              <span class="menu-title">Hasil Pencocokan</span>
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
      <!-- partial -->
      <div class="main-panel" style="width: 100%;">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-12">
              <div class="home-tab">
                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
                    <div class="row">
                      <!-- Total Lowongan -->
                      <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Total Lowongan</p>
                            <h3 class="rate-percentage mb-2"><?= $totalLowongan ?></h3>
                            <p class="text-success mt-1 mb-0" style="font-size: 0.6rem;">
                              <i class="mdi mdi-briefcase-outline me-1"></i> Semua lowongan yang diposting
                            </p>
                          </div>
                        </div>
                      </div>

                      <!-- Total Pelamar -->
                      <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Total Pelamar</p>
                            <h3 class="rate-percentage mb-2"><?= $totalPelamar ?></h3>
                            <p class="text-primary mt-1 mb-0" style="font-size: 0.6rem;">
                              <i class="mdi mdi-account-multiple-outline me-1"></i> Mahasiswa yang melamar
                            </p>
                          </div>
                        </div>
                      </div>

                      <!-- Pelamar Cocok -->
                      <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Pelamar Cocok</p>
                            <h3 class="rate-percentage mb-2"><?= $pelamarCocok ?></h3>
                            <p class="text-info mt-1 mb-0" style="font-size: 0.6rem;">
                              <i class="mdi mdi-check-decagram-outline me-1"></i> Dari hasil profile matching
                            </p>
                          </div>
                        </div>
                      </div>

                      <!-- Lowongan Aktif -->
                      <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <p class="statistics-title mb-1">Lowongan Aktif</p>
                            <h3 class="rate-percentage mb-2"><?= $lowonganAktif ?></h3>
                            <p class="text-warning mt-1 mb-0" style="font-size: 0.6rem;">
                              <i class="mdi mdi-calendar-clock me-1"></i> Masih terbuka untuk lamaran
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="card card-rounded mt-4">
                      <div class="card-body">
                        <div class="d-sm-flex justify-content-between align-items-start">
                          <div>
                            <h4 class="card-title card-title-dash">Lowongan yang Anda Buat</h4>
                          </div>
                          <div>
                            <a href="<?= base_url('recruiter/lowongan/tambah') ?>"
                              class="btn btn-primary btn-lg text-white mb-0 me-0" type="button">
                              <i class="mdi mdi-plus"></i> Buat Lowongan
                            </a>
                          </div>
                        </div>
                        <div id="carouselLowongan" class="carousel slide mt-4" data-bs-ride="carousel"
                          data-bs-touch="false">
                          <div class="carousel-inner" id="carousel-inner"> <?php if (!empty($lowonganList)): ?>
                              <?php foreach (array_chunk($lowonganList, 3) as $i => $group): ?>
                                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                  <div class="row"> <?php foreach ($group as $l): ?>
                                      <div class="col-md-4 mb-3">
                                        <div class="card h-100 border border-primary">
                                          <div class="card-body">
                                            <h6 class="fw-bold"><?= esc($l['posisi']) ?></h6>
                                            <p class="mb-1 text-muted"><i class="mdi mdi-office-building"></i>
                                              <?= esc($l['perusahaan']) ?></p>
                                            <p class="mb-1 text-muted"><i class="mdi mdi-map-marker"></i>
                                              <?= esc($l['lokasi']) ?></p>
                                            <p class="mb-1 text-muted"><i class="mdi mdi-calendar-clock"></i> Deadline:
                                              <?= date('d M Y', strtotime($l['deadline'])) ?>
                                            </p>
                                            <hr>
                                            <p class="small"> Pelamar: <b><?= $l['total_pelamar'] ?></b> | Cocok: <b
                                                class="text-success"><?= $l['total_cocok'] ?></b> </p> <a
                                              href="<?= base_url('recruiter/lowongan/detail/' . $l['id_lowongan']) ?>"
                                              class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                          </div>
                                        </div>
                                      </div> <?php endforeach; ?>
                                  </div>
                                </div> <?php endforeach; ?> <?php else: ?>
                              <div class="carousel-item active">
                                <div class="card card-rounded p-4 text-center bg-light">
                                  <h5 class="text-muted">Belum ada lowongan yang Anda buat.</h5>
                                  <p>Silakan klik tombol "Buat Lowongan" untuk mulai menambahkan.</p>
                                </div>
                              </div> <?php endif; ?>
                          </div>
                          <button class="carousel-control-prev" type="button" data-bs-target="#carouselLowongan"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"
                              aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                          </button>
                          <button class="carousel-control-next" type="button" data-bs-target="#carouselLowongan"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2"
                              aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                          </button>
                        </div>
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
                                  <div>
                                    <h4 class="card-title card-title-dash">Hasil Pencocokan Terbaru</h4>
                                  </div>
                                  <div>
                                    <a href="<?= base_url('recruiter/pencocokan') ?>"
                                      class="btn btn-outline-primary btn-lg text-primary mb-0 me-0">
                                      <i class="mdi mdi-eye"></i> Lihat Semua
                                    </a>
                                  </div>
                                </div>
                                <div class="table-responsive w-100">
                                  <table class="table table-hover w-100">
                                    <thead>
                                      <tr>
                                        <th>Nama Pelamar</th>
                                        <th>Posisi Dilamar</th>
                                        <th>Hasil Kecocokan</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                      </tr>
                                    </thead>
                                    <tbody> <?php if (!empty($lamaranTerbaru)): ?>
                                        <?php foreach ($lamaranTerbaru as $row): ?>
                                          <tr>
                                            <td><?= esc($row['nama_mahasiswa']) ?></td>
                                            <td><?= esc($row['posisi']) ?></td>
                                            <?php
                                            $skor = $row['skor_kecocokan'];
                                            $warna = match (true) {
                                              $skor >= 80 => 'bg-success text-white',      // Sangat cocok
                                              $skor >= 60 => 'bg-warning text-dark',       // Cukup cocok
                                              $skor >= 30 => 'bg-info text-white',         // Kurang cocok
                                              default => 'bg-secondary text-white'     // Tidak cocok (seharusnya tidak tampil karena > 0)
                                            };
                                            ?>
                                            <td><span class="badge <?= $warna ?>"><?= $skor ?>%</span></td>
                                            <td><?= date('d M Y', strtotime($row['tanggal_lamar'])) ?></td>
                                            <td>
                                              <?php $status = strtolower($row['status']);
                                              $badge = match ($status) { 'menunggu' => 'badge-opacity-warning', 'diterima' => 'badge-opacity-success', 'ditolak' => 'badge-opacity-danger', default => 'badge-opacity-secondary'}; ?>
                                              <span class="badge <?= $badge ?>"><?= ucfirst($row['status']) ?></span>
                                            </td>
                                            <td>
                                              <a href="<?= base_url('recruiter/pelamar/' . $row['id_mahasiswa'] . '/' . $row['id_lowongan']) ?>"
                                                class="btn btn-sm btn-outline-info">Lihat Detail</a>
                                            </td>
                                          </tr> <?php endforeach; ?> <?php else: ?>
                                        <tr>
                                          <td colspan="5" class="text-center text-muted">Belum ada lamaran yang masuk.
                                          </td>
                                        </tr> <?php endif; ?>
                                    </tbody>
                                  </table>
                                </div>
                              </div> <!-- card-body -->
                            </div> <!-- card -->
                          </div> <!-- col-12 -->
                        </div> <!-- row -->
                      </div>
                    </div>
                    <!-- partial:partials/_footer.html -->
                    <footer class="footer">
                      <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="d-block w-100 text-center mt-1 mt-sm-0">Copyright © 2023. All rights
                          reserved.</span>
                      </div>
                    </footer>
                    <!-- partial -->
                  </div>
                  <!-- main-panel ends -->
                </div>
                <!-- page-body-wrapper ends -->
              </div>
              <!-- container-scroller -->
              <!-- plugins:js -->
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
              <!-- endinject -->
            </div> <!-- content-wrapper -->
          </div> <!-- main-panel -->
        </div> <!-- page-body-wrapper -->
      </div> <!-- container-scroller -->
    </div>
  </div>
  </div>
  </div>
  <style>
    .table-responsive {
      overflow-x: auto;
      width: 100% !important;

    }

    .table {
      min-width: 900px;
      width: 100% !important;

      /* Atau sesuaikan dengan kebutuhan */
    }

    .main-panel {
      width: 100% !important;
    }

    .content-wrapper {
      width: 100% !important;
    }

    .carousel-control-prev,
    .carousel-control-next {
      width: 3rem;
      /* kecilkan area klik panah */
      height: 3rem;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1;
      /* jangan terlalu tinggi */
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-size: 1.5rem;
    }

    .carousel .card a.btn {
      position: relative;
      z-index: 5;
      /* pastikan tombol di atas panah carousel */
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const minimizeBtn = document.querySelector('[data-bs-toggle="minimize"]');
      const offcanvasBtn = document.querySelector('[data-toggle="offcanvas"]');
      const navbarBtn = document.querySelector('.navbar-toggler');

      const triggerResizeAndRepaint = () => {
        setTimeout(() => {
          window.dispatchEvent(new Event('resize'));

          const wrapper = document.querySelector('.content-wrapper');
          if (wrapper) {
            wrapper.style.display = 'none';
            wrapper.offsetHeight; // force reflow
            wrapper.style.display = '';
          }
        }, 300); // delay sesuai animasi sidebar
      };

      if (minimizeBtn) minimizeBtn.addEventListener('click', triggerResizeAndRepaint);
      if (offcanvasBtn) offcanvasBtn.addEventListener('click', triggerResizeAndRepaint);
      if (navbarBtn) navbarBtn.addEventListener('click', triggerResizeAndRepaint);
    });
  </script>


</body>

</html>