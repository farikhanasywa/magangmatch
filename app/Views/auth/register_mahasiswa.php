<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Register Mahasiswa | MagangMatch</title>
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/feather/feather.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/ti-icons/css/themify-icons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/font-awesome/css/font-awesome.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/typicons/typicons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/simple-line-icons/css/simple-line-icons.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/vendors/css/vendor.bundle.base.css') ?>">
  <link rel="stylesheet"
    href="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/css/style.css') ?>">
  <link rel="shortcut icon" href="<?= base_url('public/assets/images/favicon.png') ?>" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-6 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo">
                <a class="navbar-brand" href="<?= base_url('beranda') ?>"><span
                    class="fw-bolder text-primary">MagangMatch</span></a>
              </div>
              <h4>Hai, Mahasiswa!</h4>
              <h6 class="fw-light">Isi data berikut untuk membuat akun.</h6>
              <form action="<?= base_url('auth/prosesRegisterMahasiswa') ?>" method="post" class="pt-3">
                <div class="form-group">
                  <input type="text" name="nama" class="form-control form-control-lg" placeholder="Nama" required>
                </div>
                <div class="form-group">
                  <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
                </div>
                <div class="form-group">
                  <select name="domisili" id="inputDomisili" class="form-control form-control-lg" required>
                    <option value="">-- Pilih Kota --</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="password" name="password" class="form-control form-control-lg" placeholder="Password"
                    required>
                </div>
                <div class="mt-3 d-grid gap-2">
                  <button type="submit" class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn">Daftar</button>
                </div>
                <div class="text-center mt-4 fw-light">Sudah punya akun? <a href="<?= base_url('login-mahasiswa') ?>"
                    class="text-primary">Login</a></div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('public/assets/vendors/js/vendor.bundle.base.js') ?>"></script>
  <script src="<?= base_url('public/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') ?>"></script>
  <script src="<?= base_url('public/assets/js/off-canvas.js') ?>"></script>
  <script src="<?= base_url('public/assets/js/template.js') ?>"></script>
  <script src="<?= base_url('public/assets/js/settings.js') ?>"></script>
  <script src="<?= base_url('public/assets/js/hoverable-collapse.js') ?>"></script>
  <script src="<?= base_url('public/assets/js/todolist.js') ?>"></script>
  <script> document.addEventListener('DOMContentLoaded', function () { fetch("<?= base_url('public/assets/data/kota_indonesia.json') ?>").then(response => response.json()).then(data => { const select = document.getElementById('inputDomisili'); data.forEach(kota => { const opt = document.createElement('option'); opt.value = kota; opt.textContent = kota; select.appendChild(opt); }); }).catch(err => console.error('Gagal memuat data kota:', err)); }); </script>
</body>

</html>