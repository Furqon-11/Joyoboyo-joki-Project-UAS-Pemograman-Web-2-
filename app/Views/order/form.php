<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="section-title reveal">Form <span class="gradient-text">Pemesanan</span></h1>
            <p class="section-subtitle reveal">
                Isi data dengan benar. Total harga dihitung otomatis, dan admin akan
                menghubungi Anda melalui WhatsApp untuk konfirmasi.
            </p>
        </div>

        <?php if (empty($services)): ?>
            <div class="glass-card text-center text-muted-light reveal">
                Saat ini belum ada layanan yang tersedia. Silakan hubungi admin melalui WhatsApp.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- ============ FORM ============ -->
                <div class="col-lg-7 reveal">
                    <div class="glass-card">
                        <h2 class="h5 text-white mb-4">Data Pesanan</h2>

                        <?= form_open('order', [
                            'id'                  => 'orderForm',
                            'novalidate'          => 'novalidate',
                            'data-targets'        => json_encode($targetsMap, JSON_UNESCAPED_UNICODE),
                            'data-selected-target' => $old['target_rank'] ?? '',
                        ]) ?>

                            <div class="mb-3">
                                <label for="service_id" class="form-label">Jenis Layanan</label>
                                <select id="service_id" name="service_id" class="form-select" required>
                                    <option value="">Pilih layanan</option>
                                    <?php foreach ($services as $service): ?>
                                        <option value="<?= (int) $service['id'] ?>"
                                                data-category="<?= esc($service['category']) ?>"
                                                data-price="<?= esc((string) (float) $service['base_price']) ?>"
                                                data-hours="<?= (int) $service['estimate_hours'] ?>"
                                                <?= (int) ($old['service_id'] ?? 0) === (int) $service['id'] ? 'selected' : '' ?>>
                                            <?= esc($categories[$service['category']] ?? '') ?> - <?= esc($service['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Pilih jenis layanan.</div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="game_id" class="form-label">ID Game</label>
                                    <input type="text" id="game_id" name="game_id" class="form-control"
                                           required inputmode="numeric" pattern="[0-9]{5,20}" maxlength="20"
                                           value="<?= esc($old['game_id'] ?? '') ?>" placeholder="Contoh: 123456789">
                                    <div class="invalid-feedback">ID Game berupa angka 5 sampai 20 digit.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="game_server" class="form-label">Server</label>
                                    <input type="text" id="game_server" name="game_server" class="form-control"
                                           required inputmode="numeric" pattern="[0-9]{3,10}" maxlength="10"
                                           value="<?= esc($old['game_server'] ?? '') ?>" placeholder="Contoh: 1234">
                                    <div class="invalid-feedback">Server berupa angka 3 sampai 10 digit.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="target_rank" class="form-label">Target Rank / Jenis Pekerjaan</label>
                                    <select id="target_rank" name="target_rank" class="form-select" required>
                                        <option value="">Pilih layanan terlebih dahulu</option>
                                    </select>
                                    <div class="invalid-feedback">Pilih target.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="quantity" class="form-label">Jumlah</label>
                                    <input type="number" id="quantity" name="quantity" class="form-control"
                                           min="1" max="10" step="1" required
                                           value="<?= (int) ($old['quantity'] ?? 1) ?>">
                                    <div class="form-text text-muted-light">Jumlah akun atau pekerjaan, maksimal 10.</div>
                                </div>

                                <div class="col-12">
                                    <label for="target_detail" id="target_detail_label" class="form-label">
                                        Hero pilihan (opsional)
                                    </label>
                                    <input type="text" id="target_detail" name="target_detail" class="form-control"
                                           maxlength="150" value="<?= esc($old['target_detail'] ?? '') ?>"
                                           placeholder="Contoh: Ling, Fanny, atau deskripsi pekerjaan">
                                    <div class="invalid-feedback">Deskripsi pekerjaan wajib diisi.</div>
                                </div>

                                <div class="col-12">
                                    <label for="notes" class="form-label">Catatan Tambahan (opsional)</label>
                                    <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="500"
                                              placeholder="Jam main yang diinginkan, permintaan khusus, dan lain-lain"><?= esc($old['notes'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <p class="small text-muted-light mt-4 mb-0">
                                <i class="bi bi-shield-exclamation text-warning"></i>
                                Form ini tidak meminta password akun game. Jangan pernah membagikan password Anda
                                kepada siapa pun, termasuk kepada pihak yang mengaku admin.
                            </p>

                            <button id="orderSubmit" type="submit" class="btn btn-neon w-100 mt-4">
                                <i class="bi bi-send"></i> Kirim Pesanan
                            </button>
                        <?= form_close() ?>
                    </div>
                </div>

                <!-- ============ RINGKASAN ============ -->
                <div class="col-lg-5 reveal">
                    <div class="glass-card">
                        <h2 class="h5 text-white mb-3">Ringkasan Pesanan</h2>

                        <dl class="row small mb-0">
                            <dt class="col-5 text-muted-light">Layanan</dt>
                            <dd class="col-7 text-end text-white mb-2" id="sumService">-</dd>

                            <dt class="col-5 text-muted-light">Harga satuan</dt>
                            <dd class="col-7 text-end text-white mb-2" id="sumUnit">-</dd>

                            <dt class="col-5 text-muted-light">Jumlah</dt>
                            <dd class="col-7 text-end text-white mb-2" id="sumQty">-</dd>

                            <dt class="col-5 text-muted-light">Estimasi per unit</dt>
                            <dd class="col-7 text-end text-white mb-0" id="sumEstimate">-</dd>
                        </dl>

                        <hr style="border-color: rgba(139, 92, 246, 0.3);">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-white fw-semibold">Total</span>
                            <span class="price-tag" id="sumTotal">Rp 0</span>
                        </div>

                        <p class="small text-muted-light mt-3 mb-4">
                            Total final dihitung ulang oleh sistem saat pesanan dikirim.
                        </p>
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
                            $isQris = str_starts_with($qrFile, 'assets/img/qris.');
                        ?>
                        <?php if ($qrFile !== ''): ?>
                            <div class="text-center mb-4">
                                <h3 class="h6 text-white mb-2">Pembayaran <?= $isQris ? 'QRIS' : 'DANA' ?></h3>
                                <img src="<?= base_url($qrFile) ?>" alt="Kode QR pembayaran"
                                     class="img-fluid rounded-3 bg-white p-3" style="max-width: 240px;">
                                <p class="small text-muted-light mt-2 mb-0">
                                    Klik <strong class="text-white">Kirim Pesanan</strong> dulu, lalu bayar sesuai total
                                    dan kirim bukti bayar dari halaman detail pesanan.
                                </p>
                            </div>
                        <?php endif; ?>

                        <a href="<?= waLink('Halo admin, saya ingin bertanya sebelum memesan.') ?>"
                           target="_blank" rel="noopener" class="btn btn-outline-neon w-100">
                            <i class="bi bi-whatsapp"></i> Tanya Admin Dulu
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($services)): ?>
<script src="<?= base_url('assets/js/order.js') ?>"></script>
<?php endif; ?>
<?= $this->endSection() ?>
