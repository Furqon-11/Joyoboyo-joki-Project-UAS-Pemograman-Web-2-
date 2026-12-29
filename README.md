# JOYOBOYO — Jasa Joki Mobile Legends

Website pemesanan jasa joki Mobile Legends. Pelanggan memilih layanan, memesan, membayar lewat QRIS, lalu memantau progres pesanannya. Admin mengelola pesanan, pembayaran, dan laporan dari satu dashboard.

Proyek UAS Pemrograman Web 2 — **Moh. Furqon Trifansyah**, Teknik Informatika, Universitas Nusantara PGRI Kediri.

**Demo:** https://joyoboyo-joki.wuaze.com

## Fitur

| Peran | Yang bisa dilakukan |
| --- | --- |
| Pengunjung | Melihat beranda, About Us, layanan dan harga, galeri, lalu mendaftar |
| Pelanggan | Memesan joki, membayar dengan QRIS, melihat riwayat dan status, mengubah profil |
| Admin | Mengelola pesanan, layanan, pelanggan, pembayaran, galeri, dan laporan transaksi |
| Super admin | Semua fitur admin, ditambah mengelola akun admin |

Tampilan menyesuaikan layar HP dan memiliki tema terang serta gelap.

## Alur Pemesanan

```mermaid
flowchart TD
    A["Daftar atau login"] --> B["Pilih layanan"]
    B --> C["Isi ID game, server, target, jumlah"]
    C --> D{"Data valid?"}
    D -- "Tidak" --> C
    D -- "Ya" --> E["Pesanan: Pending<br>Tagihan: Belum Bayar"]
    E --> F["Bayar lewat QRIS"]
    F --> G["Kirim bukti bayar via WhatsApp"]
    G --> H["Admin memeriksa dana masuk"]
    H --> I["Pembayaran: Lunas"]
    I --> J["Pesanan: Diproses"]
    J --> K["Pesanan: Selesai"]
```

Admin dapat mengubah status pesanan menjadi **Dibatalkan** bila diperlukan. Harga selalu diambil dari database, bukan dari isian form.

## Alur Akses

```mermaid
flowchart LR
    V["Pengunjung"] --> L["Login"]
    L --> C{"Peran akun"}
    C -- "customer" --> P["Pemesanan dan Riwayat"]
    C -- "admin" --> A["Dashboard Admin"]
    C -- "super_admin" --> S["Dashboard Admin<br>+ Kelola Admin"]
```

## Struktur Database

```mermaid
erDiagram
    users ||--o{ orders : "membuat"
    services ||--o{ orders : "dipilih pada"
    orders ||--o| payments : "ditagih lewat"
    users |o--o{ gallery : "mengunggah"
```

## Teknologi

PHP 8.2+, CodeIgniter 4 (pola MVC), MySQL, Bootstrap 5, JavaScript.

## Keamanan

- Password disimpan dalam bentuk hash
- Token CSRF pada form
- Hak akses dibatasi dengan filter sesuai peran
- Pelanggan hanya bisa melihat pesanannya sendiri

## Struktur Folder

```
app/
├── Controllers/   logika halaman (publik, pelanggan, Admin/)
├── Models/        akses tabel database
├── Views/         tampilan
├── Filters/       pembatasan hak akses
└── Database/      migrasi dan data awal
assets/            CSS, JavaScript, gambar
```

## Menjalankan di Komputer

1. Pasang PHP 8.2+, Composer, dan MySQL, lalu buat database kosong.
2. Jalankan `composer install`.
3. Salin `env` menjadi `.env`, lalu isi koneksi database.
4. Ganti `GANTI_PASSWORD_INI` di `app/Database/Seeds/InitialDataSeeder.php`.
5. Jalankan `php spark migrate`.
6. Jalankan `php spark db:seed InitialDataSeeder`.
7. Jalankan `php spark serve`, lalu buka http://localhost:8080.
8. Untuk pembayaran QRIS, simpan gambar QR Anda sebagai `assets/img/qris.png`.
