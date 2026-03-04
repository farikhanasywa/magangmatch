<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Profil Saya</h4>
        <p class="card-description">Ubah data profil recruiter</p>

        <?php if(session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form class="forms-sample" method="post" action="<?= base_url('recruiter/profile') ?>">
          <div class="form-group">
            <label for="inputNama">Nama</label>
            <input type="text" class="form-control" id="inputNama" name="nama" value="<?= esc($admin['nama']) ?>" placeholder="Nama" required>
          </div>

          <div class="form-group">
            <label for="inputEmail">Email address</label>
            <input type="email" class="form-control" id="inputEmail" name="email" value="<?= esc($admin['email']) ?>" placeholder="Email" required>
          </div>

          
          <div class="form-group">
            <label for="inputPassword">Password Baru</label>
            <input type="password" class="form-control" id="inputPassword" name="password" placeholder="Password">
          </div>

          <button type="submit" class="btn btn-primary me-2">Simpan</button>
          <a href="<?= base_url('recruiter/dashboard') ?>" class="btn btn-light">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
