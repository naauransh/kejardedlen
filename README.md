# KejarDedlen

KejarDedlen adalah aplikasi web untuk membantu mengatur tugas pribadi dan tugas kelompok. Pengguna dapat menentukan prioritas dan deadline, lalu memantau progres agar tugas selesai tepat waktu.

## Fitur utama

- Membuat, mengubah, mencari, dan memfilter tugas pribadi berdasarkan status dan prioritas.
- Mengelola tugas kelompok, mengundang anggota, dan bekerja bersama dalam satu daftar tugas.
- Menentukan status, prioritas, dan deadline untuk setiap tugas.
- Membagi tugas menjadi sub-task dan memantau penyelesaiannya.
- Melihat ringkasan progres, tugas yang terlambat, deadline terdekat, serta grafik tugas yang selesai.
- Mengelola akun dan profil, termasuk pendaftaran, login, dan pemulihan kata sandi.
- Memberikan rating dan ulasan aplikasi.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MySql sebagai database bawaan
- Blade untuk tampilan
- Vite, Tailwind CSS, Bootstrap, Sass, dan JavaScript untuk aset frontend
- Composer dan npm untuk manajemen dependensi

## Instalasi

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang. Lalu jalankan perintah berikut dari terminal:

```bash
git clone https://github.com/naauransh/kejardedlen.git
cd kejardedlen

composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate

npm install
npm run build
```

Konfigurasi `.env.example` sudah menggunakan SQLite. Perintah pembuatan file database di atas diperlukan sebelum migrasi pada instalasi baru.

## Menjalankan project

Jalankan server Laravel dan Vite sekaligus:

```bash
composer run dev
```

Buka alamat yang ditampilkan oleh server (biasanya `http://localhost:8000`). Biarkan proses tersebut tetap berjalan selama menggunakan aplikasi.

Alternatifnya, jalankan Laravel dan Vite di dua terminal terpisah:

```bash
php artisan serve
```

```bash
npm run dev
```


