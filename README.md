# TaskMate Academic

**TaskMate Academic** merupakan aplikasi manajemen tugas akademik berbasis web yang dirancang untuk membantu pengguna mengelola aktivitas dan pekerjaan akademik secara terstruktur.

Aplikasi ini menyediakan fitur pencatatan tugas, pengaturan prioritas, pemantauan progres, pengelolaan deadline, kalender akademik, statistik tugas, serta ekspor laporan.

TaskMate dikembangkan sebagai aplikasi pengelolaan tugas pribadi untuk satu pengguna dengan menggunakan PHP, MySQL, JavaScript, dan Docker.

---

## 1. Fitur Utama

TaskMate memiliki beberapa fitur utama:

| Fitur | Deskripsi |
|---|---|
| Dashboard | Menampilkan ringkasan jumlah tugas dan progres pengerjaan. |
| Manajemen Tugas | Menambahkan, melihat, mengubah, dan menghapus tugas. |
| Pencarian | Mencari tugas berdasarkan judul, deskripsi, dan kategori. |
| Filter | Menyaring tugas berdasarkan status, prioritas, dan kategori. |
| Kalender | Menampilkan jadwal tugas berdasarkan deadline. |
| Statistik | Menampilkan ringkasan tugas berdasarkan status dan prioritas. |
| Ekspor CSV | Mengunduh data tugas dalam format CSV. |
| Notifikasi | Memberikan pengingat deadline melalui browser. |

### Pengelolaan Tugas

Setiap tugas memiliki informasi:
- Judul tugas.
- Deskripsi.
- Kategori.
- Prioritas.
- Deadline.
- Status pengerjaan.

Status pengerjaan terdiri atas:
1. Belum Dikerjakan.
2. Sedang Dikerjakan.
3. Selesai.

Tingkat prioritas terdiri atas:
1. Rendah.
2. Sedang.
3. Tinggi.

---

## 2. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| PHP 8.3 | Pemrosesan logika aplikasi dan API. |
| MySQL 8.0 | Penyimpanan data tugas. |
| HTML5 | Struktur halaman aplikasi. |
| CSS3 | Tampilan dan desain antarmuka. |
| JavaScript | Interaksi pengguna dan pengelolaan fitur dinamis. |
| PDO | Penghubung aplikasi dengan database. |
| Apache | Web server. |
| Docker | Lingkungan aplikasi dan database. |
| Docker Compose | Pengelolaan container aplikasi dan database. |

---

## 3. Arsitektur Sistem

TaskMate menggunakan arsitektur aplikasi berbasis pemisahan tanggung jawab.

Komponen sistem terdiri atas:

1. **Presentation Layer**

   Mengelola tampilan dan interaksi pengguna melalui `index.php`, CSS, dan JavaScript.

2. **API Layer**

   Menangani komunikasi antara antarmuka dan server melalui `api/tasks.php`.

3. **Application dan Model Layer**

   Mengelola proses aplikasi dan operasi data melalui Controller dan Model.

4. **Data Access Layer**

   Menggunakan PHP Data Objects (PDO) untuk menghubungkan aplikasi dengan database MySQL.

5. **Database Layer**

   Menyimpan informasi tugas pada tabel `tasks`.

### Alur Kerja Sistem

Browser pengguna → Antarmuka TaskMate → JavaScript → REST-style API → Controller dan Model → PDO → MySQL.

---

## 4. Struktur Direktori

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
│   ├── images/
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

Keterangan:
- `api/`: endpoint komunikasi aplikasi.
- `app/Controllers/`: pengelolaan alur permintaan.
- `app/Models/`: operasi database dan aturan pengelolaan tugas.
- `app/Core/`: komponen dasar aplikasi.
- `assets/`: file CSS, JavaScript, dan gambar.
- `config/`: konfigurasi koneksi database.
- `database/`: skema dan data contoh database.
- `docs/`: dokumentasi sistem.

---

## 5. Struktur Database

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

Skema database tersedia di:

`database/schema.sql`

Data contoh tersedia secara opsional di:

`database/seed.sql`

**Catatan:** Jangan menjalankan data contoh pada database yang sudah berisi data penting apabila tidak ingin menambahkan data baru.

---

## 6. Dokumentasi API

API TaskMate menggunakan HTTP method untuk mengelola data tugas.

Base URL:

`http://localhost:8080/api/tasks.php`

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/tasks.php` | Mengambil seluruh tugas. |
| GET | `/api/tasks.php?id=1` | Mengambil tugas berdasarkan ID. |
| POST | `/api/tasks.php` | Menambahkan tugas. |
| PUT | `/api/tasks.php?id=1` | Memperbarui tugas. |
| DELETE | `/api/tasks.php?id=1` | Menghapus tugas. |

### Parameter Pencarian dan Filter

Endpoint GET mendukung parameter:

- `q`: pencarian berdasarkan kata kunci.
- `status`: filter berdasarkan status.
- `priority`: filter berdasarkan prioritas.
- `category`: filter berdasarkan kategori.

Contoh:

`http://localhost:8080/api/tasks.php?q=skripsi&priority=Tinggi`

### Format Respons

API menggunakan format JSON.

