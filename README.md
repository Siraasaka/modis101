# Modis101

Aplikasi web inventaris dan peminjaman **kendaraan dinas** untuk sebuah instansi pemerintah (instansi pemerintah). Dibuat sebagai proyek **Kerja Praktik** (Januari–Juni 2025) dan sudah diserahkan ke bagian umum kantor.

Modis = **Mo**tor **Dis**nas. Aplikasi mencatat data kendaraan, status pemakaian, peminjaman, jadwal servis, serta menyediakan ekspor laporan.

## Stack

| Bagian | Teknologi |
|---|---|
| Framework | Laravel 12 (PHP ^8.2) |
| Database | MySQL / SQLite |
| Tampilan | Blade + Bootstrap 5, tema [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2/) |
| Ekspor | `maatwebsite/excel` (XLSX), `barryvdh/laravel-dompdf` (PDF) |

## Fitur

**Kendaraan**
- CRUD data kendaraan: NUP (unik), jenis (roda dua/roda empat), merek, nomor polisi, nomor rangka, nomor mesin, tahun pembuatan, nama pemilik, jatuh tempo pajak, masa berlaku STNK.
- Status: `tersedia`, `terpakai`, `service`; penghapusan memakai soft delete.
- Validasi lengkap dengan pesan berbahasa Indonesia.
- Ekspor daftar kendaraan ke **Excel** dan **PDF**.

**Peminjaman**
- Catat peminjam (nama, NIP, pangkat, jabatan, unit kerja, alamat), tanggal pinjam/kembali, keperluan.
- Status `dipinjam` → `selesai`, plus halaman riwayat.

**Servis**
- Jadwal servis, catatan, dan status `jadwal` → `sedang_dikerjakan` → `selesai`.

**Dashboard**
- Ringkasan jumlah kendaraan dan status pemakaian.

## Struktur

```
app/Http/Controllers/    Dashboard, Kendaraan, Peminjaman, Service
app/Models/              Kendaraan, Peminjaman, Service, User
app/Exports/             KendaraanExport (Excel)
resources/views/pages/   halaman + modal CRUD
resources/views/layouts/ layout SB Admin 2
database/migrations/     kendaraans, peminjamen, services
public/template/         aset tema SB Admin 2
routes/web.php           seluruh rute aplikasi
```

## Menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`.

* Default `.env.example` memakai **SQLite** (`DB_CONNECTION=sqlite`). Untuk MySQL, isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` lalu ubah `DB_CONNECTION=mysql`.
* Belum ada seeder data contoh; tambahkan data lewat menu Kendaraan.
* Ekspor PDF membutuhkan ekstensi PHP `mbstring` dan `gd`.

## Batasan

* **Tidak ada autentikasi.** Rute tidak memakai middleware `auth`, jadi aplikasi ini dirancang untuk jaringan lokal kantor. Jangan diekspos ke internet tanpa menambahkan login dan otorisasi.
* Tidak ada test selain contoh bawaan Laravel (`tests/Feature/ExampleTest.php`).
* Data pajak/STNK hanya dicatat, tidak ada pengingat otomatis.
* Tema SB Admin 2 dipakai apa adanya (versi gratis), beberapa tautan demo bawaan tema masih ada.

## Lisensi

Kode aplikasi: MIT. Tema SB Admin 2 mengikuti lisensi MIT dari Start Bootstrap.

---

**Muhammad Ikhwan Maulana** — Kerja Praktik di sebuah instansi pemerintah, 2025.
