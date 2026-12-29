# JOYOBOYO

Website pemesanan jasa joki Mobile Legends (CodeIgniter 4, Bootstrap 5, MySQL). Proyek UAS Pemrograman Web 2.

Website: https://joyoboyo-joki.wuaze.com

## Menjalankan di komputer

1. Pasang PHP 8.2+, Composer, dan MySQL.
2. `composer install`
3. Salin `env` menjadi `.env`, lalu isi koneksi database.
4. Ganti `GANTI_PASSWORD_INI` di `app/Database/Seeds/InitialDataSeeder.php`.
5. `php spark migrate`
6. `php spark db:seed InitialDataSeeder`
7. `php spark serve`
8. Untuk pembayaran QRIS, simpan gambar QR Anda sebagai `assets/img/qris.png`.
