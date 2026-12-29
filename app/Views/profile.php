<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $old = session()->getFlashdata('oldValues') ?? []; ?>

<section class="py-4 profile-page">
    <div class="container">
        <div class="mb-4 reveal">
            <h1 class="section-title h2 mb-2">Profil <span class="gradient-text">Saya</span></h1>
            <p class="text-muted-light mb-0">Kelola data akun dan keamanan login Anda.</p>
        </div>

        <div class="row g-4 align-items-start justify-content-center">
            <!-- ============ INFORMASI AKUN ============ -->
            <div class="col-lg-4 reveal">
                <div class="glass-card text-center">
                    <div class="icon-circle mx-auto">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h2 class="h5 text-white mb-1"><?= esc($user['name']) ?></h2>
                    <span class="badge-neon d-inline-block mb-4">
                        <?= $user['role'] === 'super_admin' ? 'Super Admin' : ($user['role'] === 'admin' ? 'Administrator' : 'Pelanggan') ?>
                    </span>

                    <dl class="row small text-start mb-0">
                        <dt class="col-5 text-muted-light">Email</dt>
                        <dd class="col-7 text-white text-break mb-2"><?= esc($user['email']) ?></dd>

                        <dt class="col-5 text-muted-light">WhatsApp</dt>
                        <dd class="col-7 text-white mb-2"><?= esc($user['phone'] ?: '-') ?></dd>

                        <dt class="col-5 text-muted-light">Terdaftar</dt>
                        <dd class="col-7 text-white mb-0"><?= esc(date('d M Y', strtotime($user['created_at']))) ?></dd>
                    </dl>
                </div>
            </div>

            <div class="col-lg-8">
                <!-- ============ EDIT PROFIL ============ -->
                <div class="glass-card mb-4 reveal">
                    <h2 class="h5 text-white mb-4">Ubah Profil</h2>

                    <?= form_open('profile/update', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="form-control" required
                                       minlength="3" maxlength="100"
                                       value="<?= esc($old['name'] ?? $user['name']) ?>" autocomplete="name">
                                <div class="invalid-feedback">Nama minimal 3 karakter.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor WhatsApp <span class="text-muted-light small">(opsional)</span></label>
                                <input type="tel" id="phone" name="phone" class="form-control" maxlength="20"
                                       value="<?= esc($old['phone'] ?? (string) $user['phone']) ?>"
                                       placeholder="081234567890" autocomplete="tel">
                            </div>

                            <div class="col-12">
                                <label for="email_display" class="form-label">Email</label>
                                <input type="email" id="email_display" class="form-control" disabled
                                       value="<?= esc($user['email']) ?>">
                                <div class="form-text text-muted-light">
                                    Email tidak dapat diubah. Hubungi admin jika perlu perubahan.
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-neon mt-4">
                            <i class="bi bi-save"></i> Simpan Profil
                        </button>
                    <?= form_close() ?>
                </div>

                <!-- ============ GANTI PASSWORD ============ -->
                <div class="glass-card reveal">
                    <h2 class="h5 text-white mb-4">Ganti Password</h2>

                    <?= form_open('profile/password', ['novalidate' => 'novalidate', 'data-validate' => '']) ?>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <div class="input-group">
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control" required autocomplete="current-password">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="current_password" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Masukkan password saat ini.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="new_password" name="new_password"
                                       class="form-control" required minlength="8" data-password
                                       autocomplete="new-password" placeholder="Password baru">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="new_password" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Password minimal 8 karakter.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="new_password_confirm" class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="new_password_confirm" name="new_password_confirm"
                                       class="form-control" required data-password-confirm autocomplete="new-password">
                                <button class="btn btn-outline-neon" type="button"
                                        data-toggle-password="new_password_confirm" aria-label="Tampilkan konfirmasi password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Konfirmasi password tidak sama.</div>
                            </div>
                        </div>
                        <div class="col-12 form-text text-muted-light mt-2">
                            <i class="bi bi-info-circle"></i> Minimal 8 karakter, berisi huruf dan angka.
                        </div>
                        </div>

                        <button type="submit" class="btn btn-neon">
                            <i class="bi bi-shield-lock"></i> Ubah Password
                        </button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<?= $this->endSection() ?>