Contoh respons ketika tugas berhasil ditambahkan:

```json
{
  "message": "Tugas berhasil ditambahkan.",
  "id": 1
}
```

Kode status HTTP yang digunakan:
- `200`: permintaan berhasil.
- `201`: data berhasil dibuat.
- `400`: permintaan tidak valid.
- `404`: data tidak ditemukan.
- `405`: metode HTTP tidak diizinkan.
- `422`: validasi data gagal.
- `500`: kesalahan server.

---

## 7. Instalasi dan Konfigurasi

### Persyaratan

Sebelum menjalankan TaskMate, pastikan perangkat telah memiliki:

- Docker Desktop.
- Visual Studio Code.
- Git (opsional untuk pengembangan dan pengelolaan versi).

Laragon tidak diperlukan untuk menjalankan aplikasi karena PHP, Apache, dan MySQL sudah tersedia melalui Docker.

### Langkah 1. Clone Repository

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

Buka `.env`, kemudian sesuaikan konfigurasi database.

```env
DB_HOST=db
DB_NAME=taskmate_db
DB_USER=root
DB_PASSWORD=password_database
MYSQL_ROOT_PASSWORD=password_database
```

Gunakan password yang sama untuk kedua variabel password tersebut.

### Langkah 3. Menjalankan Docker

Jalankan:

```bash
docker compose up -d --build
```

Perintah tersebut membangun image aplikasi dan menjalankan container.

### Langkah 4. Memeriksa Container

```bash
docker compose ps
```

Pastikan container aplikasi dan database berjalan dengan status yang sesuai.

### Langkah 5. Membuka Aplikasi

Akses TaskMate melalui browser:

`http://localhost:8080`

---

## 8. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur utama berjalan sesuai fungsinya.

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
| 10 | Notifikasi | Browser menampilkan pengingat sesuai kondisi deadline. |

---

## 9. Batasan Sistem

TaskMate dikembangkan untuk pengelolaan tugas akademik pribadi dengan ruang lingkup satu pengguna.

Batasan aplikasi:

1. Tidak menyediakan autentikasi dan registrasi pengguna.
2. Tidak mendukung pengelolaan banyak akun.
3. Notifikasi menggunakan Browser Notification API dan memerlukan halaman aplikasi terbuka.
4. Aplikasi ditujukan untuk penggunaan lokal.
5. Aplikasi belum dirancang untuk penggunaan publik tanpa penambahan mekanisme keamanan.

Untuk penerapan pada lingkungan publik, diperlukan pengembangan lebih lanjut, termasuk autentikasi, otorisasi, perlindungan CSRF, dan pengamanan konfigurasi server.

---

## 10. Dokumentasi Tambahan

Dokumentasi teknis lebih lanjut tersedia di:

`docs/system-documentation.md`

---

## 11. Pengelolaan Database

TaskMate menggunakan Docker volume bernama `db_data` untuk mempertahankan penyimpanan database.

Perintah menjalankan aplikasi:

```bash
docker compose up -d
```

Perintah menghentikan container:

```bash
docker compose down
```

**Peringatan:** Hindari menjalankan `docker compose down -v` jika ingin mempertahankan data database karena perintah tersebut menghapus volume yang digunakan oleh database.

## Dokumentasi REST API

TaskMate menyediakan REST API untuk mengelola data tugas menggunakan metode HTTP.

### Base URL

`http://localhost:8080/api/tasks.php`

### Endpoint API

| Metode | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/tasks.php` | Mengambil seluruh tugas |
| GET | `/api/tasks.php?id=1` | Mengambil tugas berdasarkan ID |
| POST | `/api/tasks.php` | Menambahkan tugas |
| PUT | `/api/tasks.php?id=1` | Memperbarui tugas |
| DELETE | `/api/tasks.php?id=1` | Menghapus tugas |

### Parameter pencarian dan filter

Endpoint GET mendukung parameter:

- `q`: mencari berdasarkan judul, deskripsi, atau kategori.
- `status`: memfilter status tugas.
- `priority`: memfilter prioritas.
- `category`: memfilter kategori.

Contoh:

`GET /api/tasks.php?q=skripsi&priority=Tinggi`

### Contoh request POST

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

### Format data

- `title`: wajib diisi, maksimal 255 karakter.
- `description`: deskripsi tugas.
- `category`: kategori tugas.
- `priority`: Rendah, Sedang, atau Tinggi.
- `deadline`: tanggal dengan format YYYY-MM-DD.
- `status`: Belum Dikerjakan, Sedang Dikerjakan, atau Selesai.

### HTTP Response

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request tidak valid |
| 404 | Data tidak ditemukan |
| 405 | Metode HTTP tidak diizinkan |
| 422 | Validasi input gagal |
| 500 | Kesalahan server |

### Pengujian API

Pengujian API dapat dilakukan melalui PowerShell menggunakan perintah:

```powershell
Invoke-RestMethod http://localhost:8080/api/tasks.php
```

Untuk mencari tugas:

```powershell
Invoke-RestMethod "http://localhost:8080/api/tasks.php?q=skripsi"
```

Untuk pengujian POST, PUT, dan DELETE, gunakan PowerShell dengan request HTTP yang sesuai.