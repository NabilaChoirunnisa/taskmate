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

## Implementasi Object-Oriented Programming (OOP)

TaskMate menerapkan konsep Object-Oriented Programming (OOP) menggunakan PHP.

### 1. Inheritance

Class `Task` mewarisi class `BaseModel` menggunakan keyword `extends`.

```php
class Task extends BaseModel
```

Class `BaseModel` menyediakan koneksi database melalui properti `$db`. Class `Task` menggunakan koneksi tersebut untuk menjalankan operasi database.

### 2. Encapsulation

Class `BaseModel` menggunakan access modifier `protected` pada properti `$db`.

Class `Task` menggunakan konstanta `private` untuk membatasi akses terhadap daftar status dan prioritas tugas. Method `normalize()` juga menggunakan access modifier `private` karena hanya digunakan di dalam class Task.

### 3. Constructor

Constructor pada `BaseModel` menerima objek PDO sebagai parameter dan menyimpannya ke properti `$db`.

```php
public function __construct(PDO $db)
{
    $this->db = $db;
}
```

### 4. Controller

Class `TaskController` bertanggung jawab mengatur alur pengambilan data tugas dengan meneruskan permintaan ke class `Task`.

Method yang tersedia meliputi:

- `index()`: mengambil seluruh data tugas berdasarkan filter yang diberikan.
- `show()`: mengambil satu data tugas berdasarkan ID.

Operasi penambahan, pembaruan, dan penghapusan tugas masih dipanggil langsung melalui objek `Task` pada file `api/tasks.php`.

### 5. Pemisahan Tanggung Jawab

Implementasi ini memisahkan tanggung jawab antara Controller, Model, dan API. Controller menangani pengambilan data melalui Model, sedangkan Model menangani operasi database dan validasi data tugas. File API menangani HTTP request, pemanggilan operasi, dan HTTP response.
