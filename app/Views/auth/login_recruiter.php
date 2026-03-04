<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Recruiter </title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/feather/feather.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/ti-icons/css/themify-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/font-awesome/css/font-awesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/typicons/typicons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/simple-line-icons/css/simple-line-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') ?>">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="<?= base_url('public/assets/css/style.css') ?>">
    <!-- endinject -->
    <link rel="shortcut icon" href="<?= base_url('public/assets/images/favicon.png') ?>" />
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth px-0">
          <div class="row w-100 mx-0">
            <div class="col-lg-4 mx-auto">
              <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                <div class="brand-logo">
                  <a class="navbar-brand" href="<?= base_url('beranda') ?>"><span class="fw-bolder text-primary">MagangMatch</span></a>
                </div>
                <h4>Hai, Recruiter!</h4>
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
  <div class="alert alert-danger">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<h6 class="fw-light">Masuk untuk mengelola lowongan dan melihat pelamar.</h6>

              <form action="<?= base_url('auth/cekLoginRecruiter') ?>" method="post">

                  <div class="form-group">
                   <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
                  </div>
                  <div class="form-group">
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                  </div>
                  <div class="mt-3 d-grid gap-2">
                    <button type="submit" class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn">
  Login
</button>
                  </div>
                  <div class="my-2 d-flex justify-content-end">
</div>
                  <div class="mb-2 d-grid gap-2">
                  <a href="<?= base_url('auth/google/recruiter') ?>" class="btn btn-danger" >Login dengan Google</a>
                  </div>
                  <div class="text-center mt-4 fw-light"> Belum punya akun? <a href="<?= base_url('register-recruiter') ?>" class="text-primary">Register</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="<?= base_url('public/assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') ?>"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?= base_url('public/assets/js/off-canvas.js') ?>"></script>
    <script src="<?= base_url('public/assets/js/template.js') ?>"></script>
    <script src="<?= base_url('public/assets/js/settings.js') ?>"></script>
    <script src="<?= base_url('public/assets/js/hoverable-collapse.js') ?>"></script>
    <script src="<?= base_url('public/assets/js/todolist.js') ?>"></script>
    <!-- endinject -->
  </body>
</html>