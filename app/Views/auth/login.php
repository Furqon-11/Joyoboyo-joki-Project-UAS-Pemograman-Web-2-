<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $old = session()->getFlashdata('oldValues') ?? []; ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="glass-card reveal">
                    <div class="text-center mb-4">
                        <div class="icon-circle mx-auto">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </div>
                        <h1 class="section-title h3 mb-1">Login <span class="gradient-text">Akun</span></h1>
                        <p class="text-muted-light small mb-0">
                            Pelanggan dan admin masuk melalui halaman ini.
                        </p>
                    </div>

                    <?= form_open('login', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc($old['email'] ?? '') ?>" required maxlength="120"
                                   placeholder="nama@email.com" autocomplete="email">
                            <div class="invalid-feedback">Masukkan email yang valid.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                       required placeholder="Masukkan password" autocomplete="current-password">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="password" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Password wajib diisi.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-neon w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    <?= form_close() ?>

                    <p class="text-center text-muted-light small mt-4 mb-0">
                        Belum punya akun?
                        <a href="<?= site_url('register') ?>">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<?= $this->endSection() ?>
