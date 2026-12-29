<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h2 class="h5 text-white mb-0"><?= $isEdit ? 'Edit Layanan' : 'Tambah Layanan Baru' ?></h2>
                <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/services') ?>">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <?= form_open($isEdit ? 'admin/services/' . (int) $serviceId : 'admin/services', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="category" class="form-label">Kategori</label>
                        <select id="category" name="category" class="form-select" required>
                            <?php foreach ($categories as $key => $label): ?>
                                <option value="<?= esc($key) ?>" <?= $values['category'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Layanan</label>
                        <input type="text" id="name" name="name" class="form-control" required
                               minlength="3" maxlength="150" value="<?= esc($values['name']) ?>"
                               placeholder="Contoh: Joki Rank Epic ke Legend">
                        <div class="invalid-feedback">Nama layanan 3 sampai 150 karakter.</div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="4"
                                  maxlength="1000" placeholder="Jelaskan layanan secara singkat"><?= esc($values['description']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="base_price" class="form-label">Harga Dasar (Rp)</label>
                        <input type="text" id="base_price" name="base_price" class="form-control"
                               inputmode="numeric" required value="<?= esc($values['base_price']) ?>" placeholder="Contoh: 25000">
                        <div class="form-text text-muted-light">Tulis angka saja tanpa titik atau koma.</div>
                        <div class="invalid-feedback">Harga wajib diisi.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="estimate_hours" class="form-label">Estimasi Pengerjaan (jam)</label>
                        <input type="number" id="estimate_hours" name="estimate_hours" class="form-control"
                               min="1" max="2000" required value="<?= esc($values['estimate_hours']) ?>" placeholder="Contoh: 12">
                        <div class="form-text text-muted-light">168 jam = 7 hari.</div>
                        <div class="invalid-feedback">Estimasi 1 sampai 2000 jam.</div>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                   <?= (int) $values['is_active'] === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">Tampilkan layanan di halaman publik</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-neon"><i class="bi bi-save"></i> Simpan Layanan</button>
                    <a class="btn btn-outline-neon" href="<?= site_url('admin/services') ?>">Batal</a>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<?= $this->endSection() ?>
