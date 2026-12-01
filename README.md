# Lost & Found – Sistem Informasi Barang Temuan IPB

Sistem informasi berbasis web untuk mengelola data barang temuan di lingkungan kampus IPB University. Aplikasi ini dirancang untuk membantu pencatatan, pencarian, dan pengelolaan barang temuan secara terpusat, termasuk informasi lokasi penyimpanan dan proses klaim kepemilikan barang.

## 📌 Deskripsi Proyek

Proyek ini merupakan implementasi dari perancangan basis data sistem Lost & Found yang dikembangkan melalui tiga fase:

1. **Fase 1 – Database Planning & System Definition**  
   Identifikasi permasalahan, kebutuhan sistem, batasan sistem, dan perancangan konseptual menggunakan Entity Relationship Diagram (ERD).

2. **Fase 2 – Logical Database Design**  
   Transformasi ERD menjadi model relasional, normalisasi hingga Third Normal Form (3NF), serta penentuan aturan integritas data.

3. **Fase 3 – Physical Database Design & Implementation**  
   Implementasi basis data menggunakan PostgreSQL, pembuatan tabel, penerapan constraint, pengisian data, dan pengujian query SQL.

## 🎯 Tujuan

- Mengelola informasi barang temuan secara terstruktur dan terpusat.
- Mempermudah pencarian barang berdasarkan kategori, kata kunci, dan lokasi.
- Menyediakan pencatatan laporan penemuan barang.
- Mendukung proses pengajuan dan pemeriksaan klaim kepemilikan.
- Menjaga konsistensi dan integritas data melalui relasi serta constraint basis data.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native | Backend dan pengolahan data |
| PostgreSQL | Relational Database Management System |
| HTML | Struktur halaman web |
| CSS | Styling halaman web |
| Bootstrap 5.3.3 | Framework antarmuka |
| JavaScript | Interaksi antarmuka |
| Apache (XAMPP) | Local web server |
| DBeaver | Database management |

## 🗄️ Database Structure

Database menggunakan PostgreSQL dengan nama `lost_found` dan schema `public`.

Terdapat sembilan tabel utama yang saling berhubungan:

| Tabel | Deskripsi |
|---|---|
| `app_user` | Menyimpan informasi akun dan identitas pengguna |
| `student` | Menyimpan informasi mahasiswa |
| `staff` | Menyimpan informasi staf |
| `location` | Menyimpan informasi lokasi kampus dan tempat penyimpanan barang |
| `category` | Menyimpan kategori barang |
| `item` | Menyimpan informasi barang temuan |
| `found_report` | Mencatat laporan penemuan barang |
| `claim` | Mencatat pengajuan klaim kepemilikan barang |
| `claim_review` | Mencatat proses pemeriksaan dan hasil peninjauan klaim |

### Database Design

Perancangan basis data menerapkan beberapa konsep berikut:

- Primary Key (PK) dan Foreign Key (FK).
- NOT NULL, UNIQUE, dan CHECK constraints.
- Superclass dan subclass pada entitas User, Student, dan Staff.
- Normalisasi hingga Third Normal Form (3NF).
- Relasi antarentitas untuk menjaga integritas referensial.

## 📂 Project Structure

```text
lost_and_found/
│
├── config/
│   └── db.php
│
├── database/
│   └── lost_found.sql
│
├── layout/
│   ├── header.php
│   └── footer.php
│
├── item/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── report/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── claim/
│   ├── index.php
│   └── detail.php
│
└── index.php
```

## ⚙️ Installation & Setup

Ikuti langkah-langkah berikut untuk menjalankan aplikasi secara lokal.

### 1. Clone Repository

```bash
git clone <repository-url>
```

Masuk ke direktori proyek:

```bash
cd lost_and_found
```

### 2. Setup Local Server

- Install dan jalankan XAMPP.
- Pastikan Apache sudah aktif.
- Letakkan folder proyek di dalam direktori `htdocs`.

Contoh lokasi:

```text
C:/xampp/htdocs/lost_and_found/
```

### 3. Setup PostgreSQL

- Pastikan PostgreSQL sudah terinstal dan berjalan.
- Buat database dengan nama `lost_found`.
- Import atau jalankan SQL script untuk membuat tabel dan mengisi data awal.
- Pastikan seluruh tabel berada pada schema `public`.

### 4. Configure Database Connection

Buka file `config/db.php` dan sesuaikan konfigurasi koneksi PostgreSQL.

```php
$conn = pg_connect(
    "host=localhost
     port=5432
     dbname=lost_found
     user=postgres
     password=YOUR_PASSWORD"
);
```

Sesuaikan username dan password dengan konfigurasi PostgreSQL lokal.

**Catatan:** Jangan mengunggah password database atau kredensial pribadi ke repository publik.

### 5. Run the Application

Buka browser dan akses:

```text
http://localhost/lost_and_found/
```

Untuk menguji koneksi database, akses:

```text
http://localhost/lost_and_found/test_connection.php
```

## ✨ Implemented Features

Fokus implementasi aplikasi adalah pengelolaan data barang temuan dan integrasi dengan basis data PostgreSQL.

- **Database Connection:** Menghubungkan aplikasi PHP dengan PostgreSQL menggunakan `pg_connect()`.
- **Item Management:** Mengelola data barang temuan melalui operasi CRUD (Create, Read, Update, Delete).
- **Data Retrieval:** Mengambil dan menampilkan data menggunakan SQL query.
- **Data Integrity:** Menggunakan prepared statements melalui `pg_query_params()` untuk pengolahan input dan mengurangi risiko SQL injection.

## 👥 Team Members

**Kelompok 11 – Parallel 9**

| Nama | NIM |
|---|---|
| Ni Putu Intan Callula Dewati | M0405251053 |
| Zahratussita Sugiarto | M0405251014 |
| Pranan Sianipar | M0405251021 |

**Course:** Basis Data  
**Institution:** IPB University  
**Year:** 2026

---

*Developed as a Database Course Project at IPB University.*
