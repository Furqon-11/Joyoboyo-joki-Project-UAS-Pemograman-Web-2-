<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="glass-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h2 class="h5 text-white mb-1">Daftar Layanan</h2>
            <span class="small text-muted-light"><?= count($services) ?> layanan ditemukan</span>
        </div>
        <a class="btn btn-neon btn-sm" href="<?= site_url('admin/services/new') ?>">
            <i class="bi bi-plus-lg"></i> Tambah Layanan
        </a>
    </div>

    <form method="GET" action="<?= site_url('admin/services') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="q" class="form-label small">Cari nama layanan</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="100"
                   value="<?= esc($search) ?>" placeholder="Contoh: Epic, Winrate, Jobgen">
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
            <label for="status" class="form-label small">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua</option>
                <option value="active" <?= $filterStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $filterStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/services') ?>">Reset</a>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-neon table-hover">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Kategori</th>
                    <th>Harga Dasar</th>
                    <th>Estimasi</th>
                    <th>Dipesan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($services)): ?>
                    <tr><td colspan="7" class="text-center text-muted-light py-4">Tidak ada layanan yang sesuai dengan filter.</td></tr>
                <?php endif; ?>

                <?php foreach ($services as $service): ?>
                    <tr>
                        <td>
                            <span class="fw-semibold text-white d-block"><?= esc($service['name']) ?></span>
                            <span class="small text-muted-light"><?= esc(mb_strimwidth((string) $service['description'], 0, 70, '...')) ?></span>
                        </td>
                        <td class="small"><?= esc($categories[$service['category']] ?? $service['category']) ?></td>
                        <td class="text-nowrap"><?= esc(rupiah((float) $service['base_price'])) ?></td>
                        <td class="text-nowrap small"><?= esc(formatEstimate((int) $service['estimate_hours'])) ?></td>
                        <td class="text-center"><?= (int) $service['order_count'] ?></td>
                        <td>
                            <?php if ((int) $service['is_active'] === 1): ?>
                                <span class="badge-status-selesai">Aktif</span>
                            <?php else: ?>
                                <span class="badge-status-batal">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1 flex-wrap">
                                <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/services/' . (int) $service['id'] . '/edit') ?>" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <?= form_open('admin/services/' . (int) $service['id'] . '/toggle') ?>
                                    <button class="btn btn-outline-neon btn-sm" type="submit"
                                            title="<?= (int) $service['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                        <i class="bi <?= (int) $service['is_active'] === 1 ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                    </button>
                                <?= form_close() ?>

                                <?= form_open('admin/services/' . (int) $service['id'] . '/delete', ['onsubmit' => "return confirm('Hapus layanan ini? Tindakan ini tidak dapat dibatalkan.');"]) ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus layanan">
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
</div>
<?= $this->endSection() ?>
