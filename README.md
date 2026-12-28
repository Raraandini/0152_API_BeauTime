# BeauTime Backend (PHP Native + MySQL)

REST API untuk aplikasi Android **BeauTime** berdasarkan SRS BeauTime v0.1 (21 November 2026). Pelanggan memilih perawatan dan memesan jadwal. Admin mengelola layanan, membuka slot, dan memperbarui status antrean. Pembayaran dilakukan di salon. Aplikasi Android menyimpan e-tiket PDF agar pelanggan bisa membukanya tanpa internet.

**Rara Andini Batrisyia · 20240140152 · Kelas E · PAM 2026**  
[Backend](https://github.com/Raraandini/0152_API_BeauTime) · [Android](https://github.com/Raraandini/0152_BeauTime) · [Riwayat commit](https://github.com/Raraandini/0152_API_BeauTime/commits/main/) · [Progres mingguan](#progres-mingguan)

## Struktur Folder

```text
0152_API_BeauTime/
├── api/
│   ├── auth/          # Registrasi, login, sesi, dan logout
│   ├── layanan/       # Katalog perawatan
│   ├── jadwal/        # Slot dan ketersediaan jadwal
│   ├── booking/       # Reservasi, antrean, dan pembatalan
│   ├── user/          # Akun pelanggan, profil, dan kata sandi
│   └── health.php     # Pemeriksaan API dan MySQL
├── config/            # Koneksi PDO dan contoh konfigurasi lokal
├── database/          # Skema beautime.sql dan data awal seed.sql
├── helpers/           # JWT, respons JSON, validasi, jadwal, dan transaksi
├── middleware/        # Autentikasi dan pemeriksaan peran
├── tests/             # Pemeriksaan jadwal melalui cek-jadwal.php
├── .gitignore
└── README.md
```

## Setup Lokal

1. Siapkan PHP 8.2 dan jalankan MySQL di XAMPP. Aktifkan Apache jika menggunakan phpMyAdmin.
2. Impor `database/beautime.sql`. Pilih `beautime_db`, lalu impor `database/seed.sql` sekali untuk menambahkan enam layanan awal.
3. Di folder `config/`, salin `database.example.php` menjadi `database.local.php` dan `jwt.example.php` menjadi `jwt.local.php` jika berkas lokal belum ada.
4. Sesuaikan kredensial dan port MySQL. Isi `secret` JWT dengan nilai acak minimal 32 karakter. Simpan kedua berkas `*.local.php` di komputer sendiri.
5. Jalankan server dari folder utama backend melalui PowerShell.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000
```

Buka [pemeriksaan API](http://127.0.0.1:8000/api/health.php) dan pastikan `database` bernilai `connected`. Gunakan `http://10.0.2.2:8000/api/` sebagai base URL Retrofit di Android Emulator.

Untuk memeriksa koneksi, tabel InnoDB, validasi tanggal, dan ketersediaan slot per peran, buka terminal kedua dari folder yang sama.

```powershell
& "C:\xampp\php\php.exe" tests/cek-jadwal.php
```

## Daftar Endpoint REST API

**31 endpoint dalam 6 modul.** Buka nama modul untuk melihat daftar endpoint. Di Postman, tambahkan jalur yang dipilih ke `http://127.0.0.1:8000`. Kirim parameter GET melalui URL dan data POST, PUT, atau DELETE sebagai JSON.

*Login* berarti admin atau pelanggan yang sudah masuk. Untuk akses *Login*, *Admin*, atau *Pelanggan*, gunakan `Authorization: Bearer <access_token>`. Untuk *Refresh token*, kirim `refresh_token` dalam JSON.

<details>
<summary><strong>Status Server</strong> · 1 endpoint</summary>

- `GET /api/health.php` *(Publik)* — Memeriksa API dan koneksi MySQL.

</details>

<details>
<summary><strong>Autentikasi dan Sesi (FR-AUTH-001–006)</strong> · 5 endpoint</summary>

- `POST /api/auth/register.php` *(Publik)* — Mendaftar sebagai pelanggan dengan `nama`, `email`, `no_hp`, dan `password`.
- `POST /api/auth/login.php` *(Publik)* — Mengirim `email` dan `password` untuk memperoleh profil dan pasangan token.
- `POST /api/auth/refresh.php` *(Refresh token)* — Menukar token aktif dengan pasangan token baru.
- `GET /api/auth/me.php` *(Login)* — Melihat profil pemilik sesi.
- `POST /api/auth/logout.php` *(Refresh token)* — Mencabut refresh token sesi tersebut.

</details>

<details>
<summary><strong>Layanan Perawatan (FR-LAY-001–006)</strong> · 6 endpoint</summary>

- `GET /api/layanan/read.php` *(Login)* — Melihat katalog, harga, dan durasi perawatan.
- `GET /api/layanan/detail.php?id_layanan=1` *(Login)* — Melihat satu layanan.
- `GET /api/layanan/search.php?keyword=spa` *(Login)* — Mencari nama atau deskripsi layanan.
- `POST /api/layanan/create.php` *(Admin)* — Menambah `nama_layanan`, `deskripsi`, `harga`, dan `durasi_menit`.
- `PUT /api/layanan/update.php` *(Admin)* — Mengirim `id_layanan` dan seluruh data layanan yang diperbarui.
- `DELETE /api/layanan/delete.php` *(Admin)* — Menghapus layanan tanpa riwayat reservasi berdasarkan `id_layanan`.

</details>

<details>
<summary><strong>Jadwal Operasional (FR-JDW-001–006)</strong> · 6 endpoint</summary>

- `GET /api/jadwal/read.php` *(Login)* — Melihat daftar slot. Gunakan `?tersedia_saja=1` untuk slot yang bisa dipesan.
- `GET /api/jadwal/detail.php?id_jadwal=1` *(Login)* — Melihat detail satu slot.
- `GET /api/jadwal/search.php?tanggal=2026-12-26` *(Login)* — Mencari jadwal per tanggal. Secara bawaan, pelanggan melihat slot yang tersedia.
- `POST /api/jadwal/create.php` *(Admin)* — Membuat slot dengan `tanggal`, `jam_mulai`, `jam_selesai`, dan opsional `status_tersedia`.
- `PUT /api/jadwal/update.php` *(Admin)* — Mengubah tanggal, jam, atau status slot berdasarkan `id_jadwal`.
- `DELETE /api/jadwal/delete.php` *(Admin)* — Menghapus slot tanpa riwayat reservasi berdasarkan `id_jadwal`.

Gunakan tanggal `YYYY-MM-DD` dan jam `HH:MM:SS` dalam WIB. Untuk mencoba reservasi, pilih waktu mendatang dengan durasi yang cukup untuk layanan.

</details>

<details>
<summary><strong>Reservasi dan Antrean (FR-BKG-001–006)</strong> · 6 endpoint</summary>

- `POST /api/booking/create.php` *(Pelanggan)* — Memesan `id_layanan` dan `id_jadwal`. Server memeriksa slot dan menerbitkan nomor antrean.
- `GET /api/booking/read.php` *(Login)* — Admin melihat seluruh antrean. Pelanggan melihat riwayatnya sendiri.
- `GET /api/booking/detail.php?id_booking=1` *(Login)* — Melihat detail reservasi sesuai hak akses.
- `GET /api/booking/search.php?keyword=BT-20261226-001` *(Login)* — Mencari nomor antrean, nama pelanggan, layanan, atau status.
- `PUT /api/booking/update.php` *(Admin)* — Mengirim `id_booking` dan `status_booking` sesuai urutan `Menunggu` → `Diproses` → `Selesai`.
- `DELETE /api/booking/delete.php` *(Pelanggan)* — Membatalkan reservasi sendiri berdasarkan `id_booking` sebelum jam mulai saat masih `Menunggu`. Riwayat tetap tersimpan dengan status `Dibatalkan`.

</details>

<details>
<summary><strong>Akun dan Profil Pengguna</strong> · 7 endpoint</summary>

- `GET /api/user/read.php` *(Admin)* — Melihat daftar pelanggan.
- `GET /api/user/detail.php?id_user=1` *(Login)* — Admin dapat melihat akun lain. Pelanggan hanya dapat melihat akunnya sendiri.
- `GET /api/user/search.php?keyword=rara` *(Admin)* — Mencari pelanggan berdasarkan nama, email, atau nomor telepon.
- `POST /api/user/create.php` *(Admin)* — Membuat akun pelanggan dengan `nama`, `email`, `no_hp`, dan `password`.
- `PUT /api/user/update.php` *(Login)* — Memperbarui `nama`, `email`, dan `no_hp` akun sendiri.
- `PUT /api/user/change_password.php` *(Login)* — Mengirim `password_lama`, `password_baru`, dan `konfirmasi_password`. Setelah berhasil, login kembali.
- `DELETE /api/user/delete.php` *(Admin)* — Menghapus pelanggan tanpa riwayat reservasi berdasarkan `id_user`.

</details>

## Progres Mingguan

| Pertemuan | Fokus | Status per 25 Desember 2026 |
|:---:|---|---|
| 9 | Repositori dan basis data | Empat tabel berelasi tersedia di MySQL |
| 10 | PDO, respons JSON, dan JWT | Registrasi, login, serta pembaruan sesi tersedia |
| 11 | Layanan, jadwal, dan reservasi | Operasi tambah, lihat, ubah, hapus, dan cari tersedia sesuai peran |
| 12 | Hak akses dan pengguna | Pemeriksaan peran serta tujuh endpoint pengguna tersedia |
| 13 | Validasi dan transaksi | Pemeriksaan durasi, benturan waktu, dan penguncian slot tersedia |
| 14 | Pengujian API | Pemesanan bersamaan diuji pada salinan backend terpisah |
| 15 | Integrasi Android | Pemesanan, pencarian, dan perubahan status diuji di emulator |
| 16 | Pengujian akhir dan demo | Direncanakan |

### 25 Desember 2026 — Jadwal, reservasi, dan pengguna

- Menambahkan pengelolaan jadwal, pencarian berdasarkan tanggal, dan pemeriksaan slot melalui `tests/cek-jadwal.php`.
- Menghubungkan pemesanan dengan penerbitan nomor antrean, pencarian, pembaruan status, dan pembatalan oleh pemilik.
- Melengkapi pengelolaan akun, pembaruan profil, dan perubahan kata sandi. Menyamakan zona waktu PHP dan MySQL ke WIB serta mengecualikan berkas IDE dari Git.

**Uji emulator** — Pelanggan memesan Hair Coloring untuk 26 Desember pukul 09.00 WIB. Admin menemukan antrean `BT-20261226-001` dan memperbarui statusnya. Pelanggan kemudian melihat status `Selesai`.

**Pengujian berikutnya** — Verifikasi perubahan kata sandi, sesi JWT, pemesanan ganda, dan pembukaan kembali slot setelah pembatalan di XAMPP.

<details>
<summary>Riwayat pengerjaan 13–24 Desember 2026</summary>

- **13 Des 2026** — Membuat repositori dan struktur awal backend.
- **16 Des 2026** — Menata endpoint autentikasi dan membuat empat tabel berelasi.
- **17 Des 2026** — Menambahkan enam layanan awal, PDO, respons JSON, registrasi, login, dan pembaruan token.
- **22 Des 2026** — Menyiapkan modul layanan, jadwal, reservasi, dan akun serta menguji login lokal.
- **23 Des 2026** — Menambahkan pemeriksaan hak akses, validasi data pengguna, logout, dan profil aktif.
- **24 Des 2026** — Menambahkan pemeriksaan server, pengelolaan layanan, validasi jadwal, dan penguncian slot.

### 25 Desember 2026 — Jadwal, reservasi, dan pengguna

- Menambahkan pengelolaan jadwal, pencarian berdasarkan tanggal, dan pemeriksaan slot melalui `tests/cek-jadwal.php`.
- Menghubungkan pemesanan dengan penerbitan nomor antrean, pencarian, pembaruan status, dan pembatalan oleh pemilik.
- Melengkapi pengelolaan akun, pembaruan profil, dan perubahan kata sandi. Menyamakan zona waktu PHP dan MySQL ke WIB serta mengecualikan berkas IDE dari Git.


### 28 Desember 2026 — Penyempurnaan Backend dan Penyesuaian SRS

- **Autentikasi dan keamanan** — Menyempurnakan validasi JWT, identitas sesi, rotasi refresh token, logout, dan pembatasan hak akses pengguna.
- **Validasi dan database** — Menyesuaikan validasi input pengguna, batas email `VARCHAR(100)`, dan harga layanan `DECIMAL(10,2)` berdasarkan SRS.
- **Layanan perawatan** — Menyempurnakan operasi CRUDS, validasi harga, durasi, serta pencarian berdasarkan nama layanan.
- **Jadwal operasional** — Memperbaiki validasi dan penyaringan slot waktu yang tersedia bagi pelanggan.
- **Reservasi** — Menyempurnakan detail, riwayat, dan pencarian reservasi berdasarkan hak akses Admin dan Pelanggan.
- **Pengelolaan pelanggan** — Memperbaiki validasi data, pencarian pelanggan, dan perlindungan riwayat reservasi saat penghapusan akun.
- **Konfigurasi server** — Merapikan konfigurasi database dan endpoint pemeriksaan kesehatan REST API.

**Pengujian backend**

- Seluruh file PHP berhasil melewati pemeriksaan sintaks menggunakan `php -l`.
- Pemeriksaan koneksi database, database locking, struktur tabel, validasi tanggal, dan pembacaan jadwal melalui `tests/cek-jadwal.php` berhasil.

**Pengujian berikutnya** — Verifikasi autentikasi JWT, otorisasi, CRUDS, pencegahan pemesanan ganda, dan pembatalan reservasi melalui Postman.

</details>
