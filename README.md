# SIPOLAR 

**Sistem Pengajuan Proposal Seminar Proposal (SEMPRO)**

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Status](https://img.shields.io/badge/Status-Final_Revisi_Magang-blue)

## Deskripsi

SIPOLAR merupakan aplikasi berbasis web yang dikembangkan sebagai proyek magang untuk mendukung proses pengajuan Seminar Proposal (SEMPRO). Sistem membantu pengelolaan data akademik, pencatatan penetapan pembimbing, pengajuan dan revisi proposal, pergantian pembimbing, serta penjadwalan seminar.

Versi 2 berfokus pada penyederhanaan struktur controller berdasarkan proses bisnis, sentralisasi pengelolaan akun, dan pemisahan kewenangan administratif serta akademik melalui Role-Based Access Control (RBAC).

## Fitur dan hak akses

| Role | Kewenangan utama |
| --- | --- |
| **Admin** | Mengelola data mahasiswa dan dosen, membuat akun dan mereset password, mencatat penetapan pembimbing berdasarkan keputusan Kaprodi, memantau proposal dan permohonan pergantian pembimbing, serta mengelola jadwal SEMPRO. |
| **Kaprodi** | Meninjau, menyetujui atau menolak permohonan pergantian pembimbing sesuai program studi, serta mengakses informasi akademik sesuai kewenangannya. |
| **Dosen** | Melihat mahasiswa bimbingan, mengakses dokumen proposal mahasiswa bimbingan, memberikan catatan revisi, dan menyetujui proposal. |
| **Mahasiswa** | Mengajukan proposal, mengunggah revisi, melihat catatan review dan status proposal, mengajukan pergantian pembimbing, serta melihat jadwal SEMPRO miliknya. |

Kaprodi merupakan dosen yang diberi role tambahan berdasarkan penetapan institusi. Admin tidak berwenang memutuskan permohonan pergantian pembimbing maupun membuka dokumen PDF proposal hanya dengan role Admin.

### Alur proses bisnis

1. Admin mencatat penetapan pembimbing awal berdasarkan keputusan Kaprodi di luar sistem.
2. Mahasiswa mengajukan proposal kepada dosen pembimbing.
3. Dosen meninjau proposal, meminta revisi atau menyetujui proposal.
4. Apabila diperlukan sebelum proposal disetujui, mahasiswa dapat mengajukan pergantian pembimbing. Kaprodi memutuskan permohonan tersebut dan Admin memantau hasilnya.
5. Admin menetapkan jadwal SEMPRO untuk proposal yang telah disetujui.
6. Mahasiswa melihat jadwal SEMPRO melalui akun masing-masing.

Sistem mempertahankan riwayat status proposal, versi dokumen, pergantian pembimbing, dan pencatatan identitas pengambil keputusan pada transaksi terkait.

## Teknologi

- Laravel 12, PHP (persyaratan Composer: `^8.2`), dan MySQL.
- Blade, Tailwind CSS 4, Vite 6, dan JavaScript.
- Spatie Laravel Permission 6 untuk RBAC.
- Composer, npm, dan Git untuk pengelolaan dependensi serta source code.

## Arsitektur aplikasi

| Komponen | Tanggung jawab |
| --- | --- |
| `BimbinganController` | Proses pencatatan penetapan pembimbing dan data bimbingan. |
| `PergantianBimbinganController` | Pengajuan, monitoring, serta keputusan pergantian pembimbing. |
| `ProposalController` | Pengajuan, revisi, review, persetujuan, dan monitoring proposal. |
| `DokumenProposalController` | Preview dan unduh dokumen dengan validasi akses. |
| `JadwalController` | Pengelolaan dan akses jadwal SEMPRO. |
| `Admin/MahasiswaController` | Pengelolaan data akademik mahasiswa. |
| `Admin/DosenController` | Pengelolaan data akademik dosen. |
| `UserService` | Logika bersama untuk pembuatan akun mahasiswa/dosen dan reset password. |
| `SipolarRoleSeeder` | Konfigurasi role dan permission. |

Controller berada pada `app/Http/Controllers`, service pada `app/Services`, model pada `app/Models`, dan tampilan Blade pada `resources/views`.

### Matriks RBAC

| Permission | Admin | Kaprodi | Dosen | Mahasiswa |
| --- | :---: | :---: | :---: | :---: |
| `users.manage` | ✓ | – | – | – |
| `bimbingan.record` | ✓ | – | – | – |
| `bimbingan.view.all` | ✓ | ✓ | – | – |
| `bimbingan.view.own` | – | – | ✓ | – |
| `pergantian.monitor` | ✓ | ✓ | – | – |
| `pergantian.decide` | – | ✓ | – | – |
| `pergantian.request` | – | – | – | ✓ |
| `proposal.submit` | – | – | – | ✓ |
| `proposal.review` | – | – | ✓ | – |
| `proposal.approve` | – | – | ✓ | – |
| `jadwal.manage` | ✓ | – | – | – |
| `jadwal.view.own` | – | – | – | ✓ |
| `monitoring.view` | ✓ | ✓ | – | – |

Matriks memuat 13 permission yang dikonfigurasi pada seeder. Pengguna dengan role `kaprodi` dan `dosen` memperoleh gabungan permission kedua role tersebut. Akses aktual juga dibatasi oleh relasi akademik, cakupan prodi, dan validasi pada proses bisnis terkait.

## Panduan instalasi lokal

Panduan berikut ditujukan untuk instalasi baru dengan database MySQL kosong. Jangan gunakan perintah inisialisasi akun untuk menimpa akun pada database yang sudah digunakan.

### 1. Prasyarat

- PHP 8.2 atau versi kompatibel yang memenuhi `composer.lock` (lingkungan pengembangan proyek menggunakan PHP 8.3).
- Composer 2 dan ekstensi PHP yang diperlukan Laravel, termasuk PDO MySQL.
- MySQL, misalnya melalui Laragon atau XAMPP.
- Node.js versi yang kompatibel dengan Vite 6 dan npm.
- Git.

### 2. Clone dan instal dependensi

Contoh perintah berikut menggunakan PowerShell dari direktori kerja yang diinginkan.

```powershell
git clone https://github.com/aisyahnrul/sempro.git
cd sempro
Copy-Item .env.example .env
composer install
php artisan key:generate
npm ci
npm run build
```

Perintah penyalinan `.env` di atas hanya untuk hasil clone baru. Apabila `.env` sudah tersedia, jangan menimpanya. Gunakan `composer install` dan `npm ci` agar instalasi mengikuti lockfile.

### 3. Konfigurasi database

Aktifkan MySQL dan buat database kosong bernama `sipolar` melalui phpMyAdmin atau konsol MySQL. Sesuaikan pengaturan pada `.env` dengan lingkungan lokal:

```dotenv
APP_NAME="SIPOLAR"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipolar
DB_USERNAME=root
DB_PASSWORD=
```

Nama pengguna dan password database di atas hanyalah contoh konfigurasi lokal. Gunakan kredensial lingkungan masing-masing dan jangan unggah `.env` ke GitHub.

### 4. Migration dan seeding RBAC

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed --class=SipolarRoleSeeder
php artisan permission:cache-reset
```

Seeder menyiapkan empat role dan 13 permission. Seeder tidak membuat akun awal atau data program studi pada database kosong.

### 5. Inisialisasi program studi dan Admin pertama

Jalankan dari terminal pengelola sistem yang berwenang:

```powershell
php artisan tinker
```

Masukkan setiap perintah PHP berikut secara terpisah pada Tinker. Kode `TI` dan nama program studi adalah contoh yang dapat disesuaikan untuk satu prodi yang digunakan.

```php
\App\Models\Prodi::firstOrCreate(['kode_prodi' => 'TI'], ['nama_prodi' => 'Teknik Informatika']);
$password = \Illuminate\Support\Str::random(24);
$admin = \App\Models\User::create(['username' => 'admin', 'password' => \Illuminate\Support\Facades\Hash::make($password), 'role_legacy' => 'admin', 'must_change_password' => true]);
$admin->assignRole('admin');
$password;
```

Simpan password sementara yang ditampilkan dengan aman. Password tersebut dibangkitkan secara lokal, bukan password bawaan repository. Jalankan pembuatan akun ini sekali pada database kosong; jangan mengulang jika username tersebut sudah ada. Keluar dari Tinker dengan `exit`.

### 6. Jalankan aplikasi

```powershell
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000). Login dengan akun Admin yang telah dibuat dan ganti password sementara. Admin kemudian dapat menambahkan data dosen dan mahasiswa melalui aplikasi.

