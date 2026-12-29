<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- ============ HERO ============ -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-neon d-inline-block mb-3 reveal">
                    <i class="bi bi-lightning-charge-fill"></i> Joki Profesional &amp; Terpercaya
                </span>

                <h1 class="hero-title mb-3 reveal">
                    Naik Rank Lebih Cepat,<br>
                    <span class="gradient-text">Winrate Lebih Tinggi</span>
                </h1>

                <p class="hero-lead mb-4 reveal">
                    JOYOBOYO menyediakan jasa joki Mobile Legends dan Jobgen
                    dengan pengerjaan rapi, akun yang dijaga kerahasiaannya, dan progres
                    yang bisa Anda pantau kapan saja.
                </p>

                <div class="d-flex flex-wrap gap-3 reveal">
                    <a href="<?= site_url('order') ?>" class="btn btn-neon btn-lg">
                        <i class="bi bi-cart-plus"></i> Pesan Sekarang
                    </a>
                    <a href="<?= site_url('services') ?>" class="btn btn-outline-neon btn-lg">
                        <i class="bi bi-tags"></i> Lihat Layanan
                    </a>
                </div>

                <p class="text-muted-light small mt-4 mb-0 reveal">
                    <i class="bi bi-check2-circle text-info"></i>
                    <?= (int) $totalServices ?> layanan aktif tersedia saat ini
                </p>
            </div>

            <div class="col-lg-6">
                <div class="hero-visual reveal">
                    <span class="hero-ring ring-1"></span>
                    <span class="hero-ring ring-2"></span>
                    <div class="hero-orb">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ LAYANAN ============ -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title gradient-text reveal">Layanan Kami</h2>
            <p class="section-subtitle reveal">
                Pilih layanan yang sesuai kebutuhan Anda. Harga di bawah adalah harga mulai dari
                dan dapat berbeda sesuai target yang dipilih.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($categories as $key => $info): ?>
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="glass-card service-card text-center">
                        <div class="icon-circle mx-auto">
                            <i class="bi <?= esc($info['icon']) ?>"></i>
                        </div>
                        <h5 class="text-white mb-2"><?= esc($info['label']) ?></h5>
                        <p class="text-muted-light small mb-3"><?= esc($info['desc']) ?></p>

                        <div class="mb-3">
                            <span class="text-muted-light small d-block">Mulai dari</span>
                            <?php if (isset($minPrices[$key])): ?>
                                <span class="price-tag"><?= esc(rupiah((float) $minPrices[$key])) ?></span>
                            <?php else: ?>
                                <span class="text-muted-light">Belum tersedia</span>
                            <?php endif; ?>
                        </div>

                        <a class="card-link" href="<?= site_url('services') ?>#kategori-<?= esc($key) ?>">
                            Lihat detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ CTA ============ -->
<section class="py-5">
    <div class="container">
        <div class="cta-section reveal">
            <h2 class="section-title mb-2">Siap <span class="gradient-text">Naik Rank</span>?</h2>
            <p class="text-muted-light mb-4">
                Mulai pesanan Anda sekarang atau tanyakan langsung kepada admin kami.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= site_url('order') ?>" class="btn btn-neon btn-lg">
                    <i class="bi bi-cart-plus"></i> Pesan Sekarang
                </a>
                <a href="<?= waLink('Halo admin, saya ingin konsultasi layanan joki.') ?>"
                   target="_blank" rel="noopener" class="btn btn-outline-neon btn-lg">
                    <i class="bi bi-whatsapp"></i> Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
