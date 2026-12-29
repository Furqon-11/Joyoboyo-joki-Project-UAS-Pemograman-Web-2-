<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/print.css') ?>" media="print">
<style media="print">
    @page { margin: 12mm; }
    .admin-content .table-responsive { overflow: visible !important; }
    .admin-content .glass-card { height: auto !important; padding: 8px !important; }
    .admin-content .table { width: 100% !important; font-size: 8.5pt; }
    .admin-content .table th,
    .admin-content .table td {
        padding: 4px !important;
        white-space: normal !important;
        letter-spacing: 0 !important;
        vertical-align: top;
    }
    .admin-content .table td span,
    .admin-content .table td .small,
    .admin-content .table td.small { font-size: 8pt !important; }
    .admin-content .table th { font-size: 7.5pt !important; }
    .admin-content .table td.text-nowrap { white-space: nowrap !important; }
    .admin-content .table span[class*="badge"] { padding: 0 !important; border: 0 !important; background: none !important; box-shadow: none !important; }
    .admin-content .table tr { break-inside: avoid; }
</style>

<?php foreach ($errors as $warning): ?>
    <div class="alert alert-warning neon-alert no-print" role="alert"><?= esc($warning) ?></div>
<?php endforeach; ?>

<!-- ============ FILTER ============ -->
<div class="glass-card mb-4 no-print">
    <form method="GET" action="<?= site_url('admin/reports') ?>" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="from" class="form-label small">Dari tanggal</label>
            <input type="date" id="from" name="from" class="form-control" value="<?= esc($dateFrom) ?>" required>
        </div>
        <div class="col-md-3">
            <label for="to" class="form-label small">Sampai tanggal</label>
            <input type="date" id="to" name="to" class="form-control" value="<?= esc($dateTo) ?>" required>
        </div>
        <div class="col-md-3">
            <label for="pay" class="form-label small">Status pembayaran</label>
            <select id="pay" name="pay" class="form-select">
                <option value="">Semua</option>
                <option value="Lunas" <?= $filterPay === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                <option value="Belum Bayar" <?= $filterPay === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/reports') ?>">Reset</a>
        </div>
    </form>
</div>

<!-- ============ JUDUL CETAK & AKSI ============ -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <span class="small text-muted-light">
        Periode <?= esc(date('d M Y', strtotime($dateFrom))) ?> s.d. <?= esc(date('d M Y', strtotime($dateTo))) ?>
        <?= $filterPay !== '' ? '&middot; Pembayaran: ' . esc($filterPay) : '' ?>
    </span>
    <button type="button" class="btn btn-neon btn-sm" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
</div>

<div class="print-header d-none">
    <h2><?= esc(config('Fgs')->siteName) ?> - Laporan Transaksi</h2>
    <p>Periode <?= esc(date('d M Y', strtotime($dateFrom))) ?> s.d. <?= esc(date('d M Y', strtotime($dateTo))) ?></p>
</div>

<!-- ============ RINGKASAN ============ -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Total Pesanan</span>
            <span class="stat-value"><?= (int) $totalOrders ?></span>
            <small class="text-muted-light"><?= (int) $cancelledCount ?> dibatalkan</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Nilai Transaksi</span>
            <span class="stat-value"><?= esc(rupiah($totalAmount)) ?></span>
            <small class="text-muted-light">Semua pesanan dalam periode</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Pendapatan Bersih</span>
            <span class="stat-value"><?= esc(rupiah($netRevenue)) ?></span>
            <small class="text-muted-light">Lunas dan tidak dibatalkan</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Belum Dibayar</span>
            <span class="stat-value"><?= esc(rupiah($unpaidAmount)) ?></span>
            <small class="text-muted-light">Status Belum Bayar</small>
        </div>
    </div>
</div>

<!-- ============ RINCIAN PER LAYANAN ============ -->
<div class="glass-card mb-4">
    <h2 class="h5 text-white mb-3">Rincian per Layanan</h2>

    <?php if (empty($perService)): ?>
        <p class="text-muted-light mb-0">Tidak ada transaksi pada periode ini.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-neon table-hover">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="text-center">Pesanan</th>
                        <th class="text-center">Jumlah Unit</th>
                        <th class="text-end">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perService as $row): ?>
                        <tr>
                            <td><?= esc($row['service_name']) ?></td>
                            <td class="text-center"><?= (int) $row['total_orders'] ?></td>
                            <td class="text-center"><?= (int) $row['total_qty'] ?></td>
                            <td class="text-end text-nowrap"><?= esc(rupiah((float) $row['total_amount'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- ============ TRANSAKSI RINCI ============ -->
<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="h5 text-white mb-0">Transaksi Rinci</h2>
        <?php if ((int) $totalOrders > count($details)): ?>
            <span class="small text-muted-light no-print">
                Menampilkan <?= count($details) ?> dari <?= (int) $totalOrders ?> transaksi (maksimal <?= (int) $detailLimit ?>). Persempit periode untuk melihat semuanya.
            </span>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-neon table-hover">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th class="text-end">Total</th>
                    <th>Status Pesanan</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="7" class="text-center text-muted-light py-4">Tidak ada data.</td></tr>
                <?php endif; ?>

                <?php foreach ($details as $row): ?>
                    <tr>
                        <td class="text-white fw-semibold text-nowrap"><?= esc($row['order_code']) ?></td>
                        <td class="small text-nowrap"><?= esc(date('d M Y H:i', strtotime($row['created_at']))) ?></td>
                        <td><?= esc($row['customer_name']) ?></td>
                        <td><?= esc($row['service_name']) ?></td>
                        <td class="text-end text-nowrap"><?= esc(rupiah((float) $row['total_price'])) ?></td>
                        <td><span class="<?= esc(statusBadgeClass($row['status'])) ?>"><?= esc($row['status']) ?></span></td>
                        <td class="small">
                            <?= esc($row['payment_status'] ?? 'Belum Bayar') ?>
                            <?php if (! empty($row['paid_at'])): ?>
                                <span class="d-block text-muted-light"><?= esc(date('d M Y', strtotime($row['paid_at']))) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>