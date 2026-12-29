<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-4">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Total Pelanggan</span>
            <span class="stat-value"><?= (int) $totalActive + (int) $totalInactive ?></span>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Akun Aktif</span>
            <span class="stat-value"><?= (int) $totalActive ?></span>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Akun Nonaktif</span>
            <span class="stat-value"><?= (int) $totalInactive ?></span>
        </div>
    </div>
</div>

<div class="glass-card mb-4">
    <form method="GET" action="<?= site_url('admin/users') ?>" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small">Cari pelanggan</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="100"
                   value="<?= esc($search) ?>" placeholder="Nama, email, atau nomor WhatsApp">
        </div>

        <div class="col-md-3">
            <label for="active" class="form-label small">Status akun</label>
            <select id="active" name="active" class="form-select">
                <option value="">Semua akun</option>
                <option value="1" <?= $filterActive === '1' ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= $filterActive === '0' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/users') ?>">Reset</a>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="h5 text-white mb-0">Daftar Pelanggan</h2>
        <span class="small text-muted-light"><?= (int) $totalRows ?> pelanggan ditemukan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-neon table-hover">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Terdaftar</th>
                    <th class="text-center">Pesanan</th>
                    <th>Total Belanja</th>
                    <th>Status Akun</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="6" class="text-center text-muted-light py-4">Tidak ada pelanggan yang sesuai dengan filter.</td></tr>
                <?php endif; ?>

                <?php foreach ($customers as $customer):
                    $isActive = (int) $customer['is_active'] === 1;
                    $waNumber = null;
                    if (! empty($customer['phone'])) {
                        $waNumber = ltrim($customer['phone'], '+');
                        if (str_starts_with($waNumber, '0')) {
                            $waNumber = '62' . substr($waNumber, 1);
                        }
                    }
                ?>
                    <tr>
                        <td>
                            <span class="fw-semibold text-white d-block"><?= esc($customer['name']) ?></span>
                            <span class="small text-muted-light d-block"><?= esc($customer['email']) ?></span>
                            <?php if ($waNumber): ?>
                                <a class="small" href="https://wa.me/<?= esc($waNumber) ?>" target="_blank" rel="noopener">
                                    <i class="bi bi-whatsapp"></i> <?= esc($customer['phone']) ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="small text-nowrap"><?= esc(date('d M Y', strtotime($customer['created_at']))) ?></td>
                        <td class="text-center">
                            <a class="text-decoration-none" href="<?= site_url('admin/orders?q=' . rawurlencode($customer['email'])) ?>" title="Lihat pesanan pelanggan">
                                <?= (int) $customer['order_count'] ?>
                            </a>
                        </td>
                        <td class="text-nowrap"><?= esc(rupiah((float) $customer['total_spent'])) ?></td>
                        <td>
                            <?php if ($isActive): ?>
                                <span class="badge-status-selesai">Aktif</span>
                            <?php else: ?>
                                <span class="badge-status-batal">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?= form_open('admin/users/' . (int) $customer['id'] . '/toggle', ['onsubmit' => "return confirm('" . ($isActive ? 'Nonaktifkan akun ini? Pelanggan tidak bisa login.' : 'Aktifkan kembali akun ini?') . "');"]) ?>
                                <?php if ($isActive): ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-person-x"></i> Nonaktifkan</button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-neon" type="submit"><i class="bi bi-person-check"></i> Aktifkan</button>
                                <?php endif; ?>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <?php $query = array_filter(['q' => $search, 'active' => $filterActive], static fn($v) => $v !== ''); ?>
        <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <span class="small text-muted-light">Halaman <?= (int) $page ?> dari <?= (int) $totalPages ?></span>
            <div class="btn-group">
                <?php if ($page > 1): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/users?' . http_build_query($query + ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i> Sebelumnya
                    </a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/users?' . http_build_query($query + ['page' => $page + 1])) ?>">
                        Berikutnya <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
