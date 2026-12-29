<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $old = session()->getFlashdata('oldValues') ?? []; ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="glass-card reveal">
                    <div class="text-center mb-4">
                        <div class="icon-circle mx-auto">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h1 class="section-title h3 mb-1">Daftar <span class="gradient-text">Akun Baru</span></h1>
                        <p class="text-muted-light small mb-0">
                            Akun pelanggan dibutuhkan untuk memesan dan memantau progres.
                        </p>
                    </div>

                    <?= form_open('register', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= esc($old['name'] ?? '') ?>" required minlength="3" maxlength="100"
                                   placeholder="Nama Anda" autocomplete="name">
                            <div class="invalid-feedback">Nama minimal 3 karakter.</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc($old['email'] ?? '') ?>" required maxlength="120"
                                   placeholder="nama@email.com" autocomplete="email">
                            <div class="invalid-feedback">Masukkan email yang valid.</div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor WhatsApp <span class="text-muted-light small">(opsional)</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?= esc($old['phone'] ?? '') ?>" maxlength="20"
                                   placeholder="081234567890" autocomplete="tel">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                       required minlength="8" data-password
                                       placeholder="Minimal 8 karakter, huruf dan angka"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="password" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Password minimal 8 karakter.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                       required data-password-confirm
                                       placeholder="Ulangi password" autocomplete="new-password">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="password_confirm" aria-label="Tampilkan konfirmasi password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Konfirmasi password tidak sama.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-neon w-100">
                            <i class="bi bi-person-check"></i> Daftar Sekarang
                        </button>
                    <?= form_close() ?>

                    <p class="text-center text-muted-light small mt-4 mb-0">
                        Sudah punya akun?
                        <a href="<?= site_url('login') ?>">Login di sini</a>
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
