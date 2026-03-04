<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'MagangMatch' ?></title>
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

    <!-- MAIN CONTENT -->
    <div class="container-fluid page-body-wrapper">
      
      <!-- SIDEBAR -->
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

      <!-- ISI HALAMAN -->
      <div class="main-panel">
        <div class="content-wrapper">
          <?= $this->renderSection('content') ?>
        </div>
        <!-- FOOTER -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
              Copyright © <?= date('Y') ?> MagangMatch.
            </span>
          </div>
        </footer>
      </div>
    </div>
  </div>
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
              <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
</body>
</html>
