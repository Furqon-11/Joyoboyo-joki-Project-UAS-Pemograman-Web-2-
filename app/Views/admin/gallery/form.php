<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h2 class="h5 text-white mb-0"><?= $isEdit ? 'Edit Gambar Galeri' : 'Unggah Gambar Baru' ?></h2>
                <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/gallery') ?>">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <?= form_open_multipart($isEdit ? 'admin/gallery/' . (int) $itemId : 'admin/gallery', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" class="form-control" required
                               minlength="3" maxlength="150" value="<?= esc($values['title']) ?>"
                               placeholder="Contoh: Hasil Joki Rank Mythic Glory">
                        <div class="invalid-feedback">Judul 3 sampai 150 karakter.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="category" class="form-label">Kategori</label>
                        <select id="category" name="category" class="form-select" required>
                            <?php foreach ($categories as $key => $label): ?>
                                <option value="<?= esc($key) ?>" <?= $values['category'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi <span class="text-muted-light small">(opsional)</span></label>
                        <input type="text" id="description" name="description" class="form-control"
                               maxlength="255" value="<?= esc($values['description']) ?>" placeholder="Keterangan singkat gambar">
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label">
                            Gambar <?= $isEdit ? '<span class="text-muted-light small">(kosongkan jika tidak diganti)</span>' : '' ?>
                        </label>
                        <input type="file" id="image" name="image" class="form-control"
                               accept="image/jpeg,image/png,image/webp" <?= $isEdit ? '' : 'required' ?>>
                        <div class="form-text text-muted-light">Format JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                        <div class="invalid-feedback" id="imageFeedback">Pilih gambar yang valid.</div>

                        <?php if ($isEdit): ?>
                            <div class="mt-3">
                                <span class="small text-muted-light d-block mb-1">Gambar saat ini:</span>
                                <?php if ($currentUrl !== null): ?>
                                    <img src="<?= esc($currentUrl) ?>" alt="Gambar saat ini" class="gallery-preview">
                                <?php else: ?>
                                    <span class="badge-status-pending small">File gambar tidak ditemukan di server. Unggah ulang.</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <img id="imagePreview" src="" alt="Pratinjau gambar" class="gallery-preview mt-3 d-none">
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                   <?= (int) $values['is_active'] === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">Tampilkan di galeri publik</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-neon"><i class="bi bi-save"></i> Simpan</button>
                    <a class="btn btn-outline-neon" href="<?= site_url('admin/gallery') ?>">Batal</a>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<script src="<?= base_url('assets/js/gallery.js') ?>"></script>
<?= $this->endSection() ?>
