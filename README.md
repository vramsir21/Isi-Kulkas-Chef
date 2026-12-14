<div align="center">

# Isi Kulkas Chef

Aplikasi web manajemen bahan makanan kulkas berbasis **CodeIgniter 3** dan **MySQL 8** untuk memantau stok bahan, peringatan tanggal kedaluwarsa, mutasi pemakaian, daftar belanja otomatis, serta rekomendasi resep masakan.

[![Framework](https://img.shields.io/badge/CodeIgniter-3.x-EE4323?style=flat-square&logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B%20%2F%208.x-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Database](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Google AI Studio](https://img.shields.io/badge/Inspired%20by-Google%20AI%20Studio-4285F4?style=flat-square&logo=google&logoColor=white)](https://aistudio.google.com/)

### [Buka Demo Live](https://web-production-9353dd79.up.railway.app)

</div>

---

## Daftar Isi

- [1. Ringkasan & Fitur Utama](#1-ringkasan--fitur-utama)
- [2. Arsitektur & Alur Aplikasi](#2-arsitektur--alur-aplikasi)
- [3. Daftar Modul & Rute](#3-daftar-modul--rute)
- [4. Skema Database](#4-skema-database)
- [5. Instalasi & Konfigurasi](#5-instalasi--konfigurasi)
- [6. Kontribusi & Kredit](#6-kontribusi--kredit)

---

## 1. Ringkasan & Fitur Utama

- **Autentikasi & Keamanan Sesi:** Login, registrasi, dan logout (`POST`-only) berbasis **Ion Auth** dengan regenerasi ID sesi, proteksi *brute-force*, proteksi CSRF, dan *cookie* `HttpOnly` + `SameSite=Lax`.
- **Dashboard Pemantauan Kulkas:** Menampilkan KPI total bahan, bahan yang akan kedaluwarsa (`< 3 hari`), bahan kedaluwarsa, stok menipis, serta grafik Chart.js distribusi kategori & lokasi penyimpanan.
- **Manajemen Bahan & Mutasi Stok Atomik:** CRUD kategori dan bahan makanan lengkap dengan lokasi penyimpanan dan tanggal kedaluwarsa. Mutasi stok (`masuk`, `keluar`, `pakai`) diproses dalam transaksi database atomik.
- **Daftar Belanja Otomatis:** Membuat daftar belanja dari bahan yang stoknya menipis atau habis, disertai proses *restock* langsung ke stok kulkas.
- **Foto Bahan Privat:** Foto bahan disimpan di direktori privat `uploads/bahan/` (terproteksi `.htaccess` anti-eksekusi skrip) dan dilayani melalui `File::serve()` bertoken HMAC-SHA256.
- **Rekomendasi Resep & Ekspor:** Pencocokan resep mandiri berbasis aturan lokal (memprioritaskan bahan yang hampir kedaluwarsa), hook opsional ke API AI melalui `AI_API_KEY` di `.env`, serta ekspor stok & daftar belanja ke Excel/PDF.

---

## 2. Arsitektur & Alur Aplikasi

```mermaid
flowchart LR
    U["Pengguna (Browser)"] --> A["Auth Controller (Ion Auth)"]
    A --> D["Dashboard Controller"]
    U --> B["Bahan & Mutasi Controller"]
    B --> DB[("MySQL 8 (Stok Atomik)")]
    B --> UP["Private Storage (uploads/bahan/)"]
    UP --> FS["File::serve() (Token HMAC-SHA256)"]
    DB --> BL["Belanja Controller (Auto Restock)"]
    DB --> RS["Resep Controller (Matcher Lokal / Opsional AI API)"]
    DB --> EX["Export Controller (Excel / PDF)"]
```

---

## 3. Daftar Modul & Rute

| Modul | Controller | Rute Utama | Keterangan |
| :--- | :--- | :--- | :--- |
| **Beranda & Auth** | `Home.php`, `Auth.php` | `/`, `/login`, `/register`, `/logout` | Pengalihan awal, login, registrasi, dan logout `POST` |
| **Dashboard** | `Dashboard.php` | `/dashboard` | KPI stok, peringatan kedaluwarsa, & grafik distribusi |
| **Kategori Bahan** | `Kategori.php` | `/kategori`, `/kategori/tambah`, `/kategori/edit/{hash}` | CRUD kategori bahan makanan |
| **Bahan Kulkas** | `Bahan.php` | `/bahan`, `/bahan/tambah`, `/bahan/detail/{hash}`, `/bahan/edit/{hash}` | CRUD stok bahan, tanggal kedaluwarsa, & lokasi simpan |
| **Mutasi Stok** | `Mutasi.php` | `/mutasi`, `/mutasi/tambah`, `/mutasi/simpan` | Pencatatan stok masuk, keluar, dan pakai secara atomik |
| **Daftar Belanja** | `Belanja.php` | `/belanja`, `/belanja/tambah`, `/belanja/status/{hash}` | Daftar belanja manual/otomatis & *restock* |
| **Rekomendasi Resep** | `Resep.php` | `/resep`, `/resep/ai_saran` | Pencocokan resep lokal + endpoint saran AI opsional |
| **Berkas Privat** | `File.php` | `/file/serve/{token}` | Penyajian foto bahan bertoken HMAC-SHA256 |
| **Ekspor Laporan** | `Export.php` | `/export`, `/export/excel`, `/export/pdf`, `/export/belanja_excel`, `/export/belanja_pdf` | Ekspor stok bahan dan daftar belanja ke Excel/PDF |

---

## 4. Skema Database

Skema lengkap tersedia di `database/schema.sql` dengan 8 tabel utama (seluruh tabel bisnis dilengkapi kolom audit `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, dan `deleted_by`):

| Tabel | Fungsi |
| :--- | :--- |
| `tb_users`, `tb_groups`, `tb_users_groups`, `tb_login_attempts` | Manajemen pengguna, grup role, dan pelacakan percobaan login (Ion Auth) |
| `tb_kategori_bahan` | Master kategori bahan makanan |
| `tb_bahan` | Data stok bahan, satuan, stok minimum, lokasi simpan, tanggal kedaluwarsa, dan foto |
| `tb_stok_mutasi` | Riwayat mutasi stok masuk, keluar, dan pemakaian bahan |
| `tb_daftar_belanja` | Daftar belanja bahan menipis/habis beserta status pembelian |

---

## 5. Instalasi & Konfigurasi

1. **Salin konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan variabel pada `.env`:
   - `BASE_URL`: URL dasar aplikasi
   - `APP_KEY`: string acak 64-karakter hex
   - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`: koneksi database MySQL
   - `AI_API_KEY`, `AI_API_URL`, `AI_MODEL`: *(opsional)* jika ingin mengaktifkan saran resep berbasis AI eksternal
2. **Impor skema database:**
   Jalankan berkas `database/schema.sql` ke database MySQL tujuan.
3. **Akses aplikasi:**
   - Email: `admin@example.com` | Password: `password`
   - Akun demo `chef@example.com` sudah dinonaktifkan pada instance yang berjalan.

### Deploy dengan Docker

Repo ini menyertakan `Dockerfile` (php:8.2-apache) dan `docker-entrypoint.sh` yang membaca variabel `PORT` — kompatibel dengan Railway, Render, Fly.io, maupun Docker lokal.

```bash
docker build -t isi-kulkas-chef .
docker run -p 8080:8080 -e PORT=8080 \
  -e DB_HOST=host.docker.internal -e DB_PORT=3306 \
  -e DB_USER=root -e DB_PASS=secret -e DB_NAME=db_isi_kulkas \
  -e APP_KEY=$(openssl rand -hex 32) \
  isi-kulkas-chef
```

Variabel environment yang dibutuhkan: `CI_ENV`, `BASE_URL`, `APP_KEY`, `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`.

---

## Demo Live

Instance publik berjalan di Railway dengan MySQL 9:

**https://web-production-9353dd79.up.railway.app**

---

## 6. Kontribusi & Kredit

- **Konsep & Prototipe Awal:** Proyek ini berawal dari eksperimen dan kontribusi konsep di **[Google AI Studio](https://aistudio.google.com/)** sebagai gagasan awal aplikasi *Isi Kulkas Chef*.
- **Implementasi Produksi:** Dikembangkan penuh menjadi aplikasi web berbasis **CodeIgniter 3**, **MySQL 8**, dan arsitektur MVC terstandarisasi oleh **Abdul Kuswardanu (`vramsir21`)**.
