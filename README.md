# KejarDedlen

KejarDedlen adalah aplikasi web untuk membantu mengatur tugas pribadi dan tugas kelompok. Pengguna dapat menentukan prioritas dan deadline, lalu memantau progres agar tugas selesai tepat waktu.

## Fitur utama

- **Reset kata sandi:** pulihkan akses akun dengan mengatur kata sandi baru.
- **Rating aplikasi:** bagikan penilaian dan pengalaman menggunakan KejarDedlen.
- **Kolaborasi kelompok:** undang anggota dan bagikan tugas untuk dikerjakan bersama.
- **Chat AI:** dapatkan bantuan seputar aplikasi dan pengelolaan tugas.
- **To-do list (CRUD):** tambah, lihat, ubah, dan hapus tugas.
- **Filter tugas:** temukan tugas berdasarkan kategori dan status.
- **Grafik progres:** pantau status tugas melalui grafik donat dan grafik batang.
- **Progres sub-task:** lihat jumlah sub-task yang telah selesai dibandingkan totalnya saat tugas ditandai selesai.
- **Informasi pembuat tugas:** ketahui siapa yang membuat setiap tugas.
- **Pengingat deadline:** kenali tugas yang mendekati tenggat atau sudah terlambat.
- **Pengelolaan pengguna:** kelola akun dan informasi profil pengguna.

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


