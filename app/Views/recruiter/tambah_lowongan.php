<?= $this->extend('layout/template') ?> <?= $this->section('content') ?>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card card-rounded">
            <div class="card-body">
                <h4 class="card-title">Tambah Lowongan Baru</h4>
                <form method="post" action="<?= base_url('recruiter/lowongan/simpan') ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label>Posisi</label>
                        <input type="text" class="form-control" name="posisi" required>
                    </div>

                    <div class="form-group">
                        <label>Perusahaan</label>
                        <input type="text" class="form-control" name="perusahaan" required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <select name="lokasi" class="form-control" required>
                            <option value="">-- Pilih Kota --</option>
                            <?php if (!empty($kotaList)): ?>
                                <?php foreach ($kotaList as $kota): ?>
                                    <option value="<?= esc($kota) ?>"><?= esc($kota) ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option disabled>Tidak ada data kota</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group"> <label>Deskripsi</label> <textarea class="form-control" name="deskripsi"
                            id="deskripsi" rows="6"></textarea></div>

                    <label>Skill Dibutuhkan</label>
                    <div id="skill-wrapper">
                        <div class="row mb-2 skill-item">
                            <div class="col-md-6">
                                <select name="skill_id[]" class="form-control" required>
                                    <option value="" disabled selected>-- Pilih Skill -- (atau tambah baru)</option>
                                    <?php foreach ($skillList as $skill): ?>
                                        <option value="<?= $skill['id_skill'] ?>"><?= esc($skill['nama_skill']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="level_dibutuhkan[]" class="form-control" required>
                                    <option value="">-- Level --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-sm btn-danger remove-skill">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted small mb-3">Maksimal 5 skill yang dapat ditambahkan.</p>
                    <button type="button" id="add-skill" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah
                        Skill</button>
                    <p class="text-muted small mb-2"> Jika skill yang dicari tidak ada, klik tombol <b>Tambah Skill
                            Baru</b> di bawah. </p>

                    <button type="button" id="add-skill-baru" class="btn btn-outline-info btn-sm mb-3">+ Tambah Skill
                        Baru</button>

                    <?php
                    // Tanggal default 30 November tahun ini
                    $defaultDeadline = date('Y') . '-12-30';
                    ?>

                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" class="form-control" name="deadline" value="<?= $defaultDeadline ?>"
                            required>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Simpan</button>
                    <a href="<?= base_url('recruiter/lowongan') ?>" class="btn btn-light mt-3">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<script> const maxSkill = 5; document.getElementById('add-skill').addEventListener('click', () => { const wrapper = document.getElementById('skill-wrapper'); const count = wrapper.querySelectorAll('.skill-item').length; if (count >= maxSkill) { alert('Maksimal 5 skill yang boleh ditambahkan.'); return; } const item = wrapper.querySelector('.skill-item'); const clone = item.cloneNode(true); clone.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0); wrapper.appendChild(clone); }); document.getElementById('skill-wrapper').addEventListener('click', (e) => { if (e.target.classList.contains('remove-skill')) { const all = document.querySelectorAll('.skill-item'); if (all.length > 1) e.target.closest('.skill-item').remove(); } }); </script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .catch(error => {
            console.error(error);
        });
</script>
<style>
    .ck-editor__editable[role="textbox"] {
        min-height: 300px;
        /* kamu bisa ubah jadi 400px, 500px, dll */
    }
</style>
<script>
    document.getElementById('add-skill-baru').addEventListener('click', () => {
        const nama = prompt("Masukkan nama skill baru:");
        if (!nama) return;

        fetch('<?= base_url('recruiter/skill/tambah') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'nama_skill=' + encodeURIComponent(nama)
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const options = document.querySelectorAll('select[name="skill_id[]"]');
                    options.forEach(sel => {
                        const opt = document.createElement('option');
                        opt.value = data.id;
                        opt.textContent = data.nama;
                        sel.appendChild(opt);
                    });
                    alert('Skill ditambahkan!');
                } else {
                    alert('Skill sudah ada.');
                }
            });
    });
</script>


<?= $this->endSection() ?>