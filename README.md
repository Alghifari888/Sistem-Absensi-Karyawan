<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
</p>

# 💼 Sistem Absensi & Penggajian Karyawan (Laravel 13)

Selamat datang di Sistem Absensi & HRIS, sebuah aplikasi web komprehensif yang dibangun dari nol menggunakan Laravel 13. Proyek ini dirancang sebagai studi kasus nyata untuk mendemonstrasikan implementasi arsitektur Laravel yang bersih, aman, dan profesional.

Aplikasi ini mengelola alur kerja esensial manajemen sumber daya manusia, mulai dari absensi harian dengan validasi canggih, alur persetujuan lembur dan cuti, hingga perhitungan gaji otomatis yang siap cetak dalam format PDF. Semua disajikan dalam antarmuka yang modern, responsif, dan intuitif berkat Tailwind CSS.

## ✨ Kutipan
> "Aku tidak berilmu; yang berilmu hanyalah DIA. Jika tampak ilmu dariku, itu hanyalah pantulan dari Cahaya-Nya."

## 🎥 Demo
![Demo](./ujicoba.gif)

## 📖 Daftar Isi
1. [Fitur Utama](#-fitur-utama)
2. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
3. [Panduan Instalasi](#-panduan-instalasi)
4. [Akun Demo untuk Login](#-akun-demo-untuk-login)
5. [Struktur Folder](#-struktur-folder--file)
6. [Panduan Kontribusi](#-panduan-kontribusi)

## ✨ Fitur Utama
Sistem ini dilengkapi dengan serangkaian fitur komprehensif untuk manajemen karyawan:

### 👤 Autentikasi Multi-Role
Sistem login yang aman dengan tiga tingkat akses berbeda:
- **Admin**: Memiliki akses penuh ke seluruh sistem, termasuk **Dashboard Operasional** (pantauan kehadiran hari ini, grafik tren 7 hari SVG, estimasi payroll, status QR & aksi cepat), manajemen pengguna (status aktif/nonaktif & masa kontrak), **Peringatan Kontrak Hampir Habis**, dan pengaturan.
- **Atasan**: Dapat menyetujui atau menolak pengajuan lembur dan cuti dari bawahannya.
- **Karyawan**: Dapat melakukan absensi, melihat **Riwayat Absensi & Download Slip Gaji Mandiri (PDF)**, serta mengajukan lembur atau cuti.

### ✅ Absensi Real-time dengan Validasi Canggih
- **Validasi QR Code**: Kode QR unik yang digenerate setiap hari untuk mencegah kecurangan.
- **Validasi GPS & Radius**: Memastikan karyawan hanya bisa absen di dalam radius lokasi kantor yang telah ditentukan.

### 🕒 Manajemen Lembur & Cuti
- Alur pengajuan yang terstruktur dari Karyawan ke Atasan.
- Fitur persetujuan (Approve/Reject) dengan kolom catatan untuk feedback.
- Kemampuan untuk mengunggah dokumen pendukung (misalnya, surat sakit).

### 💰 Penggajian Otomatis
- Perhitungan gaji berdasarkan **Gaji Pokok + Upah Lembur** (dari pengajuan lembur yang disetujui).
- Fitur cetak Slip Gaji individual dalam format PDF yang profesional (oleh Admin maupun mandiri oleh Karyawan).

### 📊 Pelaporan & Audit
- Laporan Absensi Bulanan per karyawan.
- Audit Log untuk melacak semua aktivitas penting yang terjadi di dalam sistem.

### ⚙️ Pengaturan Sistem Dinamis
- Konfigurasi jam kerja (masuk dan pulang), lokasi kantor (latitude & longitude), serta radius absensi yang valid.

## 🛠️ Teknologi yang Digunakan
| Komponen       | Teknologi                               |
|----------------|-----------------------------------------|
| Backend        | PHP 8.3+ (teruji di PHP 8.5), Laravel 13 (13.45+) |
| Frontend       | Blade, Tailwind CSS v3, Alpine.js       |
| Database       | MySQL 8.4+ / MariaDB / SQLite           |
| Server Lokal   | Laragon (Nginx + PHP) / XAMPP           |
| Testing        | Pest PHP (`php artisan test`)           |
| Library Utama  | laravel/breeze, barryvdh/laravel-dompdf, simplesoftwareio/simple-qrcode, blade-ui-kit/blade-heroicons |

## 🚀 Panduan Instalasi

Bagian ini memuat tiga skenario instalasi: untuk pengembangan lokal, deployment ke server VPS (atau shared hosting dengan SSH), dan deployment ke shared hosting tanpa SSH (via cPanel).

---

### A. Instalasi di Komputer Lokal (Untuk Pengembangan)

Langkah-langkah ini ditujukan untuk menyiapkan lingkungan pengembangan di mesin Anda sendiri (misalnya, laptop atau PC).

#### Prasyarat
Pastikan perangkat lunak berikut sudah terinstal di komputer Anda:
- **PHP 8.3+**: [Download PHP](https://www.php.net/downloads.php)
- **Composer**: [Get Composer](https://getcomposer.org/download/)
- **Node.js 16+** (beserta npm): [Download Node.js](https://nodejs.org/)
- **Server Database** (MySQL 5.7+ atau MariaDB): [XAMPP](https://www.apachefriends.org/index.html) atau [Laragon](https://laragon.org/) adalah pilihan populer.
- **Git**: [Download Git](https://git-scm.com/downloads)

#### Langkah-langkah Instalasi

1.  **Clone Repositori**
    Buka terminal, navigasikan ke direktori kerja Anda, lalu jalankan:
    ```bash
    git clone [https://github.com/Alghifari888/sistem_cuti_karyawan.git](https://github.com/Alghifari888/sistem_cuti_karyawan.git)
    cd sistem_cuti_karyawan
    ```

2.  **Install Dependensi (Backend & Frontend)**
    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Lingkungan (.env)**
    Salin file konfigurasi contoh dan generate kunci aplikasi unik.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    > **Catatan:** Pastikan `APP_NAME="Sistem Absensi"` di `.env` diapit tanda kutip karena mengandung spasi.

4.  **Setup Database**
    - Default `.env.example` menggunakan `sqlite`. Jika ingin menggunakan **MySQL**, buat database baru di server MySQL Anda (misalnya, melalui phpMyAdmin) dengan nama `db_sistem_absensi`.
    - Buka file `.env` dan sesuaikan konfigurasinya:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_sistem_absensi
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Migrasi & Seeding Database**
    Perintah ini akan membuat semua tabel + index performa serta mengisinya dengan data demo lengkap (**30 user**, pengaturan kantor & QR harian, riwayat absensi, cuti/izin, lembur, dan audit log) sehingga aplikasi langsung siap dicoba:
    ```bash
    php artisan migrate --seed
    ```
    *(Jika ingin database bersih tanpa data demo di server produksi, jalankan `php artisan migrate` lalu `php artisan db:seed --class=UserSeeder` atau buat akun admin sendiri.)*

6.  **Buat Symbolic Link untuk Storage**
    Penting agar file yang di-upload dapat diakses dari web.
    ```bash
    php artisan storage:link
    ```

7.  **Build Aset & Jalankan Aplikasi**
    - **Jika memakai Laragon / Web Server lokal (tanpa Vite dev server):**
      ```bash
      npm run build
      ```
      Lalu buka virtual host Laragon Anda (misal `http://sistem-absensi-karyawan.test`). *(Pastikan file `public/hot` tidak ada saat server Vite tidak berjalan.)*
    - **Jika sedang development (1 terminal):**
      ```bash
      composer run dev
      ```
      *(Catatan Windows: proses `[logs]` dari `laravel/pail` membutuhkan ekstensi `pcntl`, hal ini normal dan server/Vite tetap berjalan.)*
    - **Atau manual (2 terminal):** `npm run dev` dan `php artisan serve` (`http://127.0.0.1:8000`).

8.  **Akses Aplikasi & Pengaturan Awal**
    Buka aplikasi di browser, login sebagai **Admin**, lalu cek menu **Pengaturan** jika ingin menyesuaikan jam masuk/pulang, koordinat kantor, dan radius absensi (nilai default sudah otomatis terisi jika memakai `--seed`).

---

### B. Deployment ke Server VPS / Shared Hosting (Dengan Akses SSH)

Panduan ini untuk server yang memberikan Anda akses terminal/SSH.

1.  **Clone Repositori**: Hubungkan via SSH, `cd` ke direktori web Anda, lalu `git clone ...`.
2.  **Konfigurasi .env Produksi**:
    - `cp .env.example .env`
    - Edit file `.env`: set `APP_ENV=production`, `APP_DEBUG=false`, dan isi detail database produksi.
    - Jalankan `php artisan key:generate`.
3.  **Install Dependensi Produksi**:
    - `composer install --optimize-autoloader --no-dev`
    - `npm install`
    - `npm run build`
4.  **Migrasi & Optimasi**:
    - `php artisan migrate --seed --force` (gunakan `--seed` hanya jika butuh data awal).
    - `php artisan config:cache`
    - `php artisan route:cache`
    - `php artisan view:cache`
5.  **Konfigurasi Web Server**: Arahkan *Document Root* ke folder `/public` proyek Anda.
6.  **Atur Hak Akses**: `sudo chown -R www-data:www-data storage bootstrap/cache` dan `sudo chmod -R 775 storage bootstrap/cache`.
7.  **Symbolic Link**: `php artisan storage:link`.
8.  **Setup Cron Job**: Untuk generate QR Code harian, tambahkan cron job berikut di server Anda (edit dengan `crontab -e`):
    ```cron
    * * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
    ```

---

### C. Deployment ke Shared Hosting (via cPanel / Tanpa SSH)

Metode ini bersifat manual jika tidak ada akses terminal.

1.  **Persiapan di Lokal**:
    - Jalankan `composer install --optimize-autoloader --no-dev` dan `npm run build`.
    - Hapus folder `node_modules`.
    - Kompres semua file proyek (termasuk folder `vendor`) ke dalam satu file `.zip`.

2.  **Unggah & Ekstrak di cPanel**:
    - Login ke cPanel, buka `File Manager`, masuk ke `public_html`.
    - `Upload` dan `Extract` file `.zip` Anda ke dalam sebuah folder (misal: `sistem-absensi`).

3.  **Atur Struktur Folder**:
    - Pindahkan semua isi dari `sistem-absensi/public` ke `public_html`.
    - Edit file `public_html/index.php`, ubah path-nya:
      ```php
      // Ganti 'sistem-absensi' dengan nama folder Anda
      require __DIR__.'/sistem-absensi/vendor/autoload.php';
      $app = require_once __DIR__.'/sistem-absensi/bootstrap/app.php';
      ```

4.  **Setup Database**:
    - Gunakan `MySQL Database Wizard` di cPanel untuk membuat database, user, dan password.
    - Ekspor database lokal Anda ke file `.sql`.
    - Impor file `.sql` tersebut ke database baru melalui `phpMyAdmin` di cPanel.

5.  **Konfigurasi Final**:
    - Edit file `.env` di dalam folder `sistem-absensi`.
    - Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domainanda.com`.
    - Masukkan detail koneksi database dari cPanel.
    - **Symbolic Link**: Minta bantuan support hosting Anda untuk membuat symbolic link dari `public_html/storage` ke `sistem-absensi/storage/app/public`.
    - **Cron Job**: Cari menu `Cron Jobs` di cPanel. Atur perintah untuk berjalan setiap hari:
      ```bash
      /usr/local/bin/php /home/user_cpanel/public_html/sistem-absensi/artisan schedule:run >> /dev/null 2>&1
      ```
      *(Path PHP mungkin berbeda, cek dokumentasi hosting Anda)*.

## 🔑 Akun Demo untuk Login
`php artisan migrate --seed` mengisi **30 akun demo** (`1` Admin, `2` Atasan, `27` Karyawan) beserta data absensi, cuti, lembur, dan pengaturan default. Akun utama yang dapat langsung digunakan:

-   **Admin**
    -   **Email:** `admin@gmail.com`
    -   **Password:** `Admin1234!`

-   **Atasan**
    -   **Email:** `atasan@gmail.com` (atau `atasan.ops@gmail.com`)
    -   **Password:** `Atasan1234!`

-   **Karyawan**
    -   **Email:** `karyawan@gmail.com` (atau `budi.santoso@gmail.com`, `siti.rahma@gmail.com`, `karyawan1@gmail.com` s.d. `karyawan21@gmail.com`)
    -   **Password:** `Karyawan1234!`

## 📁 Struktur Folder & File
```
sistem-absensi/
├── app/
│   ├── Console/Commands/   # Command QR harian & cek kontrak berakhir
│   ├── Helpers/            # Helper perhitungan jarak GPS (Haversine)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # Dashboard, User, Payroll, QR Code, Audit Log
│   │   │   ├── Atasan/     # Persetujuan cuti & lembur
│   │   │   └── Karyawan/   # Pengajuan cuti & lembur
│   │   └── Middleware/     # Role, status aktif user, & SecurityHeaders
│   ├── Models/             # Model database + caching settings
│   ├── Observers/          # Model observers (audit log & invalidasi cache)
│   └── Policies/           # Policy otorisasi cuti & lembur
├── database/
│   ├── migrations/         # Skema database & index performa
│   └── seeders/            # Setting, User (30), Attendance, Leave, Overtime
├── routes/
│   ├── web.php             # Route aplikasi web
│   ├── auth.php            # Route autentikasi
│   └── console.php         # Scheduler Laravel 13 (QR harian 01:00)
└── resources/
    └── views/              # Tampilan Blade
```

## 📣 Panduan Kontribusi

Kami menyambut baik kontribusi dari siapa pun.

### Melalui Fork (Untuk Non-Kolaborator)
1. Fork repositori ini.
2. Clone fork Anda: `git clone https://github.com/NAMA_ANDA/sistem_cuti_karyawan.git`
3. Buat branch baru: `git checkout -b fitur/nama-fitur-baru`
4. Lakukan perubahan, commit, dan push.
5. Buat Pull Request dari fork Anda ke repositori ini.

### ✅ Pedoman Kontribusi
- Ikuti standar PSR-12 dan gaya kode Laravel.
- Gunakan format Conventional Commits untuk pesan commit yang jelas.
- Fokus pada satu fitur atau perbaikan per Pull Request.

Terima kasih telah berkontribusi! 🙌

## 📄 License (English)

This project is licensed under the MIT License.

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.

---

## 📄 Lisensi (Indonesia)

Proyek ini dilisensikan di bawah Lisensi MIT.

Hak Cipta (c) 2025 Alghifari888

Proyek ini menggunakan Lisensi MIT, yang berarti Anda bebas menggunakan, menyalin, mengubah, dan mendistribusikan perangkat lunak ini, termasuk untuk keperluan komersial, selama menyertakan pemberitahuan hak cipta dan lisensi asli.

Perangkat lunak ini disediakan apa adanya tanpa jaminan apa pun. Pengembang tidak bertanggung jawab atas kerusakan atau masalah yang timbul dari penggunaan perangkat lunak ini.
