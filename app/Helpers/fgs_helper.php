<?php

/**
 * Fungsi bantuan JOYOBOYO.
 * Dimuat otomatis lewat $helpers di BaseController.
 */

/* ---------- Kategori & status ---------- */

function serviceCategories(): array
{
    return [
        'rank'    => 'Joki Rank MLBB',
        'winrate' => 'Joki Winrate',
        'classic' => 'Joki Classic',
        'jobgen'  => 'Layanan Jobgen',
    ];
}

function galleryCategories(): array
{
    return [
        'mlbb'        => 'Mobile Legends',
        'bukti'       => 'Bukti Hasil',
        'dokumentasi' => 'Dokumentasi Layanan',
    ];
}

function orderStatuses(): array
{
    return ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
}

// Pilihan target sesuai kategori layanan
function targetOptions(string $category): array
{
    return match ($category) {
        'rank'    => ['Legend', 'Mythic', 'Mythic Glory'],
        'winrate' => ['Winrate 60%', 'Winrate 70%', 'Winrate 80%'],
        'classic' => ['Mythic', 'Mythic Glory'],
        'jobgen'  => ['Sesuai paket layanan', 'Permintaan khusus'],
        default   => [],
    };
}

/* ---------- Format ---------- */

// Mengubah jam menjadi teks, contoh: 12 => "12 jam", 168 => "7 hari"
function formatEstimate(int $hours): string
{
    if ($hours < 24) {
        return $hours . ' jam';
    }

    $days = intdiv($hours, 24);
    $rest = $hours % 24;

    $text = $days . ' hari';
    if ($rest > 0) {
        $text .= ' ' . $rest . ' jam';
    }
    return $text;
}

function rupiah(float|int|string $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

// Warna badge sesuai status pesanan
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Pending'    => 'badge-status-pending',
        'Diproses'   => 'badge-status-proses',
        'Selesai'    => 'badge-status-selesai',
        'Dibatalkan' => 'badge-status-batal',
        default      => 'badge-status-pending',
    };
}

// Kode pesanan unik, contoh: FGS-20261222-A1B2C3
function generateOrderCode(): string
{
    return 'FGS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

// Link WhatsApp admin, opsional dengan pesan otomatis
function waLink(string $message = ''): string
{
    $text = $message !== '' ? '?text=' . rawurlencode($message) : '';
    return 'https://wa.me/' . config('Fgs')->waNumber . $text;
}

// URL gambar galeri jika file ada di folder public/uploads, null jika tidak ada
function galleryImageUrl(string $filename): ?string
{
    $name = basename($filename);

    if ($name === '' || ! is_file(FCPATH . 'uploads/' . $name)) {
        return null;
    }

    return base_url('uploads/' . rawurlencode($name));
}

/* ---------- Session & hak akses ---------- */

function isLoggedIn(): bool
{
    return session()->has('user_id') && session()->has('role');
}

// Admin Kampus UNP Kediri dan admin biasa sama-sama masuk area admin
function isAdmin(): bool
{
    return isLoggedIn() && in_array(session()->get('role'), ['admin', 'super_admin'], true);
}

// Hanya Admin Kampus UNP Kediri yang dapat mengelola daftar admin
function isSuperAdmin(): bool
{
    return isLoggedIn() && session()->get('role') === 'super_admin';
}

function isCustomer(): bool
{
    return isLoggedIn() && session()->get('role') === 'customer';
}

function currentUserId(): int
{
    return (int) session()->get('user_id');
}

function currentUserName(): string
{
    return (string) session()->get('name');
}

// Halaman tujuan default setelah login, sesuai role
function dashboardPath(): string
{
    return isAdmin() ? 'admin' : 'my-orders';
}
