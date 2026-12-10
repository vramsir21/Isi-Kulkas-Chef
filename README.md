# Isi Kulkas Chef

Aplikasi web **CodeIgniter 3** untuk manajemen bahan makanan di kulkas, pemantauan tanggal kedaluwarsa, pencatatan mutasi stok atomik, daftar belanja otomatis, ekspor Excel/PDF, dan rekomendasi resep harian (mandiri secara lokal + hook AI opsional).

## Fitur Utama

1. **Autentikasi & RBAC (`ion_auth`)**: Login, Register, Logout (`POST` only), pembatasan percobaan login (`track_login_attempts`), `sess_regenerate(true)`, serta toggle Show/Hide Password ber-`aria-label`.
2. **Dashboard KPI & Grafik**: Total bahan aktif, segera kedaluwarsa (`< 3 hari`), sudah kedaluwarsa, stok menipis/habis, serta grafik distribusi per kategori dan lokasi simpan (Chart.js).
3. **CRUD Kategori & Bahan Makanan**: Filter kategori/lokasi/kondisi, upload foto privat ke `./uploads/bahan/` yang dilayani aman melalui `File::serve()` bertoken HMAC-SHA256, serta URL ID obfuscation (`encode_id()` / `decode_id()`).
4. **Mutasi Stok Atomik**: Pencatatan stok `masuk`, `keluar`, dan `pakai` menggunakan transaksi database (`trans_start()` / `trans_complete()`).
5. **Daftar Belanja Otomatis**: Pembuatan item belanja otomatis dari bahan stok menipis/habis dan opsi restock otomatis saat ditandai sudah dibeli.
6. **Ekspor Laporan**: Unduh Excel (`.xls`) dan cetak PDF untuk stok bahan kulkas serta daftar belanja.
7. **Rekomendasi Resep Mandiri + Hook AI Opsional**: Pencocokan bahan kulkas lokal dengan prioritas bahan yang hampir kedaluwarsa, serta endpoint `resep/ai_saran` yang membaca `AI_API_KEY` dari `.env`.

## Instalasi Lokal

1. Salin `.env.example` menjadi `.env` dan sesuaikan `BASE_URL`, `APP_KEY`, serta kredensial database (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
2. Impor skema dan seed database:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
3. Akses aplikasi melalui browser di `http://localhost:8000/personal/isi-kulkas-chef/`.

## Akun Demo

- **Admin**: `admin@example.com` / `password`
- **Member**: `chef@example.com` / `password`

## Pengujian

```bash
./tests/verify_app.sh
```
