<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Profil Saya</h4>
        <p class="card-description">Ubah data diri dan keterampilan Anda</p>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- FORM UTAMA PROFIL -->
        <form method="post" action="<?= base_url('mahasiswa/update_profil') ?>">
          <!-- Biodata -->
          <div class="form-group">
            <label for="inputNama">Nama</label>
            <input type="text" class="form-control" name="nama" id="inputNama" value="<?= esc($mahasiswa['nama']) ?>" required>
          </div>
          <div class="form-group">
            <label for="inputEmail">Email</label>
            <input type="email" class="form-control" name="email" id="inputEmail" value="<?= esc($mahasiswa['email']) ?>" required>
          </div>
          <div class="form-group">
            <label for="inputDomisili">Domisili</label>
            <select class="form-control" name="domisili" id="inputDomisili" required>
              <option value="">-- Pilih Kota --</option>
              <!-- diisi JS -->
            </select>
          </div>
          <div class="form-group">
            <label for="inputPassword">Password Baru</label>
            <input type="password" class="form-control" name="password" id="inputPassword" placeholder="Kosongkan jika tidak ingin mengubah">
          </div>

          <hr>
          <h5 class="mt-4">Keterampilan</h5>
          <div id="skill-wrapper">
            <?php foreach ($mahasiswaSkill as $s): ?>
              <div class="row mb-2 skill-item">
                <div class="col-md-6">
                  <select name="skill_id[]" class="form-control" required>
                    <option value="" disabled>-- Pilih Skill --</option>
                    <?php foreach ($skillList as $skill): ?>
                      <option value="<?= $skill['id_skill'] ?>" <?= $s['id_skill'] == $skill['id_skill'] ? 'selected' : '' ?>>
                        <?= esc($skill['nama_skill']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-3">
                  <select name="level_skill[]" class="form-control" required>
                    <option value="">-- Level --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <option value="<?= $i ?>" <?= $s['level_skill'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
                <div class="col-md-3">
                  <button type="button" class="btn btn-danger btn-sm remove-skill">Hapus</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <p class="text-muted small">Maksimal 5 skill.</p>
          <button type="button" id="add-skill" class="btn btn-outline-secondary btn-sm mb-2">+ Tambah Skill</button>
          <button type="button" class="btn btn-outline-info btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahSkill">+ Tambah Skill Baru</button>

          <hr>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <a href="<?= base_url('mahasiswa/dashboard') ?>" class="btn btn-light">Batal</a>
        </form>

        <!-- ✅ Modal DILETAKKAN DI LUAR FORM -->
        <form method="post" action="<?= base_url('mahasiswa/tambah_skill') ?>">
          <?= csrf_field() ?>
          <div class="modal fade" id="modalTambahSkill" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Tambah Skill Baru</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <label for="nama_skill">Nama Skill</label>
                  <input type="text" class="form-control" name="nama_skill" required>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Simpan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </div>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<!-- Script -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Load domisili
    fetch("<?= base_url('public/assets/data/kota_indonesia.json') ?>")
      .then(res => res.json())
      .then(data => {
        const select = document.getElementById('inputDomisili');
        const current = "<?= esc($mahasiswa['domisili']) ?>";
        data.forEach(kota => {
          const opt = document.createElement('option');
          opt.value = kota;
          opt.textContent = kota;
          if (kota === current) opt.selected = true;
          select.appendChild(opt);
        });
      });

    // Tambah skill dinamis
    $('#add-skill').on('click', function () {
      const count = $('#skill-wrapper .skill-item').length;
      if (count >= 5) {
        alert('Maksimal 5 skill.');
        return;
      }

      const newSkill = `
        <div class="row mb-2 skill-item">
          <div class="col-md-6">
            <select name="skill_id[]" class="form-control" required>
              <option value="" disabled selected>-- Pilih Skill --</option>
              <?php foreach ($skillList as $skill): ?>
                <option value="<?= $skill['id_skill'] ?>"><?= esc($skill['nama_skill']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select name="level_skill[]" class="form-control" required>
              <option value="">-- Level --</option>
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="col-md-3">
            <button type="button" class="btn btn-danger btn-sm remove-skill">Hapus</button>
          </div>
        </div>`;
      $('#skill-wrapper').append(newSkill);
    });

    // Hapus skill
    $('#skill-wrapper').on('click', '.remove-skill', function () {
      $(this).closest('.skill-item').remove();
    });
  });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= base_url('public/assets/vendors/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<?= $this->endSection() ?>