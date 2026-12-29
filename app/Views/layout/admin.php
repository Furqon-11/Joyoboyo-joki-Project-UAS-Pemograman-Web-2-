<?php
$cfg        = config('Fgs');
$currentUri = uri_string();
$errorList  = session()->getFlashdata('errorList') ?? [];

$adminMenu = [
    'admin'          => ['label' => 'Dashboard',         'icon' => 'bi-speedometer2'],
    'admin/orders'   => ['label' => 'Kelola Pesanan',    'icon' => 'bi-receipt'],
    'admin/services' => ['label' => 'Layanan & Harga',   'icon' => 'bi-tags'],
    'admin/users'    => ['label' => 'Data Pelanggan',    'icon' => 'bi-people'],
    'admin/payments' => ['label' => 'Pembayaran',        'icon' => 'bi-cash-coin'],
    'admin/gallery'  => ['label' => 'Galeri',            'icon' => 'bi-images'],
    'admin/reports'  => ['label' => 'Laporan Transaksi', 'icon' => 'bi-file-earmark-bar-graph'],
];

if (isSuperAdmin()) {
    $adminMenu['admin/admins'] = ['label' => 'Kelola Admin', 'icon' => 'bi-person-badge'];
}

$flashTypes = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <!-- Ikuti tema yang dipilih di situs -->
    <script>
        try {
            if (localStorage.getItem('tema') === 'light') {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        } catch (e) {}
    </script>
    <title><?= esc($pageTitle ?? 'Admin') ?> | Admin <?= esc($cfg->siteName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>?v=4">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>?v=2">
</head>
<body class="admin-body">

<div class="admin-wrap">

    <!-- ============ SIDEBAR ============ -->
    <aside class="admin-sidebar collapse d-lg-block" id="adminSidebar">
        <a class="admin-brand" href="<?= site_url('admin') ?>">
            <i class="bi bi-controller"></i>
            <span><?= esc($cfg->siteName) ?> <span class="brand-accent">ADMIN</span></span>
        </a>

        <nav class="admin-nav mt-4">
            <?php foreach ($adminMenu as $path => $item): ?>
                <a class="nav-link <?= $currentUri === $path ? 'active' : '' ?>" href="<?= site_url($path) ?>">
                    <i class="bi <?= esc($item['icon']) ?>"></i>
                    <?= esc($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mt-auto pt-4 border-top">
            <p class="small text-muted-light mb-2">
                Masuk sebagai <strong class="text-white"><?= esc(currentUserName()) ?></strong>
            </p>
            <a class="nav-link" href="<?= site_url('profile') ?>">
                <i class="bi bi-person-gear"></i> Profil Saya
            </a>
            <a class="nav-link" href="<?= base_url() ?>">
                <i class="bi bi-box-arrow-up-left"></i> Lihat Situs
            </a>
            <a class="nav-link text-danger" href="<?= site_url('logout') ?>">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>

    <!-- ============ AREA UTAMA ============ -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-neon btn-sm d-lg-none" type="button"
                        data-bs-toggle="collapse" data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu admin">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h5 mb-0"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted-light d-none d-md-inline" id="liveClock"></span>
                <button class="theme-toggle" type="button" id="themeToggle" aria-label="Ganti tema terang atau gelap">
                    <i class="bi bi-sun-fill"></i>
                </button>
            </div>
        </header>

        <div class="admin-content">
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

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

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
<script>
    // Jam berjalan, mengikuti waktu di perangkat yang membuka halaman
    (function () {
        var clock = document.getElementById('liveClock');
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        var zones = { '-420': 'WIB', '-480': 'WITA', '-540': 'WIT' };

        function pad(n) { return String(n).padStart(2, '0'); }

        function tick() {
            var d = new Date();
            var offset = d.getTimezoneOffset();
            var hours = -offset / 60;
            var zone = zones[offset] || 'GMT' + (hours >= 0 ? '+' : '') + hours;
            clock.textContent = d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() + ', '
                + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds()) + ' ' + zone;
        }

        tick();
        setInterval(tick, 1000);
    })();
</script>
</body>
</html>