<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <!-- ============ JUDUL ============ -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 reveal">
            <div>
                <h1 class="h3 text-white mb-1"><?= esc($order['order_code']) ?></h1>
                <span class="small text-muted-light">
                    Dibuat pada <?= esc(date('d M Y, H:i', strtotime($order['created_at']))) ?> WIB
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="<?= esc(statusBadgeClass($order['status'])) ?>"><?= esc($order['status']) ?></span>
                <a class="btn btn-outline-neon btn-sm" href="<?= site_url('my-orders') ?>">
                    <i class="bi bi-arrow-left"></i> Riwayat
                </a>
            </div>
        </div>

        <!-- ============ PROGRES ============ -->
        <div class="glass-card mb-4 reveal">
            <h2 class="h5 text-white mb-0">Progres Pengerjaan</h2>

            <?php if ($isCancelled): ?>
                <div class="alert alert-warning neon-alert mt-3 mb-0" role="alert">
                    <i class="bi bi-x-octagon"></i>
                    Pesanan ini dibatalkan. Hubungi admin melalui WhatsApp jika ada pertanyaan.
                </div>
            <?php else: ?>
                <ol class="order-steps">
                    <?php foreach ($steps as $i => $step):
                        $isDone    = $stepIndex !== false && $i <= $stepIndex;
                        $isCurrent = $stepIndex !== false && $i === $stepIndex;
                    ?>
                        <li class="order-step <?= $isDone ? 'done' : '' ?> <?= $isCurrent ? 'current' : '' ?>">
                            <span class="step-dot">
                                <?php if ($isDone && ! $isCurrent): ?>
                                    <i class="bi bi-check-lg"></i>
                                <?php else: ?>
                                    <?= $i + 1 ?>
                                <?php endif; ?>
                            </span>
                            <?= esc($step) ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <!-- ============ DETAIL PESANAN ============ -->
            <div class="col-lg-7 reveal">
                <div class="glass-card h-100">
                    <h2 class="h5 text-white mb-4">Detail Pesanan</h2>

                    <dl class="row small mb-0">
                        <dt class="col-sm-5 text-muted-light">Layanan</dt>
                        <dd class="col-sm-7 text-white mb-3">
                            <?= esc($order['service_name']) ?>
                            <span class="d-block text-muted-light"><?= esc($categories[$order['category']] ?? '') ?></span>
                        </dd>

                        <dt class="col-sm-5 text-muted-light">Estimasi pengerjaan</dt>
                        <dd class="col-sm-7 text-white mb-3">
                            <?= esc(formatEstimate((int) $order['estimate_hours'])) ?> per unit
                        </dd>

                        <dt class="col-sm-5 text-muted-light">ID Game</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= esc($order['game_id']) ?></dd>

                        <dt class="col-sm-5 text-muted-light">Server</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= esc($order['game_server']) ?></dd>

                        <dt class="col-sm-5 text-muted-light">Target</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= esc($order['target_rank'] ?: '-') ?></dd>

                        <dt class="col-sm-5 text-muted-light">Hero / Deskripsi</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= esc($order['target_detail'] ?: '-') ?></dd>

                        <dt class="col-sm-5 text-muted-light">Jumlah</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= (int) $order['quantity'] ?></dd>

                        <dt class="col-sm-5 text-muted-light">Harga satuan</dt>
                        <dd class="col-sm-7 text-white mb-3"><?= esc(rupiah((float) $order['unit_price'])) ?></dd>

                        <dt class="col-sm-5 text-muted-light">Catatan</dt>
                        <dd class="col-sm-7 text-white mb-0"><?= esc($order['notes'] ?: '-') ?></dd>
                    </dl>
                </div>
            </div>

            <!-- ============ PEMBAYARAN ============ -->
            <div class="col-lg-5 reveal">
                <div class="glass-card h-100">
                    <h2 class="h5 text-white mb-4">Transaksi</h2>

                    <dl class="row small mb-4">
                        <dt class="col-5 text-muted-light">Metode</dt>
                        <dd class="col-7 text-white mb-3"><?= esc(($order['payment_status'] ?? '') === 'Lunas' ? ($order['method'] ?? '-') : (array_filter(['png', 'jpg', 'jpeg'], static fn ($e) => is_file(FCPATH . 'assets/img/qris.' . $e)) ? 'QRIS' : 'DANA')) ?></dd>

                        <dt class="col-5 text-muted-light">Status bayar</dt>
                        <dd class="col-7 mb-3">
                            <span class="<?= ($order['payment_status'] ?? '') === 'Lunas' ? 'badge-status-selesai' : 'badge-status-pending' ?>">
                                <?= esc($order['payment_status'] ?? 'Belum Bayar') ?>
                            </span>
                        </dd>

                        <dt class="col-5 text-muted-light">Tanggal bayar</dt>
                        <dd class="col-7 text-white mb-3">
                            <?= $order['paid_at'] ? esc(date('d M Y H:i', strtotime($order['paid_at']))) : '-' ?>
                        </dd>

                        <dt class="col-5 text-muted-light">Keterangan</dt>
                        <dd class="col-7 text-white mb-0"><?= esc($order['payment_note'] ?: '-') ?></dd>
                    </dl>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4"
                         style="border-color: rgba(139, 92, 246, 0.3) !important;">
                        <span class="text-white fw-semibold">Total</span>
                        <span class="price-tag"><?= esc(rupiah((float) $order['total_price'])) ?></span>
                    </div>

                    <?php
                        // Cari gambar QR: QRIS didahulukan, lalu QR DANA (png, jpg, atau jpeg)
                        $qrFile = '';
                        foreach (['qris', 'qr-dana'] as $nama) {
                            foreach (['png', 'jpg', 'jpeg'] as $ext) {
                                if ($qrFile === '' && is_file(FCPATH . "assets/img/$nama.$ext")) {
                                    $qrFile = "assets/img/$nama.$ext";
                                }
                            }
                        }
                        $isQris  = str_starts_with($qrFile, 'assets/img/qris.');
                        $unpaid  = ($order['payment_status'] ?? '') !== 'Lunas' && ! $isCancelled;
                        $total   = rupiah((float) $order['total_price']);
                    ?>
                    <?php if ($unpaid && $qrFile !== ''): ?>
                        <div class="text-center mb-3">
                            <h3 class="h6 text-white mb-2">Bayar dengan <?= $isQris ? 'QRIS' : 'DANA' ?></h3>
                            <img src="<?= base_url($qrFile) ?>" alt="Kode QR pembayaran"
                                 class="img-fluid rounded-3 bg-white p-3" style="max-width: 260px;">
                            <p class="small text-muted-light mt-2 mb-2">
                                <?= $isQris ? 'Scan pakai aplikasi e-wallet atau m-banking apa saja.' : 'Scan pakai aplikasi DANA.' ?>
                                Masukkan nominal <strong class="text-white"><?= esc($total) ?></strong>.
                            </p>
                            <a class="btn btn-outline-neon btn-sm" href="<?= base_url($qrFile) ?>" download>
                                <i class="bi bi-download"></i> Simpan QR
                            </a>
                        </div>

                        <a class="btn btn-neon w-100"
                           href="<?= waLink('Halo admin JOYOBOYO, saya sudah membayar pesanan ' . $order['order_code'] . ' sebesar ' . $total . '. Berikut bukti pembayarannya.') ?>"
                           target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp"></i> Kirim Bukti Bayar
                        </a>
                        <p class="small text-muted-light mt-2 mb-0">
                            Lampirkan tangkapan layar bukti bayar di WhatsApp. Status berubah jadi Lunas setelah dicek admin.
                        </p>
                    <?php else: ?>
                        <a class="btn btn-neon w-100"
                           href="<?= waLink('Halo admin JOYOBOYO, saya ingin menanyakan pesanan dengan kode ' . $order['order_code'] . '. Terima kasih.') ?>"
                           target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp"></i> Tanya Admin via WhatsApp
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
