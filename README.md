# SITARI - Sistem Informasi Inventaris Desa Kembangkuning

Aplikasi ini dibangun dengan **PHP 8** + **CodeIgniter 3** menggunakan pola **MVC**.

## Isi paket ini

Paket ini berisi **lapisan aplikasi (application layer)** SITARI saja:

```
sitari/
├── application/        <- Model, View, Controller SITARI (folder ini yang berisi kode SITARI)
│   ├── config/
│   ├── controllers/
│   ├── core/
│   ├── models/
│   └── views/
├── index.php           <- front controller (bootstrap CodeIgniter 3)
├── .htaccess            <- rewrite rule agar URL tidak perlu index.php
├── sitari-1.sql          <- dump database (sudah Anda berikan)
└── README.md
```

Folder inti framework CodeIgniter 3 (`system/`) **tidak disertakan** di sini
karena environment pembuatan file ini tidak memiliki akses internet untuk
mengunduhnya. Anda perlu menambahkannya sendiri (langkah di bawah) - ini
adalah langkah standar setiap instalasi CodeIgniter 3, bukan sesuatu yang
khusus dibuat untuk SITARI.

## Langkah instalasi

1. **Unduh CodeIgniter 3.1.13** (versi stabil terakhir CI3) dari repo resmi:
   `https://github.com/bcit-ci/CodeIgniter/releases/tag/3.1.13`
   atau `composer create-project codeigniter/framework sitari-ci "3.1.13"`.

2. Dari hasil unduhan tadi, salin folder **`system/`** ke dalam folder
   `sitari/` ini (sejajar dengan `application/` dan `index.php`).
   Folder `application/` bawaan CI3 boleh dihapus/diabaikan karena sudah
   digantikan oleh `application/` SITARI di paket ini.

3. Buat database MySQL bernama `sitari`, lalu import `sitari-1.sql`:
   ```
   mysql -u root -p sitari < sitari-1.sql
   ```

4. Sesuaikan koneksi database di `application/config/database.php`
   (`hostname`, `username`, `password`) sesuai environment Anda (mis. XAMPP:
   username `root`, password kosong - nilai default sudah diisi seperti itu).

5. Sesuaikan `base_url` di `application/config/config.php`, misalnya:
   `http://localhost/sitari/`.

6. Pastikan PHP 8 sudah aktif dan ekstensi `mysqli` diaktifkan.

7. Akses aplikasi di browser, mis. `http://localhost/sitari/` - akan
   otomatis diarahkan ke halaman **Login**.

## Akun login (sesuai `sitari-1.sql`)

| Username | Role     | Catatan                                             |
|----------|----------|------------------------------------------------------|
| zidnan   | admin    | Password sudah di-hash (bcrypt) di dalam SQL,         |
| puguh    | operator | jadi gunakan password asli yang Anda tetapkan sendiri saat membuat hash tersebut. |

> Aplikasi memverifikasi password dengan `password_verify()` terhadap kolom
> `password` (hash bcrypt `$2y$...`) di tabel `users`. Jika Anda tidak ingat
> password asli untuk hash yang ada di `sitari-1.sql`, buat user baru lewat
> query manual, misalnya:
> ```sql
> UPDATE users SET password = '<hasil password_hash("passwordbaru", PASSWORD_BCRYPT)>' WHERE username = 'zidnan';
> ```
> atau gunakan fitur **Kelola User** (khusus admin) setelah berhasil login
> dengan salah satu akun untuk mengganti password akun lain.

## Ringkasan fitur & use case

**Admin**
- Kelola User (`/user`) - tambah, ubah, hapus akun admin/operator.
- Kelola Aset (`/inventaris`) - tambah, ubah, hapus aset (bangunan/ruang/barang).

**Operator**
- Login (`/login`).
- Lihat Aset (`/inventaris`) - hanya melihat, tombol kelola disembunyikan.
- Input Data Peminjaman (`/peminjaman/peminjam`) - biodata peminjam.
- Buat Peminjaman (`/peminjaman/tambah`) - pilih peminjam + aset + jadwal,
  status awal `menunggu`.
- Update Status (di halaman detail peminjaman) - `menunggu` -> `dipinjam`
  -> `dikembalikan`. Saat status jadi `dipinjam`, stok `jumlah_tersedia`
  aset otomatis berkurang.
- Input Pengembalian (`/peminjaman/kembalikan/{id}`) - menandai
  `dikembalikan` dan mengembalikan stok aset.
- Cetak Surat tanda pinjam/kembali (`/peminjaman/surat/{id}`) - halaman
  siap cetak (`window.print()`), template otomatis menyesuaikan status
  (Surat Tanda Pinjam saat `dipinjam`, Surat Tanda Kembali saat
  `dikembalikan`).

**Halaman Home** (`/home`, setelah login)
- Sisi kiri: tombol menuju fitur **Inventaris** dan **Peminjaman** (serta
  **Kelola User** khusus admin).
- Sisi kanan: tabel aset yang sedang berstatus `dipinjam`, lengkap dengan
  waktu mulai s.d. selesai dipinjam.

## Catatan teknis

- Password di database sudah menggunakan `password_hash()` (bcrypt),
  divalidasi dengan `password_verify()` - sesuai standar keamanan PHP 8.
- Semua controller (kecuali `Auth`) meng-extend `MY_Controller` yang
  otomatis mengecek sesi login. Controller yang khusus admin (`User`)
  meng-extend `Admin_Controller`.
- Stok `jumlah_tersedia` disesuaikan otomatis: berkurang saat status
  `dipinjam`, bertambah kembali saat `dikembalikan`.
