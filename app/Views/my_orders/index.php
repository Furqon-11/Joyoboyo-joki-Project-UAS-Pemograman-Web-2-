<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="mb-4 reveal">
            <h1 class="section-title h2 mb-2">Riwayat <span class="gradient-text">Pesanan</span></h1>
            <p class="text-muted-light mb-0">
                Pantau status pengerjaan dan detail transaksi Anda. Klik status untuk menyaring pesanan.
            </p>
        </div>

        <!-- ============ RINGKASAN STATUS ============ -->
        <div class="d-flex flex-wrap gap-2 mb-4 reveal">
            <?php foreach ($allowedStatuses as $statusOption): ?>
                <a href="<?= site_url('my-orders?status=' . rawurlencode($statusOption)) ?>" class="text-decoration-none">
                    <span class="<?= esc(statusBadgeClass($statusOption)) ?>">
                        <?= esc($statusOption) ?>: <?= (int) ($statusCounts[$statusOption] ?? 0) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- ============ FILTER & PENCARIAN ============ -->
        <div class="glass-card mb-4 reveal">
            <form method="GET" action="<?= site_url('my-orders') ?>" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="q" class="form-label small">Cari pesanan</label>
                    <input type="search" id="q" name="q" class="form-control" maxlength="50"
                           value="<?= esc($search) ?>" placeholder="Kode pesanan atau ID Game">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label small">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        <?php foreach ($allowedStatuses as $statusOption): ?>
                            <option value="<?= esc($statusOption) ?>" <?= $filterStatus === $statusOption ? 'selected' : '' ?>>
                                <?= esc($statusOption) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-neon flex-fill" type="submit"><i class="bi bi-search"></i> Terapkan</button>
                    <a class="btn btn-outline-neon" href="<?= site_url('my-orders') ?>">Reset</a>
                </div>
            </form>
        </div>

        <!-- ============ TABEL PESANAN ============ -->
        <div class="glass-card reveal">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="h5 text-white mb-0">Daftar Pesanan Anda</h2>
                <span class="small text-muted-light"><?= (int) $totalRows ?> pesanan ditemukan</span>
            </div>

            <?php if (empty($orders)): ?>
                <div class="text-center text-muted-light py-4">
                    <?php if ($totalRows === 0 && $search === '' && $filterStatus === ''): ?>
                        Anda belum pernah memesan. Yuk, mulai pesanan pertama Anda.
                        <div class="mt-3">
                            <a class="btn btn-neon btn-sm" href="<?= site_url('services') ?>">
                                <i class="bi bi-tags"></i> Lihat Layanan
                            </a>
                        </div>
                    <?php else: ?>
                        Tidak ada pesanan yang sesuai dengan filter.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-neon table-hover">
                        <thead>
                            <tr>
                                <th>Kode &amp; Tanggal</th>
                                <th>Layanan</th>
                                <th>ID Game</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-white d-block"><?= esc($order['order_code']) ?></span>
                                        <span class="small text-muted-light">
                                            <?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?>
                                        </span>
                                    </td>
                                    <td><?= esc($order['service_name']) ?></td>
                                    <td class="text-nowrap"><?= esc($order['game_id']) ?></td>
                                    <td class="text-nowrap"><?= esc(rupiah((float) $order['total_price'])) ?></td>
                                    <td>
                                        <span class="<?= esc(statusBadgeClass($order['status'])) ?>"><?= esc($order['status']) ?></span>
                                    </td>
                                    <td class="small"><?= esc($order['payment_status'] ?? 'Belum Bayar') ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-outline-neon btn-sm"
                                           href="<?= site_url('my-orders/' . rawurlencode($order['order_code'])) ?>">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                    <?php
                        $query = array_filter(['q' => $search, 'status' => $filterStatus], static fn($v) => $v !== '');
                        $pageUrl = static fn(int $p): string => site_url('my-orders') . '?' . http_build_query($query + ['page' => $p]);
                    ?>
                    <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
                        <span class="small text-muted-light">Halaman <?= (int) $page ?> dari <?= (int) $totalPages ?></span>
                        <div class="btn-group">
                            <?php if ($page > 1): ?>
                                <a class="btn btn-outline-neon btn-sm" href="<?= esc($pageUrl($page - 1)) ?>">
                                    <i class="bi bi-chevron-left"></i> Sebelumnya
                                </a>
                            <?php endif; ?>
                            <?php if ($page < $totalPages): ?>
                                <a class="btn btn-outline-neon btn-sm" href="<?= esc($pageUrl($page + 1)) ?>">
                                    Berikutnya <i class="bi bi-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
