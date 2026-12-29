<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<style>
    .orders-table { font-size: 0.85rem; }
    .orders-table th, .orders-table td { padding: 0.75rem 0.5rem; }
    .orders-table td { overflow-wrap: anywhere; }
    .order-status-form { display: flex; flex-direction: column; gap: 0.4rem; width: 140px; }

    /* Di layar kecil, setiap pesanan menjadi satu kartu */
    @media (max-width: 767.98px) {
        .orders-table thead { display: none; }
        .orders-table, .orders-table tbody, .orders-table tr, .orders-table td { display: block; width: 100%; }
        .orders-table tr { border: 1px solid var(--fgs-border); border-radius: 12px; margin-bottom: 0.75rem; padding: 0.5rem; }
        .orders-table td { border: 0; padding: 0.35rem 0.25rem; }
        .orders-table td[data-label]::before { content: attr(data-label); display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--fgs-neon); }
        .order-status-form { width: 100%; }
    }
</style>

<!-- ============ FILTER & PENCARIAN ============ -->
<div class="glass-card mb-4">
    <form method="GET" action="<?= site_url('admin/orders') ?>" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small">Cari pesanan</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="100"
                   value="<?= esc($search) ?>" placeholder="Kode pesanan, ID game, nama, atau email">
        </div>

        <div class="col-md-3">
            <label for="status" class="form-label small">Filter status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                <?php foreach ($allowedStatuses as $statusOption): ?>
                    <option value="<?= esc($statusOption) ?>" <?= $filterStatus === $statusOption ? 'selected' : '' ?>>
                        <?= esc($statusOption) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/orders') ?>">Reset</a>
        </div>
    </form>
</div>

<!-- ============ TABEL PESANAN ============ -->
<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="h5 text-white mb-0">Daftar Pesanan</h2>
        <span class="small text-muted-light"><?= (int) $totalRows ?> pesanan ditemukan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-neon table-hover orders-table">
            <thead>
                <tr>
                    <th>Kode &amp; Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan &amp; ID Game</th>
                    <th>Total &amp; Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="5" class="text-center text-muted-light py-4">Tidak ada pesanan yang sesuai dengan filter.</td></tr>
                <?php endif; ?>

                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td data-label="Pesanan">
                            <span class="fw-semibold text-white d-block text-nowrap"><?= esc($order['order_code']) ?></span>
                            <span class="small text-muted-light"><?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?></span>
                        </td>
                        <td data-label="Pelanggan">
                            <?= esc($order['customer_name']) ?>
                            <span class="small text-muted-light d-block"><?= esc($order['customer_email']) ?></span>
                        </td>
                        <td data-label="Layanan">
                            <span class="fw-semibold text-white d-block"><?= esc($order['service_name']) ?></span>
                            <span class="small text-muted-light d-block">
                                Qty <?= (int) $order['quantity'] ?>
                                <?= $order['target_rank'] ? '&middot; ' . esc($order['target_rank']) : '' ?>
                            </span>
                            <span class="small text-muted-light d-block">
                                ID <?= esc($order['game_id']) ?> (<?= esc($order['game_server']) ?>)
                            </span>
                        </td>
                        <td data-label="Total">
                            <span class="d-block text-nowrap mb-1"><?= esc(rupiah((float) $order['total_price'])) ?></span>
                            <span class="<?= esc(statusBadgeClass($order['status'])) ?>"><?= esc($order['status']) ?></span>
                        </td>
                        <td data-label="Ubah status">
                            <?= form_open('admin/orders/status', ['class' => 'order-status-form']) ?>
                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                <input type="hidden" name="back_q" value="<?= esc($search) ?>">
                                <input type="hidden" name="back_status" value="<?= esc($filterStatus) ?>">
                                <input type="hidden" name="back_page" value="<?= (int) $page ?>">

                                <select name="new_status" class="form-select form-select-sm" aria-label="Ubah status pesanan">
                                    <?php foreach ($allowedStatuses as $statusOption): ?>
                                        <option value="<?= esc($statusOption) ?>" <?= $order['status'] === $statusOption ? 'selected' : '' ?>>
                                            <?= esc($statusOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-neon btn-sm" type="submit">Simpan</button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <?php $query = array_filter(['q' => $search, 'status' => $filterStatus], static fn($v) => $v !== ''); ?>
        <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <span class="small text-muted-light">Halaman <?= (int) $page ?> dari <?= (int) $totalPages ?></span>
            <div class="btn-group">
                <?php if ($page > 1): ?>
                    <a class="btn btn-outline-neon btn-sm"
                       href="<?= site_url('admin/orders?' . http_build_query($query + ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i> Sebelumnya
                    </a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a class="btn btn-outline-neon btn-sm"
                       href="<?= site_url('admin/orders?' . http_build_query($query + ['page' => $page + 1])) ?>">
                        Berikutnya <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>