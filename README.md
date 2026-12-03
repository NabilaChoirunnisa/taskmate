# TaskMate Academic

**Aplikasi Manajemen Tugas Akademik Berbasis Web**

## Identitas Mahasiswa

| Keterangan | Identitas |
|---|---|
| Nama | Nabila Choirunnisa |
| NIM | 2371020022 |
| Kelas | 7 D |

## Tautan Proyek

- Repository GitHub: https://github.com/NabilaChoirunnisa/taskmate
- Video Tutorial: [Lihat Video Tutorial TaskMate Academic]( https://drive.google.com/drive/folders/1Jp2QxNqL84wJY7kGsGIeK9KzCXg5IBlF?usp=drive_link )

---

## 1. Deskripsi Aplikasi

TaskMate Academic merupakan aplikasi manajemen tugas akademik berbasis web yang dirancang untuk membantu pengguna mengelola aktivitas dan pekerjaan akademik secara terstruktur.

Aplikasi ini menyediakan fitur pencatatan tugas, pengaturan prioritas, pemantauan progres, pengelolaan deadline, kalender akademik, statistik tugas, serta ekspor laporan.

TaskMate dikembangkan menggunakan PHP, MySQL, JavaScript, dan Docker. Aplikasi dirancang untuk penggunaan pribadi oleh satu pengguna pada lingkungan lokal.

## 2. Fitur Utama

| Fitur | Deskripsi |
|---|---|
| Dashboard | Menampilkan ringkasan jumlah tugas dan progres pengerjaan. |
| Manajemen Tugas | Menambahkan, melihat, mengubah, dan menghapus tugas (CRUD). |
| Pencarian | Mencari tugas berdasarkan judul, deskripsi, dan kategori. |
| Filter | Menyaring tugas berdasarkan status, prioritas, dan kategori. |
| Kalender | Menampilkan jadwal tugas berdasarkan deadline. |
| Statistik | Menampilkan ringkasan tugas berdasarkan status dan prioritas. |
| Ekspor CSV | Mengunduh data tugas dalam format CSV. |
| Notifikasi | Memberikan pengingat deadline melalui browser. |

### Informasi Tugas

Setiap tugas memiliki atribut:
- Judul tugas.
- Deskripsi.
- Kategori.
- Prioritas.
- Deadline.
- Status pengerjaan.

**Status pengerjaan:**
1. Belum Dikerjakan.
2. Sedang Dikerjakan.
3. Selesai.

**Tingkat prioritas:**
1. Rendah.
2. Sedang.
3. Tinggi.

## 3. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| PHP 8.3 | Pemrosesan logika aplikasi dan API. |
| MySQL 8.0 | Penyimpanan data tugas. |
| HTML5 | Struktur halaman aplikasi. |
| CSS3 | Tampilan dan desain antarmuka. |
| JavaScript | Interaksi pengguna dan pengelolaan fitur dinamis. |
| PDO | Penghubung aplikasi dengan database. |
| Apache | Web server. |
| Docker | Menjalankan lingkungan aplikasi dan database. |
| Docker Compose | Mengelola container aplikasi dan database. |

## 4. Arsitektur Sistem

TaskMate menggunakan pemisahan tanggung jawab antara antarmuka, API, Controller, Model, dan database.

Komponen sistem terdiri atas:

1. **Presentation Layer**

   Mengelola tampilan dan interaksi pengguna melalui `index.php`, CSS, dan JavaScript.

2. **API Layer**

   Menangani komunikasi antara antarmuka dan server melalui `api/tasks.php` menggunakan metode HTTP.

3. **Controller Layer**

   Class `TaskController` mengatur proses pengambilan data tugas dengan meneruskan permintaan kepada Model.

4. **Model Layer**

   Class `Task` menangani operasi database dan validasi data tugas. Class ini mewarisi `BaseModel`.

5. **Data Access Layer**

   Menggunakan PHP Data Objects (PDO) untuk menghubungkan aplikasi dengan MySQL.

6. **Database Layer**

   Menyimpan informasi tugas pada tabel `tasks`.

### Alur Kerja Sistem

Browser pengguna → Antarmuka TaskMate → JavaScript → API → Controller/Model → PDO → MySQL.

Untuk operasi penambahan, pembaruan, dan penghapusan, endpoint API memanggil objek Model secara langsung. Controller digunakan untuk operasi pengambilan data.

## 5. Struktur Direktori

```text
taskmate/
│
├── api/
│   └── tasks.php
│
├── app/
│   ├── Controllers/
│   │   └── TaskController.php
│   │
│   ├── Core/
│   │   └── BaseModel.php
│   │
│   └── Models/
│       └── Task.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   │
│   └── js/
│       └── app.js
│
├── config/
│   └── database.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── docs/
│   └── system-documentation.md
│
├── .env
├── .env.example
├── .gitignore
├── Dockerfile
├── docker-compose.yml
├── index.php
└── README.md
```

### Keterangan Direktori

- `api/`: endpoint komunikasi aplikasi.
- `app/Controllers/`: pengelolaan alur permintaan.
- `app/Core/`: class dasar aplikasi.
- `app/Models/`: operasi database dan validasi data tugas.
- `assets/`: file CSS dan JavaScript.
- `config/`: konfigurasi koneksi database.
- `database/`: skema dan data contoh database.
- `docs/`: dokumentasi teknis sistem.

## 6. Struktur Database

TaskMate menggunakan database bernama `taskmate_db` dengan tabel utama `tasks`.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key dan auto increment. |
| title | VARCHAR(255) | Judul tugas. |
| description | TEXT | Deskripsi tugas. |
| category | VARCHAR(100) | Kategori tugas. |
| priority | VARCHAR(50) | Tingkat prioritas. |
| deadline | DATE | Batas waktu pengerjaan. |
| status | VARCHAR(50) | Status pengerjaan. |
| created_at | TIMESTAMP | Waktu pembuatan tugas. |
| updated_at | TIMESTAMP | Waktu pembaruan tugas. |

Database menggunakan MySQL dengan storage engine InnoDB dan karakter UTF-8 (`utf8mb4`).

File skema database tersedia pada:

`database/schema.sql`

Data contoh opsional tersedia pada:

`database/seed.sql`

**Catatan:** Jangan menjalankan data contoh jika tidak ingin menambahkan data baru ke database yang sudah berisi data penting.

## 7. Dokumentasi REST API

TaskMate menyediakan API untuk mengelola data tugas menggunakan metode HTTP dan format JSON.

### Base URL

```text
http://localhost:8080/api/tasks.php
```

### Daftar Endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/tasks.php` | Mengambil seluruh tugas. |
| GET | `/api/tasks.php?id=1` | Mengambil tugas berdasarkan ID. |
| POST | `/api/tasks.php` | Menambahkan tugas. |
| PUT | `/api/tasks.php?id=1` | Memperbarui tugas. |
| DELETE | `/api/tasks.php?id=1` | Menghapus tugas. |

### Parameter Pencarian dan Filter

Endpoint GET mendukung parameter:

- `q`: mencari berdasarkan judul, deskripsi, atau kategori.
- `status`: menyaring berdasarkan status.
- `priority`: menyaring berdasarkan prioritas.
- `category`: menyaring berdasarkan kategori.

Contoh:

```text
http://localhost:8080/api/tasks.php?q=skripsi&priority=Tinggi
```

### Contoh Request POST

Method: `POST`

Endpoint:

```text
http://localhost:8080/api/tasks.php
```

Header:

```text
Content-Type: application/json
```

Body JSON:

```json
{
  "title": "Menyelesaikan Bab 2",
  "description": "Menyusun tinjauan pustaka",
  "category": "Tugas Akhir",
  "priority": "Tinggi",
  "deadline": "2026-12-15",
  "status": "Belum Dikerjakan"
}
```

### Contoh Request PUT

Method: `PUT`

Endpoint:

```text
http://localhost:8080/api/tasks.php?id=1
```

Body JSON menggunakan struktur data yang sama dengan request POST.

### Contoh Request DELETE

Method: `DELETE`

Endpoint:

```text
http://localhost:8080/api/tasks.php?id=1
```

### Validasi Data

| Atribut | Ketentuan |
|---|---|
| title | Wajib diisi, maksimal 255 karakter. |
| description | Deskripsi tugas, boleh kosong. |
| category | Kategori tugas, boleh kosong. |
| priority | Rendah, Sedang, atau Tinggi. |
| deadline | Format tanggal YYYY-MM-DD atau kosong. |
| status | Belum Dikerjakan, Sedang Dikerjakan, atau Selesai. |

### HTTP Response

| Kode | Keterangan |
|---|---|
| 200 | Request berhasil. |
| 201 | Data berhasil dibuat. |
| 400 | Request tidak valid. |
| 404 | Data tidak ditemukan. |
| 405 | Metode HTTP tidak diizinkan. |
| 422 | Validasi input gagal. |
| 500 | Terjadi kesalahan server. |

## 8. Instalasi dan Konfigurasi

### Persyaratan

Sebelum menjalankan TaskMate, pastikan perangkat memiliki:

- Docker Desktop.
- Visual Studio Code.
- Git (untuk clone repository).

Laragon tidak diperlukan untuk menjalankan aplikasi karena PHP, Apache, dan MySQL berjalan melalui Docker.

### Langkah 1. Clone Repository

Buka terminal dan jalankan:

```bash
git clone https://github.com/NabilaChoirunnisa/taskmate.git
```

Masuk ke direktori proyek:

```bash
cd taskmate
```

### Langkah 2. Konfigurasi Environment

Salin file contoh konfigurasi:

PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_HOST=db
DB_NAME=taskmate_db
DB_USER=root
DB_PASSWORD=password_database
MYSQL_ROOT_PASSWORD=password_database
```

Gunakan password yang sama untuk `DB_PASSWORD` dan `MYSQL_ROOT_PASSWORD`.

File `.env` berisi konfigurasi pribadi dan tidak boleh diunggah ke repository GitHub. Gunakan `.env.example` sebagai contoh konfigurasi.

### Langkah 3. Menjalankan Docker

Jalankan:

```bash
docker compose up -d --build
```

Perintah tersebut membangun image aplikasi dan menjalankan container aplikasi serta database.

### Langkah 4. Inisialisasi Database

Untuk instalasi baru, pastikan database `taskmate_db` sudah tersedia dan container database dalam kondisi berjalan.

Jalankan perintah berikut di PowerShell untuk membuat tabel berdasarkan skema:

```powershell
Get-Content .\database\schema.sql -Raw | docker exec -i taskmate_db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" taskmate_db'
```

Skema menggunakan `CREATE TABLE IF NOT EXISTS`, sehingga tidak membuat ulang tabel yang sudah tersedia.

Langkah ini diperlukan pada instalasi baru yang belum memiliki tabel `tasks`.

### Langkah 5. Memeriksa Container

Jalankan:

```bash
docker compose ps
```

Pastikan container aplikasi dan database berjalan dengan status yang sesuai. Container database harus berstatus healthy.

### Langkah 6. Membuka Aplikasi

Buka browser dan akses:

```text
http://localhost:8080
```

TaskMate siap digunakan.

## 9. Pengujian Aplikasi

Berikut skenario pengujian fitur utama TaskMate.

| No. | Fitur | Hasil yang Diharapkan |
|---|---|---|
| 1 | Tambah tugas | Data berhasil disimpan. |
| 2 | Tampilkan tugas | Data muncul pada daftar tugas. |
| 3 | Edit tugas | Perubahan data berhasil disimpan. |
| 4 | Hapus tugas | Data terhapus dari database. |
| 5 | Pencarian | Sistem menampilkan hasil sesuai kata kunci. |
| 6 | Filter | Sistem menampilkan data sesuai kriteria. |
| 7 | Kalender | Deadline muncul pada tanggal yang sesuai. |
| 8 | Statistik | Ringkasan mengikuti kondisi data. |
| 9 | Ekspor CSV | Data berhasil diunduh dalam format CSV. |
| 10 | Notifikasi | Browser memberikan pengingat sesuai kondisi deadline. |

### Pengujian API Menggunakan PowerShell

**1. Mengambil seluruh data tugas**

```powershell
Invoke-RestMethod "http://localhost:8080/api/tasks.php"
```

**2. Mencari tugas**

```powershell
Invoke-RestMethod "http://localhost:8080/api/tasks.php?q=skripsi"
```

**3. Menambahkan tugas**

```powershell
$body = @{
    title = "Pengujian API"
    description = "Menguji penambahan data"
    category = "Akademik"
    priority = "Sedang"
    deadline = "2026-12-15"
    status = "Belum Dikerjakan"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8080/api/tasks.php" -Method POST -ContentType "application/json" -Body $body
```

Pengujian PUT dan DELETE dapat dilakukan dengan menggunakan ID tugas yang tersedia pada database. Pastikan menggunakan data pengujian agar tidak menghapus tugas penting.

## 10. Batasan Sistem dan Keamanan

TaskMate dikembangkan untuk pengelolaan tugas akademik pribadi dengan ruang lingkup satu pengguna.

Batasan aplikasi:

1. Tidak menyediakan autentikasi dan registrasi pengguna.
2. Tidak mendukung pengelolaan banyak akun.
3. Notifikasi menggunakan Browser Notification API dan memerlukan halaman aplikasi terbuka.
4. Aplikasi ditujukan untuk penggunaan lokal.
5. Aplikasi belum dirancang untuk penggunaan publik tanpa pengembangan keamanan tambahan.

Untuk penerapan pada lingkungan publik, diperlukan pengembangan lebih lanjut, termasuk autentikasi, otorisasi, perlindungan CSRF, dan pengamanan konfigurasi server.

## 11. Pengelolaan Database dan Container

TaskMate menggunakan Docker volume bernama `db_data` untuk mempertahankan penyimpanan database.

**Menjalankan aplikasi:**

```bash
docker compose up -d
```

**Menghentikan container:**

```bash
docker compose down
```

**Melihat status container:**

```bash
docker compose ps
```

**Melihat log aplikasi:**

```bash
docker compose logs app
```

**Melihat log database:**

```bash
docker compose logs db
```

**Peringatan:** Hindari menjalankan `docker compose down -v` jika ingin mempertahankan data database karena perintah tersebut menghapus volume yang digunakan oleh database.

## 12. Dokumentasi Tambahan

Dokumentasi teknis lebih lanjut tersedia pada:

`docs/system-documentation.md`

Dokumentasi tersebut menjelaskan arsitektur, struktur sistem, implementasi Object-Oriented Programming (OOP), serta batasan penggunaan aplikasi.

---

**TaskMate Academic**

Aplikasi manajemen tugas akademik pribadi berbasis PHP, MySQL, JavaScript, dan Docker.