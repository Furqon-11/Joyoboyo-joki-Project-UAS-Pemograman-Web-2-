<?php
$cfg        = config('Fgs');
$errorList  = session()->getFlashdata('errorList') ?? [];
$currentUri = uri_string();

$navLinks = [
    ''         => ['label' => 'Home',     'icon' => 'bi-house-door'],
    'about'    => ['label' => 'About Us', 'icon' => 'bi-info-circle'],
    'gallery'  => ['label' => 'Gallery',  'icon' => 'bi-images'],
    'services' => ['label' => 'Layanan',  'icon' => 'bi-tags'],
];
if (isCustomer()) {
    $navLinks['order']     = ['label' => 'Pemesanan',       'icon' => 'bi-cart-plus'];
    $navLinks['my-orders'] = ['label' => 'Riwayat Pesanan', 'icon' => 'bi-clock-history'];
}

$flashTypes = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="JOYOBOYO - Jasa joki Mobile Legends (MLBB) dan Jobgen profesional, aman, dan terpercaya.">
    <title><?= esc($pageTitle ?? 'Beranda') ?> | <?= esc($cfg->siteName) ?></title>

    <!-- Tandai bahwa JavaScript aktif (untuk animasi .reveal) -->
    <script>document.documentElement.classList.add('js');</script>

    <!-- Pakai tema yang terakhir dipilih, sebelum halaman digambar -->
    <script>
        try {
            if (localStorage.getItem('tema') === 'light') {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>?v=4">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-neon">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="bi bi-controller brand-accent"></i>
            <?= esc($cfg->siteName) ?>
        </a>

        <button class="theme-toggle ms-auto me-2 order-lg-last ms-lg-3 me-lg-0" type="button" id="themeToggle"
                aria-label="Ganti tema terang atau gelap">
            <i class="bi bi-sun-fill"></i>
        </button>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <?php foreach ($navLinks as $path => $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentUri === $path ? 'active' : '' ?>" href="<?= site_url($path) ?>">
                            <i class="bi <?= esc($item['icon']) ?>"></i>
                            <?= esc($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
                <?php if (isAdmin()): ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('admin') ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard Admin
                    </a>
                    <a class="btn btn-neon btn-sm" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>

                <?php elseif (isCustomer()): ?>
                    <a class="text-muted-light small text-center" href="<?= site_url('profile') ?>">
                        <i class="bi bi-person-circle"></i>
                        Halo, <strong class="text-white"><?= esc(currentUserName()) ?></strong>
                    </a>
                    <a class="btn btn-neon btn-sm" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>

                <?php else: ?>
                    <a class="btn btn-outline-neon btn-sm" href="<?= site_url('login') ?>">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a class="btn btn-neon btn-sm" href="<?= site_url('register') ?>">
                        <i class="bi bi-person-plus"></i> Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="page-content">
    <div class="container pt-3">
        <?php foreach ($flashTypes as $key => $bsClass): ?>
            <?php $message = session()->getFlashdata($key); ?>
            <?php if ($message): ?>
                <div class="alert alert-<?= $bsClass ?> alert-dismissible fade show neon-alert" role="alert">
                    <?= esc($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (! empty($errorList)): ?>
            <div class="alert alert-danger neon-alert" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errorList as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5">
                <h5 class="gradient-text mb-3"><?= esc($cfg->siteName) ?></h5>
                <p class="text-muted-light mb-0">
                    Jasa joki Mobile Legends (MLBB) dan Jobgen dengan pengerjaan profesional,
                    akun yang dijaga kerahasiaannya, dan progres yang bisa dipantau.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="text-white mb-3">Menu</h6>
                <a class="footer-link" href="<?= site_url() ?>">Home</a>
                <a class="footer-link" href="<?= site_url('about') ?>">About Us</a>
                <a class="footer-link" href="<?= site_url('gallery') ?>">Gallery</a>
                <a class="footer-link" href="<?= site_url('services') ?>">Layanan</a>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="text-white mb-3">Kontak</h6>
                <p class="text-muted-light mb-2">
                    <i class="bi bi-whatsapp text-success"></i>
                    <a class="footer-link d-inline" href="<?= waLink('Halo admin, saya ingin bertanya.') ?>" target="_blank" rel="noopener">
                        <?= esc($cfg->waDisplay) ?>
                    </a>
                </p>
                <p class="text-muted-light small mb-0">
                    JOYOBOYO tidak berafiliasi dengan Moonton.
                </p>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2 mt-4 pt-3">
            <span>&copy; <?= date('Y') ?> <?= esc($cfg->siteName) ?>. Hak cipta dilindungi.</span>
        </div>
    </div>
</footer>

<?php if (! isSuperAdmin()): ?>
<!-- Tombol WhatsApp melayang -->
<a href="<?= waLink('Halo admin JOYOBOYO, saya ingin bertanya.') ?>"
   class="wa-float" target="_blank" rel="noopener" aria-label="Hubungi kami via WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
<script>
    (function () {
        var root = document.documentElement;
        var button = document.getElementById('themeToggle');
        var icon = button.querySelector('i');

        function show() {
            var light = root.getAttribute('data-bs-theme') === 'light';
            icon.className = light ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        }

        button.addEventListener('click', function () {
            var next = root.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('tema', next); } catch (e) {}
            show();
        });
        show();
    })();
</script>
</body>
</html>