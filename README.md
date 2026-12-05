# E-Surat Desa

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![MySQL](https://img.shields.io/badge/Database-MySQL-00758F)

Sistem Informasi Pelayanan Administrasi Persuratan Desa
Berbasis Web.

## Deskripsi Proyek

E-Surat Desa merupakan aplikasi berbasis web yang
dikembangkan untuk mendukung pelayanan administrasi
persuratan desa secara daring.

Masyarakat dapat mengajukan permohonan surat dan
memantau status pengajuan. Administrator dapat
memeriksa data, memperbarui status pengajuan, dan
menghasilkan dokumen surat dalam format PDF.

## Fitur Utama

- Registrasi dan autentikasi pengguna
- Pembagian hak akses administrator dan masyarakat
- Pengelolaan profil kependudukan
- Formulir pengajuan surat dinamis
- Riwayat dan pemantauan status pengajuan
- Dashboard administrator
- Manajemen akun masyarakat
- Penomoran surat otomatis
- Pembuatan dokumen surat PDF
- Notifikasi status melalui email
- Pengelolaan profil desa

## Jenis Surat

1. Surat Keterangan Domisili
2. Surat Pengantar SKCK
3. Surat Keterangan Tidak Mampu (SKTM)
4. Surat Keterangan Kelahiran
5. Surat Pengantar Nikah

## Teknologi

- Laravel
- PHP
- MySQL
- Laravel Blade
- Bootstrap
- Tailwind CSS
- JavaScript
- DomPDF
- Vite
- Composer

## Tim Pengembang

| Nama | Peran |
| --- | --- |
| Arhamullah Kamaruddin | Project Manager |
| Nurmadinah | Frontend Developer |
| Aco Muh Arrafi Ahmad | Frontend Developer |
| Siti Mawaddah | UI/UX Designer |
| Livia Adi | UI/UX Designer |
| A. Rahmat Rafgali Raja | Backend Developer |
| Suardi | Backend Developer |

## Instalasi

Clone repository:

    git clone https://github.com/devouringblack/e-surat-desa.git
    cd e-surat-desa

Instal dependensi:

    composer install
    npm ci

Buat konfigurasi lokal:

    cp .env.example .env
    php artisan key:generate

Buat database MySQL baru dan sesuaikan konfigurasi
database pada file .env.

Atur variabel INITIAL_ADMIN_NAME, INITIAL_ADMIN_EMAIL,
dan INITIAL_ADMIN_PASSWORD pada file .env sebelum
menjalankan seeder. Gunakan password admin minimal
12 karakter.

Jalankan migration dan seeder pada database baru:

    php artisan migrate --seed

Siapkan penyimpanan dan aset frontend:

    php artisan storage:link
    npm run build

Jalankan aplikasi:

    php artisan serve

Akses aplikasi melalui:

    http://127.0.0.1:8000

## Riwayat Repository

Repository ini berisi hasil impor proyek yang telah
dikembangkan sebelum penggunaan GitHub. Commit
dikelompokkan berdasarkan modul untuk dokumentasi
dan pengelolaan source code.

## Keamanan

File .env, database lokal, kredensial, dan data
pribadi masyarakat tidak disertakan dalam repository.

## Informasi Proyek

Proyek Perangkat Lunak (PPL)
Program Studi Informatika
Fakultas Teknik
Universitas Sulawesi Barat
2026
