# MODIS101

Sistem manajemen kendaraan dinas berbasis web. Dibuat sebagai proyek **Kerja Praktik** (Januari–Juni 2025) dan sudah diserahkan ke instansi terkait. Nama MODIS101 adalah singkatan dari **Mo**tor **Dis**nas.

Aplikasi ini mencatat data kendaraan, memantau status pemakaian, mengelola peminjaman, dan mengekspor laporan ke Excel maupun PDF.

![Dashboard MODIS101](docs/screenshots/beranda.png)

## Fitur

### Dashboard
- Ringkasan jumlah kendaraan: total, tersedia, sedang dipakai, dan sedang service.
- Daftar peminjaman yang masih aktif.
- Kendaraan yang pajaknya jatuh tempo dalam 30 hari ke depan.

### Kendaraan
- CRUD data kendaraan lewat modal: NUP (unik), jenis (roda dua/roda empat), merek, nomor polisi, nomor rangka, nomor mesin, tahun pembuatan, nama pemilik, jatuh tempo pajak, dan masa berlaku STNK.
- Pencarian berdasarkan NUP, merek, nomor polisi, nomor rangka, nomor mesin, atau nama pemilik.
- Filter jenis kendaraan dan status (`tersedia`, `terpakai`, `service`).
- Pagination dan *soft delete*.
- Ekspor daftar kendaraan ke **Excel** dan **PDF**.

![Data kendaraan](docs/screenshots/kendaraan.png)

### Peminjaman
- Form peminjaman: kendaraan, nama peminjam, NIP, pangkat, jabatan, unit kerja, tujuan, tanggal pinjam/kembali, dan keperluan.
- Pencarian berdasarkan nama peminjam, NIP, unit kerja, merek kendaraan, atau nomor polisi.
- Filter jenis kendaraan dan status peminjaman.
- Menandai peminjaman selesai otomatis mengembalikan status kendaraan menjadi `tersedia`.
- Ekspor data peminjaman ke **Excel** dan **PDF**.

![Data peminjaman](docs/screenshots/peminjaman.png)

## Stack

| Bagian | Teknologi |
|---|---|
| Framework | Laravel 12 (PHP ^8.2) |
| Database | MySQL (default `.env.example` memakai SQLite) |
| Tampilan | Blade + Bootstrap 4, tema [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2/) |
| Ekspor | `maatwebsite/excel` (XLSX), `barryvdh/laravel-dompdf` (PDF) |

## Struktur

```
app/Http/Controllers/    Dashboard, Kendaraan, Peminjaman
app/Models/              Kendaraan, Peminjaman, User
app/Exports/             KendaraanExport, PeminjamanExport (Excel)
app/Helpers/             NotificationHelper (flash message)
database/migrations/     kendaraans, peminjaman
database/seeders/        data contoh (fiktif)
resources/views/pages/   halaman + modal CRUD + template export PDF
resources/views/layouts/ layout SB Admin 2
public/template/         aset tema SB Admin 2
routes/web.php           seluruh rute aplikasi
```

## Menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Seeder sudah berisi data kendaraan dan peminjaman fiktif supaya aplikasi langsung bisa dicoba.

Untuk MySQL, isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu ubah `DB_CONNECTION=mysql`.

Ekspor PDF membutuhkan ekstensi PHP `mbstring` dan `gd`.

## Batasan

- **Tidak ada autentikasi.** Rute tidak memakai middleware `auth`, jadi aplikasi ini dirancang untuk jaringan lokal kantor. Jangan diekspos ke internet tanpa menambahkan login dan otorisasi.
- Tidak ada test otomatis selain contoh bawaan Laravel.
- Data pajak/STNK hanya dicatat, belum ada pengingat otomatis.
- Tema SB Admin 2 dipakai apa adanya (versi gratis).

## Lisensi

Kode aplikasi: MIT. Tema SB Admin 2 mengikuti lisensi MIT dari Start Bootstrap.

---

**Muhammad Ikhwan Maulana**, 2025.
