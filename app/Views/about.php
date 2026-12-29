<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <!-- ============ PROFIL ============ -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6 reveal">
                <span class="badge-neon d-inline-block mb-3">
                    <i class="bi bi-info-circle"></i> About Us
                </span>
                <h1 class="section-title mb-3">Tentang JOYOBOYO</h1>
                <p class="text-muted-light mb-4">
                    JOYOBOYO adalah penyedia jasa joki Mobile Legends (MLBB) dan Jobgen.
                    Kami membantu pemain dan pekerja freelance menyelesaikan target mereka dengan cara yang rapi, aman, dan transparan.
                </p>

                <ul class="list-unstyled mb-0">
                    <?php foreach ([
                        'Didirikan untuk memberi solusi bagi pemain Mobile Legends yang ingin naik rank tanpa mengorbankan waktu belajar dan aktivitas lain.',
                        'Setiap pesanan ditangani oleh pengerjaan yang berpengalaman, dengan estimasi waktu yang jelas sejak awal.',
                        'Layanan Jobgen kami mencakup pekerjaan harian maupun mingguan, dengan laporan progres kepada pelanggan.',
                    ] as $point): ?>
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-check2-circle text-info mt-1"></i>
                            <span><?= esc($point) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-lg-6 reveal">
                <div class="hero-visual">
                    <span class="hero-ring ring-1"></span>
                    <span class="hero-ring ring-2"></span>
                    <div class="hero-orb">
                        <i class="bi bi-trophy"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ VISI & MISI ============ -->
        <div class="row g-4 mb-5">
            <div class="col-lg-5 reveal">
                <div class="glass-card h-100">
                    <div class="icon-circle"><i class="bi bi-eye"></i></div>
                    <h2 class="h5 text-white">Visi</h2>
                    <p class="text-muted-light mb-0">
                        Menjadi penyedia jasa gaming dan jobgen yang paling dipercaya, dengan layanan profesional dan menjaga keamanan setiap pelanggan.
                    </p>
                </div>
            </div>

            <div class="col-lg-7 reveal">
                <div class="glass-card h-100">
                    <div class="icon-circle"><i class="bi bi-bullseye"></i></div>
                    <h2 class="h5 text-white">Misi</h2>
                    <ol class="ps-3 mb-0 text-muted-light">
                        <li class="mb-2">Memberikan layanan joki yang berkualitas dengan harga yang wajar dan jelas.</li>
                        <li class="mb-2">Menjaga kerahasiaan dan keamanan data akun pelanggan.</li>
                        <li class="mb-2">Memberikan informasi progres pesanan yang transparan dan mudah dipantau.</li>
                        <li class="mb-2">Membangun komunikasi yang responsif melalui admin WhatsApp.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- ============ ALASAN MEMILIH KAMI ============ -->
        <div class="text-center mb-4 reveal">
            <h2 class="section-title">Mengapa Memilih <span class="gradient-text">Kami</span>?</h2>
        </div>

        <div class="row g-4 mb-5">
            <?php foreach ([
                ['icon' => 'bi-shield-check',     'title' => 'Keamanan Terjaga',       'text' => 'Data akun hanya digunakan untuk pengerjaan dan tidak dibagikan kepada pihak lain.'],
                ['icon' => 'bi-eye',              'title' => 'Progres Transparan',     'text' => 'Status pesanan bisa dipantau langsung dari Riwayat Pesanan.'],
                ['icon' => 'bi-tags',             'title' => 'Harga Jelas',            'text' => 'Harga ditampilkan sejak awal dan total dihitung otomatis sebelum pesanan dikirim.'],
                ['icon' => 'bi-person-workspace', 'title' => 'Pengerjaan Profesional', 'text' => 'Dikerjakan oleh tim yang berpengalaman di bidangnya masing-masing.'],
            ] as $reason): ?>
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="glass-card text-center">
                        <div class="icon-circle mx-auto"><i class="bi <?= esc($reason['icon']) ?>"></i></div>
                        <h3 class="h6 text-white"><?= esc($reason['title']) ?></h3>
                        <p class="text-muted-light small mb-0"><?= esc($reason['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ============ AJAKAN ============ -->
        <div class="cta-section reveal">
            <h2 class="h4 mb-2">Tertarik menggunakan layanan kami?</h2>
            <p class="text-muted-light mb-4">Lihat daftar harga atau langsung buat pesanan.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= site_url('services') ?>" class="btn btn-outline-neon">
                    <i class="bi bi-tags"></i> Lihat Layanan
                </a>
                <a href="<?= site_url('order') ?>" class="btn btn-neon">
                    <i class="bi bi-cart-plus"></i> Pesan Sekarang
                </a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
