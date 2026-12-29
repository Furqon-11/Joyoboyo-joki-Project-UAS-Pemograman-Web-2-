<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['label' => 'Total Pesanan', 'value' => $totalOrders,                            'icon' => 'bi-receipt',         'note' => 'Semua status'],
        ['label' => 'Menunggu',      'value' => $statusCounts['Pending'] ?? 0,           'icon' => 'bi-hourglass-split', 'note' => 'Status Pending'],
        ['label' => 'Diproses',      'value' => $statusCounts['Diproses'] ?? 0,          'icon' => 'bi-gear',            'note' => 'Sedang dikerjakan'],
        ['label' => 'Selesai',       'value' => $statusCounts['Selesai'] ?? 0,           'icon' => 'bi-check2-circle',   'note' => 'Pesanan tuntas'],
        ['label' => 'Pendapatan',    'value' => rupiah($revenue),                        'icon' => 'bi-cash-stack',      'note' => 'Dari pesanan Selesai'],
        ['label' => 'Pelanggan',     'value' => $totalCustomers,                         'icon' => 'bi-people',          'note' => 'Akun pelanggan terdaftar'],
    ] as $card): ?>
        <div class="col-6 col-xl-4">
            <div class="glass-card stat-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="text-muted-light small d-block mb-1"><?= esc($card['label']) ?></span>
                        <span class="stat-value"><?= esc((string) $card['value']) ?></span>
                    </div>
                    <span class="stat-icon"><i class="bi <?= esc($card['icon']) ?>"></i></span>
                </div>
                <small class="text-muted-light"><?= esc($card['note']) ?></small>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-neon btn-sm" href="<?= site_url('admin/orders?status=Pending') ?>">
        <i class="bi bi-hourglass-split"></i> Pesanan Pending
    </a>
    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/orders') ?>">
        <i class="bi bi-receipt"></i> Semua Pesanan
    </a>
    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/services') ?>">
        <i class="bi bi-tags"></i> Atur Harga
    </a>
</div>

<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 text-white mb-0">Pesanan Terbaru</h2>
        <a class="small" href="<?= site_url('admin/orders') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="table-responsive">
        <table class="table table-neon table-hover">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="6" class="text-center text-muted-light py-4">Belum ada pesanan.</td></tr>
                <?php endif; ?>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td class="fw-semibold text-white"><?= esc($order['order_code']) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td><?= esc($order['service_name']) ?></td>
                        <td class="text-nowrap"><?= esc(rupiah((float) $order['total_price'])) ?></td>
                        <td><span class="<?= esc(statusBadgeClass($order['status'])) ?>"><?= esc($order['status']) ?></span></td>
                        <td class="text-nowrap small"><?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