Untuk pengembangan frontend, jalankan `npm run dev` pada terminal terpisah. Build aset menggunakan `npm run build` setelah perubahan frontend.

### 7. Berikan role Kaprodi

Setelah Admin membuat akun dan data dosen pada prodi yang sesuai, pengelola sistem yang berwenang dapat memberikan role Kaprodi kepada dosen yang telah ditetapkan institusi.

```powershell
php artisan sipolar:init-prodi TI "Teknik Informatika" NIP_DOSEN_KAPRODI
```

Ganti `NIP_DOSEN_KAPRODI` dengan NIP dosen yang sudah terdaftar. Gunakan kode dan nama prodi yang telah dibuat pada langkah 5. Command memvalidasi akun dosen, kesesuaian prodi, dan keberadaan pemilik role Kaprodi lain. Command tidak mengangkat atau mengganti pejabat secara otomatis.

## Keamanan dan ruang lingkup

- Hak akses dikelola melalui RBAC, middleware, dan validasi kewenangan sesuai proses bisnis.
- Password akun disimpan dalam bentuk hash. Pembuatan akun dan reset password menghasilkan password sementara serta mewajibkan pengguna menggantinya.
- Dokumen proposal disimpan secara privat pada disk `local` (`storage/app/private`). Akses dokumen dilakukan melalui controller yang memvalidasi pengguna, bukan melalui tautan publik langsung.
- Penetapan jabatan struktural Kaprodi berada di luar ruang lingkup SIPOLAR. Tabel `riwayat_jabatan` dihapus melalui migration baru; migration historis tetap disimpan.
- Sistem saat ini berfokus pada satu program studi. Dukungan operasional multi-prodi belum menjadi ruang lingkup proyek.
- File `.env`, dokumen proposal, log, dan backup database tidak disertakan dalam repository. Untuk produksi, gunakan `APP_DEBUG=false`, kredensial yang aman, dan konfigurasi server yang sesuai.

## Pengujian dan pemeliharaan

Pengujian manual telah dilakukan pada alur autentikasi, akun, penetapan dan pergantian pembimbing, pengajuan serta review proposal, jadwal SEMPRO, dan pembatasan akses. Hasil pengujian tersebut berdasarkan lingkungan pengembangan proyek, bukan audit keamanan independen.

Untuk pemeriksaan instalasi, gunakan:

```powershell
php artisan migrate:status
php artisan route:list
```

Sebelum menjalankan migration pada database berisi data, buat backup terlebih dahulu. Jangan menggunakan `migrate:fresh` pada database yang ingin dipertahankan. Rollback migration penghapusan tabel dapat membentuk kembali struktur tabel, tetapi tidak memulihkan isinya.

## Status proyek

SIPOLAR V2 merupakan hasil finalisasi revisi teknis proyek magang. Repository ini disiapkan untuk peninjauan mentor dan dokumentasi pengembangan.
