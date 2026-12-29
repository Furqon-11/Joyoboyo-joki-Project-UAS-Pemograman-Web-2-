<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Total Gambar</span>
            <span class="stat-value"><?= (int) $totalAll ?></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Tampil di Publik</span>
            <span class="stat-value"><?= (int) $totalShown ?></span>
        </div>
    </div>
</div>

<div class="glass-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h2 class="h5 text-white mb-1">Kelola Galeri</h2>
            <span class="small text-muted-light"><?= (int) $totalRows ?> gambar ditemukan</span>
        </div>
        <a class="btn btn-neon btn-sm" href="<?= site_url('admin/gallery/new') ?>">
            <i class="bi bi-cloud-upload"></i> Unggah Gambar
        </a>
    </div>

    <form method="GET" action="<?= site_url('admin/gallery') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="q" class="form-label small">Cari judul atau deskripsi</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="100"
                   value="<?= esc($search) ?>" placeholder="Contoh: Mythic, Bukti">
        </div>

        <div class="col-md-3">
            <label for="category" class="form-label small">Kategori</label>
            <select id="category" name="category" class="form-select">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $key => $label): ?>
                    <option value="<?= esc($key) ?>" <?= $filterCat === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="active" class="form-label small">Tampil</label>
            <select id="active" name="active" class="form-select">
                <option value="">Semua</option>
                <option value="1" <?= $filterActive === '1' ? 'selected' : '' ?>>Ya</option>
                <option value="0" <?= $filterActive === '0' ? 'selected' : '' ?>>Tidak</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/gallery') ?>">Reset</a>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-neon table-hover">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul &amp; Deskripsi</th>
                    <th>Kategori</th>
                    <th>Diunggah</th>
                    <th>Tampil</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted-light py-4">Tidak ada gambar yang sesuai dengan filter.</td></tr>
                <?php endif; ?>

                <?php foreach ($items as $item): $isActive = (int) $item['is_active'] === 1; ?>
                    <tr>
                        <td>
                            <?php if ($item['url'] !== null): ?>
                                <img class="gallery-thumb" src="<?= esc($item['url']) ?>" alt="">
                            <?php else: ?>
                                <div class="gallery-thumb d-flex align-items-center justify-content-center text-muted-light"><i class="bi bi-image"></i></div>
                                <span class="badge-status-pending small d-inline-block mt-1">File hilang</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="fw-semibold text-white d-block"><?= esc($item['title']) ?></span>
                            <span class="small text-muted-light"><?= esc(mb_strimwidth((string) $item['description'], 0, 60, '...')) ?></span>
                        </td>
                        <td class="small"><?= esc($categories[$item['category']] ?? $item['category']) ?></td>
                        <td class="small text-nowrap">
                            <?= esc(date('d M Y', strtotime($item['created_at']))) ?>
                            <span class="d-block text-muted-light"><?= esc($item['uploader'] ?? '-') ?></span>
                        </td>
                        <td>
                            <?php if ($isActive): ?>
                                <span class="badge-status-selesai">Ya</span>
                            <?php else: ?>
                                <span class="badge-status-batal">Tidak</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1 flex-wrap">
                                <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/gallery/' . (int) $item['id'] . '/edit') ?>" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <?= form_open('admin/gallery/' . (int) $item['id'] . '/toggle') ?>
                                    <button class="btn btn-outline-neon btn-sm" type="submit" title="<?= $isActive ? 'Sembunyikan' : 'Tampilkan' ?>">
                                        <i class="bi <?= $isActive ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                    </button>
                                <?= form_close() ?>

                                <?= form_open('admin/gallery/' . (int) $item['id'] . '/delete', ['onsubmit' => "return confirm('Hapus gambar ini beserta file-nya? Tindakan ini tidak dapat dibatalkan.');"]) ?>
                                    <button class="btn btn-outline-danger btn-sm" type="submit" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?= form_close() ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <?php $query = array_filter(['q' => $search, 'category' => $filterCat, 'active' => $filterActive], static fn($v) => $v !== ''); ?>
        <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <span class="small text-muted-light">Halaman <?= (int) $page ?> dari <?= (int) $totalPages ?></span>
            <div class="btn-group">
                <?php if ($page > 1): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/gallery?' . http_build_query($query + ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i> Sebelumnya
                    </a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/gallery?' . http_build_query($query + ['page' => $page + 1])) ?>">
                        Berikutnya <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
