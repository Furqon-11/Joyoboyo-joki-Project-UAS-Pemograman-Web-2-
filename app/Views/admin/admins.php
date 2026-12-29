<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<style>
    .pay-table td { vertical-align: middle; overflow-wrap: anywhere; }
    .pay-table span[class*="badge-status"] { display: inline-block; white-space: nowrap; }
    .pay-form { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr); gap: .5rem; }
    .pay-form .form-control, .pay-form .form-select { width: 100%; min-width: 0; }
    @media (max-width: 767.98px) {
        .pay-table thead { display: none; }
        .pay-table, .pay-table tbody, .pay-table tr, .pay-table td { display: block; width: 100%; }
        .pay-table tr { border: 1px solid rgba(139, 92, 246, .35); border-radius: 12px; padding: .5rem; margin-bottom: .75rem; }
        .pay-table td { border: 0; padding: .35rem .25rem; }
        .pay-form { grid-template-columns: minmax(0, 1fr); }
    }
</style>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Sudah Lunas</span>
            <span class="stat-value"><?= esc(rupiah($summary['Lunas']['amount'])) ?></span>
            <small class="text-muted-light"><?= (int) $summary['Lunas']['count'] ?> transaksi</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass-card stat-card">
            <span class="text-muted-light small">Belum Dibayar</span>
            <span class="stat-value"><?= esc(rupiah($summary['Belum Bayar']['amount'])) ?></span>
            <small class="text-muted-light"><?= (int) $summary['Belum Bayar']['count'] ?> transaksi</small>
        </div>
    </div>
</div>

<div class="glass-card mb-4">
    <form method="GET" action="<?= site_url('admin/payments') ?>" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small">Cari pembayaran</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="100"
                   value="<?= esc($search) ?>" placeholder="Kode pesanan, nama, atau email pelanggan">
        </div>

        <div class="col-md-3">
            <label for="status" class="form-label small">Status pembayaran</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                <?php foreach ($statuses as $statusOption): ?>
                    <option value="<?= esc($statusOption) ?>" <?= $filterStatus === $statusOption ? 'selected' : '' ?>>
                        <?= esc($statusOption) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
            <a class="btn btn-outline-neon" href="<?= site_url('admin/payments') ?>">Reset</a>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="h5 text-white mb-0">Daftar Pembayaran</h2>
        <span class="small text-muted-light"><?= (int) $totalRows ?> transaksi ditemukan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-neon table-hover pay-table">
            <thead>
                <tr>
                    <th>Pesanan</th>
                    <th>Jumlah &amp; Status</th>
                    <th style="width: 48%;">Perbarui Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="3" class="text-center text-muted-light py-4">Tidak ada data pembayaran yang sesuai dengan filter.</td></tr>
                <?php endif; ?>

                <?php foreach ($payments as $pay): ?>
                    <tr>
                        <td>
                            <span class="fw-semibold text-white d-block"><?= esc($pay['order_code']) ?></span>
                            <span class="small d-block"><?= esc($pay['customer_name']) ?></span>
                            <span class="small text-muted-light d-block"><?= esc($pay['customer_email']) ?></span>
                            <span class="small text-muted-light d-block">Status pesanan: <?= esc($pay['order_status']) ?></span>
                        </td>
                        <td>
                            <span class="fw-semibold d-block text-nowrap mb-1"><?= esc(rupiah((float) $pay['amount'])) ?></span>
                            <span class="<?= $pay['payment_status'] === 'Lunas' ? 'badge-status-selesai' : 'badge-status-pending' ?>">
                                <?= esc($pay['payment_status']) ?>
                            </span>
                            <?php if ($pay['paid_at']): ?>
                                <span class="small text-muted-light d-block mt-1"><?= esc(date('d M Y H:i', strtotime($pay['paid_at']))) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= form_open('admin/payments/' . (int) $pay['id'], ['class' => 'pay-form']) ?>
                                <input type="hidden" name="back_q" value="<?= esc($search) ?>">
                                <input type="hidden" name="back_status" value="<?= esc($filterStatus) ?>">
                                <input type="hidden" name="back_page" value="<?= (int) $page ?>">

                                <select name="payment_status" class="form-select form-select-sm" aria-label="Status pembayaran">
                                    <?php foreach ($statuses as $statusOption): ?>
                                        <option value="<?= esc($statusOption) ?>" <?= $pay['payment_status'] === $statusOption ? 'selected' : '' ?>>
                                            <?= esc($statusOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <input type="datetime-local" name="paid_at" class="form-control form-control-sm" aria-label="Tanggal bayar"
                                       value="<?= $pay['paid_at'] ? esc(date('Y-m-d\TH:i', strtotime($pay['paid_at']))) : '' ?>">

                                <input type="text" name="note" class="form-control form-control-sm"
                                       maxlength="255" placeholder="Catatan (opsional)"
                                       value="<?= esc((string) $pay['note']) ?>">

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
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/payments?' . http_build_query($query + ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i> Sebelumnya
                    </a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin/payments?' . http_build_query($query + ['page' => $page + 1])) ?>">
                        Berikutnya <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>