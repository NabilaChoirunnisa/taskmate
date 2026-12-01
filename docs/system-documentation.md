# Dokumentasi Sistem TaskMate

## Tujuan
TaskMate adalah aplikasi manajemen tugas akademik pribadi berbasis PHP, MySQL, JavaScript, dan Docker. Aplikasi membantu satu pengguna mencatat, memprioritaskan, menjadwalkan, dan memantau tugas akademik.

## Ruang lingkup pengguna
Versi ini dirancang untuk satu pengguna pada lingkungan lokal. Aplikasi tidak menyediakan login, registrasi, atau pemisahan data antar akun. Seluruh tugas pada database merupakan daftar tugas pribadi pengguna aplikasi.

## Arsitektur
- Presentation layer: `index.php`, CSS, dan JavaScript.
- API layer: `api/tasks.php`, menggunakan HTTP GET, POST, PUT, dan DELETE.
- Application/model layer: `app/Models/Task.php` dan `app/Controllers/TaskController.php`.
- Data access: PDO melalui `config/database.php`.
- Database: MySQL 8.0 di container `taskmate_db`.
- Web server: Apache dan PHP 8.3 di container `taskmate_app`.

## Fitur
1. Dashboard ringkasan jumlah tugas dan progres.
2. CRUD tugas.
3. Pencarian dan filter.
4. Kalender deadline.
5. Statistik status dan prioritas.
6. Ekspor CSV.
7. Pengingat deadline melalui browser notification API.

## Struktur data
Tabel `tasks` memakai kolom `id`, `title`, `description`, `category`, `priority`, `deadline`, `status`, `created_at`, dan `updated_at`. Tidak diperlukan tabel `users` atau kolom `user_id` untuk ruang lingkup satu pengguna.

## Batasan notifikasi
Notifikasi merupakan pengingat pada browser ketika halaman TaskMate terbuka. Ini bukan push notification server-side dan tidak berjalan ketika browser/perangkat ditutup.

## Batasan keamanan dan penggunaan
Versi ini ditujukan untuk penggunaan pribadi pada komputer lokal. Karena tidak ada autentikasi, jangan mempublikasikan aplikasi ini ke internet atau jaringan publik tanpa menambahkan autentikasi, otorisasi, proteksi CSRF, dan pengamanan konfigurasi.
