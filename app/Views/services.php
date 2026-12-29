<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="section-title reveal">Layanan &amp; <span class="gradient-text">Harga</span></h1>
            <p class="section-subtitle reveal">
                Harga di bawah adalah harga dasar untuk setiap layanan. Pilih layanan, lalu
                lanjutkan ke halaman pemesanan untuk melihat total harga sesuai jumlah pesanan Anda.
            </p>
        </div>

        <!-- Navigasi cepat antar kategori -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 reveal">
            <?php foreach ($categories as $key => $label): ?>
                <a class="btn btn-outline-neon btn-sm" href="#kategori-<?= esc($key) ?>"><?= esc($label) ?></a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categories as $key => $label): ?>
            <section id="kategori-<?= esc($key) ?>" class="mb-5">
                <h2 class="h4 text-white mb-3 reveal">
                    <span class="gradient-text"><?= esc($label) ?></span>
                </h2>

                <?php if (empty($grouped[$key])): ?>
                    <div class="glass-card text-center text-muted-light">
                        Belum ada layanan di kategori ini.
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($grouped[$key] as $service): ?>
                            <div class="col-md-6 col-xl-4 reveal">
                                <div class="glass-card service-card-body">
                                    <h3 class="h5 text-white mb-2"><?= esc($service['name']) ?></h3>

                                    <p class="text-muted-light small mb-3">
                                        <?= esc((string) $service['description']) ?>
                                    </p>

                                    <div class="d-flex justify-content-between align-items-end mb-3 mt-auto">
                                        <div>
                                            <span class="text-muted-light small d-block">Harga dasar</span>
                                            <span class="price-tag"><?= esc(rupiah((float) $service['base_price'])) ?></span>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-muted-light small d-block">Estimasi</span>
                                            <span class="text-white small fw-semibold">
                                                <i class="bi bi-clock"></i>
                                                <?= esc(formatEstimate((int) $service['estimate_hours'])) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <a href="<?= site_url('order?service=' . (int) $service['id']) ?>" class="btn btn-neon w-100">
                                        <i class="bi bi-cart-plus"></i> Pesan Sekarang
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <div class="cta-section reveal mt-2">
            <h2 class="h4 mb-2">Butuh layanan lain atau ingin bertanya?</h2>
            <p class="text-muted-light mb-4">Hubungi admin kami melalui WhatsApp.</p>
            <a href="<?= waLink('Halo admin, saya ingin menanyakan layanan joki.') ?>"
               target="_blank" rel="noopener" class="btn btn-outline-neon">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
