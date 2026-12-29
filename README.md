# Sistem Informasi Manajemen — Jambi Bugar Gym

Aplikasi berbasis web untuk pengelolaan operasional harian **Jambi Bugar Gym**, meliputi manajemen keanggotaan, pencatatan pembayaran, absensi harian, serta pemantauan dashboard secara *real-time*.

## Fitur Utama
- **Autentikasi & Hak Akses (RBAC):** Pemisahan peran **Admin** (kelola penuh) dan **Manajer** (*read-only*).
- **Dashboard Real-Time:** Ringkasan KPI, grafik tren kunjungan harian, komposisi pemasukan, dan peringatan masa aktif anggota.
- **Manajemen Anggota:** CRUD data member, pemisahan Laki-laki/Perempuan, dan perhitungan status masa aktif otomatis (*Aktif*, *Segera Habis*, *Kedaluwarsa*).
- **Pembayaran & Menu Konsumsi:** Pencatatan Iuran Member (perpanjangan otomatis), Visit harian, serta penjualan Makanan & Minuman dengan pengelolaan menu dinamis.
- **Absensi Harian:** Pencatatan kehadiran Member & Visit terpisah berdasarkan sesi dan jenis kelamin.
- **Pengaturan Sistem:** Kustomisasi identitas, logo, warna tema, panel dashboard, dan manajemen data operasional.

## Teknologi
- Laravel (PHP 8.3+) & MySQL
- Tailwind CSS, Alpine.js, Chart.js, Flatpickr

## Instalasi Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
