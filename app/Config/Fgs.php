<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan khusus JOYOBOYO.
 * Akses dari kode dengan: config('Fgs')->waNumber
 */
class Fgs extends BaseConfig
{
    public string $siteName    = 'JOYOBOYO';

    // Nomor WhatsApp admin (format internasional tanpa +)
    public string $waNumber    = '6285941326390';
    public string $waDisplay   = '+62 859-4132-6390';

    // Upload galeri
    public int $maxUploadSize  = 2 * 1024 * 1024; // 2 MB
    public array $allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];
}
