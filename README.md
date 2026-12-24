# BeauTime — Backend REST API

**Aplikasi Booking dan Antrean Salon Kecantikan** · PAM 2026 · Pembaruan 24 Desember 2026

BeauTime membantu pelanggan memilih layanan dan memesan waktu perawatan sebelum datang ke salon. Admin mengatur katalog, membuka jadwal, dan memperbarui status antrean. Pelanggan membayar langsung di salon.

REST API ini menghubungkan aplikasi Android dengan MySQL. Server memeriksa hak akses, memvalidasi ketersediaan slot, dan menerbitkan nomor antrean. Aplikasi Android menggunakan data reservasi untuk membuat e-tiket PDF yang dapat dibuka secara luring.

[Daftar endpoint](#9-daftar-endpoint-rest-api) · [Instalasi](#12-cara-instalasi-backend) · [Status fitur](#14-status-implementasi-backend) · [Pengujian](#15-status-pengujian-api) · [Progres mingguan](#16-progres-mingguan)

> **Per 24 Desember 2026** · Ada 12 endpoint yang sudah dicatat dalam commit lokal, mencakup pemeriksaan server, autentikasi, dan layanan perawatan. Sebanyak 19 endpoint lain tersedia dalam salinan pengembangan. Fungsi pendukung jadwal dan reservasi sudah masuk commit tersendiri.

---

## 1. Identitas Mahasiswa

| Informasi | Keterangan |
|---|---|
| Nama | Rara Andini Batrisyia |
| NIM | 20240140152 |
| Kelas | E |
| Mata kuliah | Pengembangan Aplikasi Mobile (PAM) 2026 |
| Proyek | BeauTime |
| Topik | UMKM salon kecantikan |
| Komponen | Backend REST API |
| Acuan | SRS BeauTime versi 0.1, 21 November 2026 |

---

## 2. Repositori Proyek

| Komponen | Repositori | Cabang utama |
|---|---|---|
| Backend REST API | [0152_API_BeauTime](https://github.com/Raraandini/0152_API_BeauTime) | `main` |
| Aplikasi Android | [0152_BeauTime](https://github.com/Raraandini/0152_BeauTime) | `master` |

[Riwayat commit backend](https://github.com/Raraandini/0152_API_BeauTime/commits/main/)

---

## 3. Teknologi yang Digunakan

| Komponen | Teknologi dan fungsi |
|---|---|
| Server | PHP native 8.2 untuk menangani permintaan HTTP dan mengirim respons JSON |
| Basis data | MySQL dan InnoDB untuk relasi, transaksi, dan penguncian baris |
| Akses data | PDO dengan *prepared statements* |
| Autentikasi | JWT HS256 untuk *access token* dan *refresh token* |
| Penyimpanan kredensial | `password_hash()` untuk kata sandi dan SHA-256 untuk hash *refresh token* |
| Pengembangan | XAMPP, phpMyAdmin, Visual Studio Code, Git, dan GitHub |
| Pemeriksaan API | PowerShell dan Postman |

### Integrasi dengan Android

Aplikasi Android menargetkan Android 8.0 (API 26) atau lebih baru dan menggunakan Kotlin, Jetpack Compose, Material 3, Navigation Compose, dan arsitektur MVVM. Retrofit dan OkHttp mengirim permintaan HTTP, Gson memetakan JSON, dan Kotlin Coroutines menangani operasi asinkron. DataStore menyimpan sesi pengguna. Arsip e-tiket menggunakan penyimpanan internal Android.

---

## 4. Fitur Utama

CRUDS mencakup tambah (*Create*), lihat (*Read*), ubah (*Update*), hapus (*Delete*), dan cari (*Search*). Hak akses setiap operasi mengikuti peran pengguna.

### 4.1 Autentikasi dan otorisasi

**FR-AUTH-001 hingga FR-AUTH-006** · Registrasi publik membuat akun `pelanggan`. Server memeriksa kelengkapan data, format dan keunikan email, nomor telepon, serta kata sandi minimal enam karakter. Saat login berhasil, server mengirim profil dan sepasang token. Aplikasi menggunakan peran untuk menentukan menu, sedangkan server memeriksa identitas dan hak akses setiap permintaan yang dilindungi.

### 4.2 Layanan perawatan

**FR-LAY-001 hingga FR-LAY-006** · Admin menambah, mengubah, dan menghapus layanan. Kedua peran dapat melihat katalog, membuka detail, serta mencari layanan berdasarkan nama atau deskripsi. Nama dan deskripsi wajib diisi. Harga dan durasi harus positif. Server menolak penghapusan layanan yang memiliki riwayat reservasi.

### 4.3 Jadwal operasional

**FR-JDW-001 hingga FR-JDW-006** · Admin membuat slot, mengatur jam, dan membuka atau menutup ketersediaan. Jam selesai harus setelah jam mulai. Rentang waktu pada tanggal yang sama tidak boleh bertabrakan. Admin hanya dapat menghapus slot tanpa riwayat reservasi. Pelanggan dapat mencari jam yang tersedia berdasarkan tanggal.

### 4.4 Reservasi dan antrean

**FR-BKG-001 hingga FR-BKG-006** · Pelanggan memilih satu layanan dan satu slot. Server memeriksa ketersediaan serta durasi, lalu membuat nomor antrean unik. Admin dapat mencari berdasarkan nama pelanggan atau nomor antrean dan memperbarui status. Pelanggan hanya dapat membaca, mencari, dan membatalkan reservasi miliknya sesuai [ketentuan reservasi](#11-alur-status-reservasi).

### 4.5 E-tiket reservasi

**FR-FILE-001 hingga FR-FILE-003** · API menyediakan nomor antrean, nama pelanggan, layanan, tanggal, jam, dan status. Aplikasi Android membuat dan menyimpan PDF, menampilkan arsip beserta isi tiket tanpa internet, serta memberi tahu pengguna jika penyimpanan atau pembacaan berhasil atau gagal.

### 4.6 Akun pengguna

Admin dapat membuat, melihat, dan mencari akun pelanggan. Pengguna yang sudah login dapat melihat dan mengubah profil serta mengganti kata sandinya sendiri. Admin hanya dapat menghapus akun pelanggan yang belum memiliki riwayat reservasi.

---

## 5. Hak Akses Pengguna

Registrasi publik selalu menghasilkan akun pelanggan. Hak admin mengikuti peran yang tersimpan di basis data.

| Tindakan | Admin (Stylist) | Pelanggan |
|---|---|---|
| Masuk, memperbarui sesi, dan keluar | Ya | Ya |
| Melihat dan mengubah profil serta kata sandi sendiri | Ya | Ya |
| Melihat katalog, detail, dan mencari layanan | Ya | Ya |
| Menambah, mengubah, dan menghapus layanan | Ya | Tidak |
| Melihat dan mencari jadwal | Semua jadwal | Jadwal mendatang |
| Membuat, mengubah, membuka, menutup, dan menghapus slot | Ya | Tidak |
| Membuat reservasi | Tidak | Ya |
| Melihat detail, riwayat, dan hasil pencarian reservasi | Semua pelanggan | Milik sendiri |
| Memperbarui status pelayanan | Ya | Tidak |
| Membatalkan reservasi sebelum jadwal dimulai | Tidak | Milik sendiri, jika masih `Menunggu` |
| Mengelola daftar akun pelanggan | Ya | Tidak |
| Menyimpan dan membuka e-tiket di Android | Tidak | Milik sendiri |

---

## 6. Arsitektur Sistem

```mermaid
flowchart TD
    A[Antarmuka Jetpack Compose] <--> B[ViewModel]
    B <--> C[Repository]
    C <--> D[Retrofit dan OkHttp]
    D <-->|HTTP dan JSON| E[REST API PHP]
    E -->|Endpoint terproteksi| F[Middleware JWT dan peran]
    E -->|Endpoint publik| G[Validasi dan logika aplikasi]
    F --> G
    G <--> H[PDO]
    H <--> I[(MySQL)]
    A <-->|Baca dan simpan| J[E-tiket PDF di perangkat]
```

Saat pelanggan memesan layanan, aplikasi mengirim ID layanan dan ID jadwal. Server menentukan identitas pelanggan dari token, memeriksa slot dalam transaksi, lalu mengembalikan data reservasi. Aplikasi dapat menggunakan data itu untuk menyusun PDF.

---

## 7. Struktur Folder Backend

Struktur ini mencakup berkas pengembangan lokal. Ketersediaan setiap modul dalam riwayat Git dicatat di [bagian 14](#14-status-implementasi-backend).

| Lokasi | Isi dan tanggung jawab |
|---|---|
| `api/health.php` | Status API dan koneksi basis data |
| `api/auth/` | Registrasi, login, pembaruan token, logout, dan profil aktif |
| `api/layanan/` | Katalog dan pengelolaan layanan |
| `api/jadwal/` | Slot, tanggal, rentang jam, dan ketersediaan |
| `api/booking/` | Transaksi reservasi, antrean, riwayat, dan pembatalan |
| `api/user/` | Pengelolaan pelanggan, profil pribadi, dan kata sandi |
| `config/` | Koneksi PDO, contoh konfigurasi database dan JWT, serta konfigurasi privat lokal |
| `database/` | Skema `beautime.sql` dan data awal `seed.sql` |
| `helpers/` | `response.php`, `jwt.php`, `validation.php`, `jadwal.php`, dan `reservasi.php` |
| `middleware/` | `auth.php` memeriksa identitas dan `role.php` memeriksa hak akses |
| `tests/` | Pemeriksaan lokal jadwal melalui `cek-jadwal.php` |
| `.gitignore` | Pengecualian berkas lokal dari Git |
| `README.md` | Panduan instalasi, daftar endpoint, pengujian, dan riwayat pengerjaan |

<details>
<summary>Lihat susunan berkas proyek</summary>

```text
0152_API_BeauTime/
│
├── api/
│   ├── health.php
│   │
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── me.php
│   │   ├── refresh.php
│   │   └── register.php
│   │
│   ├── booking/
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── detail.php
│   │   ├── read.php
│   │   ├── search.php
│   │   └── update.php
│   │
│   ├── jadwal/
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── detail.php
│   │   ├── read.php
│   │   ├── search.php
│   │   └── update.php
│   │
│   ├── layanan/
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── detail.php
│   │   ├── read.php
│   │   ├── search.php
│   │   └── update.php
│   │
│   └── user/
│       ├── change_password.php
│       ├── create.php
│       ├── delete.php
│       ├── detail.php
│       ├── read.php
│       ├── search.php
│       └── update.php
│
├── config/
│   ├── database.php
│   ├── database.example.php
│   └── jwt.example.php
│
├── database/
│   ├── beautime.sql
│   └── seed.sql
│
├── helpers/
│   ├── jadwal.php
│   ├── jwt.php
│   ├── reservasi.php
│   ├── response.php
│   └── validation.php
│
├── middleware/
│   ├── auth.php
│   └── role.php
│
├── tests/
│   └── cek-jadwal.php
│
├── .gitignore
└── README.md
```

</details>

---

## 8. Struktur Basis Data

Skema `database/beautime.sql` membuat basis data `beautime_db` dengan empat tabel InnoDB, set karakter `utf8mb4`, dan kolasi `utf8mb4_unicode_ci`. Konfigurasi pengembangan menggunakan MySQL di `127.0.0.1:3308`.

| Tabel | Kunci utama | Atribut lain |
|---|---|---|
| `user` | `id_user` | `nama`, `email`, `password_hash`, `no_hp`, `role`, `refresh_token` |
| `layanan_treatment` | `id_layanan` | `nama_layanan`, `deskripsi`, `harga`, `durasi_menit` |
| `jadwal_tersedia` | `id_jadwal` | `tanggal`, `jam_mulai`, `jam_selesai`, `status_tersedia` |
| `booking_reservasi` | `id_booking` | `id_user`, `id_layanan`, `id_jadwal`, `nomor_antrean`, `status_booking`, `created_at` |

<details>
<summary>Lihat tipe data dan batasan setiap kolom</summary>

### 8.1 Tabel pengguna

Tabel `user` menyimpan informasi akun Admin dan Pelanggan.

| Kolom | Tipe data | Keterangan |
|---|---|---|
| `id_user` | INT | Primary Key, Auto Increment |
| `nama` | VARCHAR(100) | Nama lengkap pengguna |
| `email` | VARCHAR(150) | Alamat email unik |
| `password_hash` | VARCHAR(255) | Hash kata sandi |
| `no_hp` | VARCHAR(20) | Nomor telepon |
| `role` | ENUM | admin atau pelanggan |
| `refresh_token` | TEXT | Hash refresh token aktif atau NULL |

### 8.2 Tabel layanan perawatan

Tabel `layanan_treatment` menyimpan katalog layanan perawatan salon.

| Kolom | Tipe data | Keterangan |
|---|---|---|
| `id_layanan` | INT | Primary Key, Auto Increment |
| `nama_layanan` | VARCHAR(100) | Nama layanan perawatan |
| `deskripsi` | TEXT | Deskripsi layanan |
| `harga` | DECIMAL(12,2) | Harga layanan |
| `durasi_menit` | INT | Durasi perawatan dalam menit |

### 8.3 Tabel jadwal tersedia

Tabel `jadwal_tersedia` menyimpan slot jadwal operasional salon.

| Kolom | Tipe data | Keterangan |
|---|---|---|
| `id_jadwal` | INT | Primary Key, Auto Increment |
| `tanggal` | DATE | Tanggal layanan |
| `jam_mulai` | TIME | Waktu mulai |
| `jam_selesai` | TIME | Waktu selesai |
| `status_tersedia` | BOOLEAN | Status ketersediaan slot |

### 8.4 Tabel reservasi

Tabel `booking_reservasi` menyimpan transaksi reservasi pelanggan dan informasi antrean.

| Kolom | Tipe data | Keterangan |
|---|---|---|
| `id_booking` | INT | Primary Key, Auto Increment |
| `id_user` | INT | Foreign Key tabel user |
| `id_layanan` | INT | Foreign Key tabel layanan_treatment |
| `id_jadwal` | INT | Foreign Key tabel jadwal_tersedia |
| `nomor_antrean` | VARCHAR(30) | Nomor antrean unik |
| `status_booking` | ENUM | Menunggu, Diproses, Selesai, atau Dibatalkan |
| `created_at` | TIMESTAMP | Waktu pembuatan reservasi |

Skema awal memakai `VARCHAR(150)` untuk email dan `DECIMAL(12,2)` untuk harga. Diagram B2 pada halaman 23 SRS mencantumkan `VARCHAR(100)` dan `DECIMAL(10,2)`. Penyesuaian kedua kolom perlu diverifikasi terhadap data dan skema yang digunakan saat instalasi.

</details>

### 8.5 Diagram relasi entitas

```mermaid
erDiagram
    USER ||--o{ BOOKING_RESERVASI : membuat
    LAYANAN_TREATMENT ||--o{ BOOKING_RESERVASI : dipilih
    JADWAL_TERSEDIA ||--o{ BOOKING_RESERVASI : digunakan

    USER {
        int id_user PK
        varchar nama
        varchar email UK
        varchar password_hash
        varchar no_hp
        enum role
        text refresh_token
    }

    LAYANAN_TREATMENT {
        int id_layanan PK
        varchar nama_layanan
        text deskripsi
        decimal harga
        int durasi_menit
    }

    JADWAL_TERSEDIA {
        int id_jadwal PK
        date tanggal
        time jam_mulai
        time jam_selesai
        boolean status_tersedia
    }

    BOOKING_RESERVASI {
        int id_booking PK
        int id_user FK
        int id_layanan FK
        int id_jadwal FK
        varchar nomor_antrean UK
        enum status_booking
        timestamp created_at
    }
```

### 8.6 Relasi antartabel

Setiap reservasi memiliki tiga kunci asing yang menghubungkannya dengan satu pelanggan, satu layanan, dan satu jadwal. Email dan nomor antrean masing-masing bersifat unik. Kombinasi tanggal, jam mulai, dan jam selesai juga unik.

Satu jadwal dapat memiliki beberapa riwayat karena pelanggan bisa membatalkan pesanan. Server memeriksa status reservasi dan mengunci slot selama transaksi agar dua pelanggan tidak memesan slot yang sama.

### 8.7 Data awal layanan perawatan

Data awal layanan tersedia pada berkas `database/seed.sql`.

| No. | Nama Layanan | Harga | Durasi |
|:---:|---|---:|---:|
| 1 | Hair Spa | Rp85.000 | 60 menit |
| 2 | Facial Treatment | Rp100.000 | 60 menit |
| 3 | Creambath | Rp65.000 | 45 menit |
| 4 | Nail Art | Rp75.000 | 60 menit |
| 5 | Haircut | Rp50.000 | 30 menit |
| 6 | Hair Coloring | Rp200.000 | 120 menit |

---

## 9. Daftar Endpoint REST API

Gabungkan alamat server dengan jalur lengkap pada tabel. Contohnya, `GET /api/health.php` di komputer pengembangan menggunakan `http://127.0.0.1:8000/api/health.php`.

| Lingkungan | Alamat server | Base URL Retrofit |
|---|---|---|
| Komputer pengembangan | `http://127.0.0.1:8000` | `http://127.0.0.1:8000/api/` |
| Android Emulator | `http://10.0.2.2:8000` | `http://10.0.2.2:8000/api/` |

Jika Base URL Retrofit sudah berakhir dengan `/api/`, gunakan jalur relatif seperti `auth/login.php`. Parameter GET dikirim melalui URL. Operasi tulis menerima data JSON.

### 9.1 Pemeriksaan server

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| GET | `/api/health.php` | Publik | Memeriksa API dan koneksi basis data |

### 9.2 Autentikasi

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| POST | `/api/auth/register.php` | Publik | Membuat akun pelanggan dengan `nama`, `email`, `no_hp`, dan `password` |
| POST | `/api/auth/login.php` | Publik | Memverifikasi `email` dan `password` |
| POST | `/api/auth/refresh.php` | Refresh token | Menukar `refresh_token` aktif dengan pasangan token baru |
| POST | `/api/auth/logout.php` | Refresh token | Mencabut `refresh_token` yang sesuai |
| GET | `/api/auth/me.php` | Kedua peran | Mengambil profil pemilik access token |

### 9.3 Layanan perawatan

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| POST | `/api/layanan/create.php` | Admin | Menambahkan `nama_layanan`, `deskripsi`, `harga`, dan `durasi_menit` |
| GET | `/api/layanan/read.php` | Kedua peran | Menampilkan katalog layanan |
| GET | `/api/layanan/detail.php` | Kedua peran | Mengambil satu layanan berdasarkan `id_layanan` |
| PUT | `/api/layanan/update.php` | Admin | Mengubah layanan menggunakan `id_layanan` dan seluruh data layanan |
| DELETE | `/api/layanan/delete.php` | Admin | Menghapus layanan tanpa riwayat reservasi menggunakan `id_layanan` |
| GET | `/api/layanan/search.php` | Kedua peran | Mencari nama atau deskripsi menggunakan `keyword` |

### 9.4 Jadwal operasional

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| POST | `/api/jadwal/create.php` | Admin | Menambahkan `tanggal`, `jam_mulai`, `jam_selesai`, dan opsional `status_tersedia` |
| GET | `/api/jadwal/read.php` | Kedua peran | Menampilkan daftar jadwal sesuai peran |
| GET | `/api/jadwal/detail.php` | Kedua peran | Mengambil satu slot berdasarkan `id_jadwal` |
| PUT | `/api/jadwal/update.php` | Admin | Mengubah jam, tanggal, atau ketersediaan berdasarkan `id_jadwal` |
| DELETE | `/api/jadwal/delete.php` | Admin | Menghapus slot tanpa riwayat menggunakan `id_jadwal` |
| GET | `/api/jadwal/search.php` | Kedua peran | Mencari berdasarkan `tanggal` dengan format `YYYY-MM-DD` |

Gunakan format jam `HH:MM:SS`. Parameter `tersedia_saja=1` membatasi hasil ke slot yang bisa dipesan. Pencarian tanggal oleh pelanggan memakai filter ini secara otomatis jika parameter tidak diberikan.

### 9.5 Reservasi dan antrean

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| POST | `/api/booking/create.php` | Pelanggan | Memesan satu `id_layanan` dan satu `id_jadwal` |
| GET | `/api/booking/read.php` | Kedua peran | Menampilkan seluruh antrean bagi admin atau riwayat pribadi bagi pelanggan |
| GET | `/api/booking/detail.php` | Kedua peran | Mengambil detail berdasarkan `id_booking` dengan pemeriksaan kepemilikan |
| PUT | `/api/booking/update.php` | Admin | Mengubah `status_booking` berdasarkan `id_booking` |
| DELETE | `/api/booking/delete.php` | Pelanggan | Membatalkan reservasi sendiri menggunakan `id_booking` |
| GET | `/api/booking/search.php` | Kedua peran | Mencari nomor antrean, nama pelanggan, layanan, atau status melalui `keyword` sesuai hak akses |

### 9.6 Pengguna

| Metode | Endpoint | Akses | Fungsi dan masukan |
|---|---|---|---|
| POST | `/api/user/create.php` | Admin | Membuat pelanggan dengan `nama`, `email`, `no_hp`, dan `password` |
| GET | `/api/user/read.php` | Admin | Menampilkan daftar pelanggan |
| GET | `/api/user/detail.php` | Kedua peran | Melihat profil sendiri atau detail pengguna berdasarkan `id_user` sesuai hak akses |
| PUT | `/api/user/update.php` | Kedua peran | Memperbarui `nama`, `email`, dan `no_hp` milik akun yang sedang login |
| DELETE | `/api/user/delete.php` | Admin | Menghapus akun pelanggan tanpa riwayat reservasi menggunakan `id_user` |
| GET | `/api/user/search.php` | Admin | Mencari nama, email, atau nomor telepon melalui `keyword` |
| PUT | `/api/user/change_password.php` | Kedua peran | Mengirim `password_lama`, `password_baru`, dan `konfirmasi_password` |

### 9.7 Rekap endpoint

| Modul | Jumlah | Status per 24 Desember 2026 |
|---|---:|---|
| Pemeriksaan server | 1 | Sudah di-commit |
| Autentikasi | 5 | Sudah di-commit |
| Layanan perawatan | 6 | Sudah di-commit |
| Jadwal operasional | 6 | Endpoint lokal, helper sudah di-commit |
| Reservasi dan antrean | 6 | Endpoint lokal, helper sudah di-commit |
| Pengguna | 7 | Endpoint lokal |
| **Total** | **31** | **12 sudah di-commit dan 19 masih lokal** |

Berkas helper dan middleware mendukung endpoint. Keduanya tidak dihitung sebagai endpoint tersendiri.

---

## 10. Format Permintaan dan Respons API

### 10.1 Header HTTP

Untuk permintaan dengan isi JSON, gunakan header berikut.

```http
Content-Type: application/json
Accept: application/json
```

Untuk endpoint yang memerlukan access token, tambahkan header ini.

```http
Authorization: Bearer <access_token>
```

### 10.2 Login

`POST /api/auth/login.php`

```json
{
  "email": "pelanggan@example.com",
  "password": "<kata_sandi>"
}
```

### 10.3 Contoh respons login berhasil

`200 OK`

```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "access_token": "<access_token>",
    "refresh_token": "<refresh_token>",
    "user": {
      "id_user": 1,
      "nama": "Pelanggan BeauTime",
      "email": "pelanggan@example.com",
      "no_hp": "081234567890",
      "role": "pelanggan"
    }
  }
}
```

### 10.4 Contoh respons login gagal

`401 Unauthorized`

```json
{
  "success": false,
  "message": "Email atau password salah",
  "data": null
}
```

### 10.5 Contoh pembuatan reservasi

`POST /api/booking/create.php` dengan access token pelanggan. Ganti kedua ID sesuai layanan dan slot yang tersedia.

```json
{
  "id_layanan": 1,
  "id_jadwal": 3
}
```

Server mengambil identitas pelanggan dari token. Reservasi yang berhasil menghasilkan respons `201 Created` berisi nomor antrean. Jika pelanggan lain lebih dahulu memesan slot tersebut, server mengembalikan `409 Conflict`.

### 10.6 Kode status HTTP

| Status HTTP | Keterangan |
|---|---|
| 200 OK | Permintaan berhasil |
| 201 Created | Data berhasil dibuat |
| 400 Bad Request | Data masukan tidak valid |
| 401 Unauthorized | Autentikasi gagal atau token tidak valid |
| 403 Forbidden | Pengguna tidak memiliki hak akses |
| 404 Not Found | Data tidak ditemukan |
| 405 Method Not Allowed | Metode HTTP tidak diizinkan |
| 409 Conflict | Terjadi konflik data |
| 500 Internal Server Error | Terjadi kesalahan pada server |
| 503 Service Unavailable | Layanan sementara tidak tersedia |

---

## 11. Alur Status Reservasi

```mermaid
flowchart TD
    A[Pelanggan memilih layanan dan slot] --> B{Slot tersedia dan durasi cukup?}
    B -->|Tidak| C[Pilih jadwal lain]
    C --> A
    B -->|Ya| D[Menunggu]
    D -->|Admin memulai perawatan| E[Diproses]
    E -->|Admin menyelesaikan perawatan| F[Selesai]
    D -->|Pemilik membatalkan sebelum jam mulai| G[Dibatalkan]
    G --> H[Slot dapat dibuka kembali]
```

| Status | Arti |
|---|---|
| `Menunggu` | Server telah menyimpan pesanan dan menerbitkan nomor antrean. |
| `Diproses` | Admin telah memulai pelayanan. |
| `Selesai` | Admin telah menyelesaikan pelayanan. |
| `Dibatalkan` | Pelanggan telah membatalkan pesanan. Riwayat tetap tersimpan. |

### Ketentuan reservasi

1. Pelanggan yang sudah login memilih satu layanan dan satu slot mendatang. Durasi slot harus cukup untuk layanan tersebut.
2. Server mengunci jadwal, memeriksa kembali ketersediaan, lalu memperbarui status slot dan menyimpan pesanan dalam satu transaksi.
3. Setiap reservasi menerima nomor unik dengan pola `BT-YYYYMMDD-XXX`. Contoh `BT-20261224-001` menunjukkan antrean pertama untuk tanggal layanan 24 Desember 2026.
4. Hanya pemilik reservasi yang dapat membatalkannya saat statusnya masih `Menunggu` dan jam layanan belum dimulai.
5. Jika tidak ada reservasi lain yang masih berlaku dan jam mulai belum lewat, slot dapat dipesan kembali. Nomor antrean terdahulu tetap tersimpan dalam riwayat.

---

## 12. Cara Instalasi Backend

### 12.1 Persiapan

Siapkan Git, PHP 8.2, dan MySQL dengan InnoDB. Contoh perintah menggunakan PowerShell dan XAMPP di Windows. Sesuaikan lokasi PHP dan port MySQL pada komputer yang digunakan.

```powershell
& "C:\xampp\php\php.exe" -m | Select-String "pdo_mysql|mbstring|openssl"
```

### 12.2 Menyalin repositori

Untuk instalasi baru, jalankan perintah berikut. Jika proyek sudah tersedia di komputer, buka folder backend yang berisi `api/`, `config/`, dan `database/`.

```powershell
git clone https://github.com/Raraandini/0152_API_BeauTime.git
Set-Location "0152_API_BeauTime"
```

### 12.3 Menyiapkan basis data

1. Jalankan MySQL melalui XAMPP. Aktifkan Apache jika menggunakan phpMyAdmin dari XAMPP.
2. Buka [phpMyAdmin lokal](http://localhost/phpmyadmin/).
3. Impor `database/beautime.sql` untuk membuat `beautime_db` dan empat tabel utama.
4. Pilih `beautime_db`, lalu impor `database/seed.sql` sekali pada instalasi baru. Mengulang impor dapat menggandakan enam layanan awal.

Data awal hanya mengisi katalog. Admin perlu menambahkan slot sebelum pelanggan dapat memilih jam perawatan.

### 12.4 Mengatur koneksi MySQL

Buat berkas konfigurasi lokal jika belum ada.

```powershell
if (!(Test-Path 'config/database.local.php')) {
    Copy-Item 'config/database.example.php' 'config/database.local.php'
}
```

Sesuaikan nilai di `config/database.local.php`. Port `3308` mengikuti konfigurasi pengembangan BeauTime.

```php
<?php
return [
    'host' => '127.0.0.1',
    'port' => '3308',
    'dbname' => 'beautime_db',
    'username' => '<pengguna_mysql>',
    'password' => '<kata_sandi_mysql>'
];
```

### 12.5 Mengatur JWT

```powershell
if (!(Test-Path 'config/jwt.local.php')) {
    Copy-Item 'config/jwt.example.php' 'config/jwt.local.php'
}
```

Saat menyiapkan instalasi baru, buat nilai acak untuk `secret` dan simpan hanya di `config/jwt.local.php`. Pertahankan pengaturan `access_expiry` dan `refresh_expiry` dari konfigurasi contoh.

```powershell
& "C:\xampp\php\php.exe" -r "echo bin2hex(random_bytes(32));"
```

Periksa bahwa Git mengabaikan kedua berkas privat. Kedua jalur seharusnya muncul pada hasil perintah berikut.

```powershell
git check-ignore config/database.local.php config/jwt.local.php
```

### 12.6 Menjalankan server PHP

Jalankan dari direktori utama backend dan biarkan terminal tetap terbuka.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000
```

### 12.7 Memeriksa server

Dari terminal PowerShell kedua, jalankan permintaan berikut.

```powershell
Invoke-RestMethod -Method Get -Uri 'http://127.0.0.1:8000/api/health.php' |
    ConvertTo-Json -Depth 4
```

Jika API dan koneksi basis data aktif, respons yang diharapkan adalah `200 OK` dengan isi seperti berikut.

```json
{
  "success": true,
  "message": "BeauTime API berjalan dengan baik",
  "data": {
    "application": "BeauTime API",
    "version": "1.0.0",
    "database": "connected",
    "status": "online"
  }
}
```

### 12.8 Menghubungkan Android Emulator

Gunakan `http://10.0.2.2:8000/api/` sebagai Base URL Retrofit di emulator. Pastikan server PHP dan MySQL aktif, aplikasi memiliki izin `INTERNET`, serta konfigurasi jaringan varian debug mengizinkan HTTP lokal ke `10.0.2.2`. Gunakan HTTPS untuk penerapan di luar lingkungan pengembangan lokal.

---

## 13. Mekanisme Keamanan

### 13.1 Autentikasi JWT

PHP memverifikasi kata sandi dengan `password_verify()` terhadap hash yang dibuat oleh `password_hash()`. Setelah login, server menerbitkan JWT HS256 dengan tipe `access` dan `refresh`. Middleware memeriksa tanda tangan, penerbit, tipe, dan masa berlaku access token, lalu memuat akun untuk menentukan hak akses.

### 13.2 Pembaruan dan pencabutan sesi

```mermaid
flowchart TD
    A[Login berhasil] --> B[Server menerbitkan sepasang token]
    B --> C[Simpan hash refresh token di basis data]
    C --> D[Aplikasi menggunakan access token]
    D -->|Access token kedaluwarsa| E{Refresh token aktif dan valid?}
    E -->|Ya| B
    E -->|Tidak| F[Login ulang]
    D -->|Logout| G[Cabut refresh token dan hapus sesi lokal]
```

Kirim data berikut ke `POST /api/auth/refresh.php` untuk memperbarui sesi atau `POST /api/auth/logout.php` untuk keluar.

```json
{
  "refresh_token": "<refresh_token_aktif>"
}
```

- Server menyimpan satu hash SHA-256 refresh token aktif per akun. Login baru mengganti hash sebelumnya.
- Saat memperbarui sesi, server mencocokkan hash lama lalu menggantinya dengan hash baru. Aplikasi perlu menyimpan kedua token yang baru diterima.
- Saat logout, server menghapus hash yang cocok. Aplikasi Android menghapus token lokal dan kembali ke halaman login. Access token yang telah diterbitkan tetap mengikuti masa berlakunya.

### 13.3 Perlindungan data

- PDO menggunakan parameter terikat untuk nilai masukan pada kueri.
- Middleware memeriksa peran pengguna. Endpoint reservasi juga membatasi data pelanggan berdasarkan pemiliknya.
- Transaksi, pemeriksaan ketersediaan, dan penguncian jadwal melindungi proses pemesanan dari permintaan yang bersamaan.

### 13.4 Konfigurasi privat

| Berkas yang dapat disertakan dalam Git | Berkas privat di komputer pengembang |
|---|---|
| `config/database.example.php` | `config/database.local.php` |
| `config/jwt.example.php` | `config/jwt.local.php` |

Gunakan hanya nilai contoh dalam dokumentasi dan berkas yang dibagikan. Simpan kredensial MySQL, kunci JWT, serta token aktif di lingkungan lokal.

---

## 14. Status Implementasi Backend

**Pembaruan terakhir — 24 Desember 2026**

Tanda centang menunjukkan bahwa kode sudah dicatat dalam commit lokal. Hasil pengujian dan verifikasi integrasi dicatat terpisah di [bagian 15](#15-status-pengujian-api).

### 14.1 Sudah di-commit

- [x] Repositori, skema MySQL, empat tabel berelasi, dan enam layanan awal.
- [x] Koneksi PDO, konfigurasi contoh, dan fungsi respons JSON.
- [x] Registrasi, login, rotasi refresh token, logout, dan profil pengguna aktif.
- [x] Helper JWT, validasi pengguna, serta middleware autentikasi dan otorisasi.
- [x] Pemeriksaan status API dan koneksi basis data melalui `api/health.php`.
- [x] Katalog layanan, detail, dan pencarian untuk kedua peran.
- [x] Penambahan, perubahan, dan penghapusan layanan oleh admin.
- [x] Helper jadwal untuk validasi waktu, pencarian berdasarkan tanggal, dan pemeriksaan benturan.
- [x] Helper reservasi untuk validasi, transaksi, dan penguncian slot.

### 14.2 Tersedia secara lokal dan menunggu pencatatan dalam Git

- [ ] Enam endpoint di `api/jadwal/` untuk mengelola jadwal operasional.
- [ ] Enam endpoint di `api/booking/` untuk pemesanan, riwayat, pembatalan, dan perubahan status.
- [ ] Tujuh endpoint di `api/user/` untuk mengelola pelanggan, profil pribadi, dan kata sandi.

### 14.3 Verifikasi yang masih diperlukan

- [ ] Memeriksa respons HTTP dan JSON dari versi yang dijalankan di XAMPP.
- [ ] Menguji hak akses, validasi, dan kepemilikan data dari aplikasi Android.
- [ ] Memeriksa pencegahan pesanan ganda serta pembukaan kembali slot setelah pembatalan.
- [ ] Mengukur waktu respons API dalam kondisi jaringan normal.
- [ ] Menguji alur lengkap pelanggan dan admin hingga pembacaan e-tiket secara luring.

---

## 15. Status Pengujian API

### 15.1 Pengujian awal autentikasi

| Skenario | Respons yang tercatat | Hasil |
|---|---|---|
| Registrasi pelanggan | `201 Created` | Sesuai |
| Login pelanggan | `200 OK` | Sesuai |
| Login dengan kata sandi salah | `401 Unauthorized` | Sesuai |
| Pembaruan sesi dengan refresh token aktif | `200 OK` | Sesuai |
| Penggunaan kembali refresh token lama | `401 Unauthorized` | Sesuai |
| Refresh token tidak valid | `401 Unauthorized` | Sesuai |
| Refresh token kosong | `400 Bad Request` | Sesuai |

### 15.2 Pemeriksaan sintaks PHP

Pemeriksaan awal dengan `php -l` di lingkungan pengembangan berhasil untuk `helpers/jwt.php`, `helpers/validation.php`, `api/user/update.php`, dan `api/user/change_password.php`.

### 15.3 Uji pada salinan backend terpisah — 24 Desember 2026

Pengujian ini menggunakan salinan kode yang telah diperbaiki, PHP 8.2.32, MariaDB 11.8.9, data sintetis, dan konfigurasi sementara. Versi yang berjalan di XAMPP dan versi yang dikirim ke GitHub masih perlu diverifikasi secara terpisah.

| Pemeriksaan | Hasil pada salinan uji |
|---|---|
| Sintaks PHP | 38 berkas lulus pemeriksaan sintaks. |
| Respons API | 110 permintaan ke 31 endpoint menghasilkan status dan JSON yang diharapkan, termasuk penolakan untuk masukan atau hak akses yang tidak sesuai. |
| Akses tanpa token | Permintaan profil tanpa token mendapat `401`. |
| Hak akses | Pelanggan yang mencoba menambahkan layanan mendapat `403`. |
| Dua pelanggan memesan slot yang sama | Dua proses PHP menerima permintaan bersamaan. Satu berhasil dengan `201`, satu ditolak dengan `409`, dan hanya satu reservasi aktif tersimpan. |
| Pembatalan dan pemesanan ulang | Pembatalan oleh pemilik sebelum jadwal dimulai membuka kembali slot. Pemesanan berikutnya memperoleh nomor berbeda. |

### 15.4 Pengujian lanjutan pada versi proyek

| Area | Kriteria keberhasilan |
|---|---|
| Respons HTTP | Status dan tipe konten JSON tetap benar saat pengaturan penyangga keluaran PHP berubah. |
| Autentikasi | Aplikasi memperbarui sesi secara otomatis ketika access token kedaluwarsa. Setelah logout, refresh token yang sama ditolak. |
| Layanan | Admin dapat menjalankan CRUDS. Pelanggan hanya dapat melihat dan mencari. Harga yang akan tersimpan sebagai nol ditolak. |
| Jadwal | Jam selesai setelah jam mulai, tidak ada benturan, dan filter tanggal menampilkan slot yang sesuai. |
| Reservasi | Pembatasan riwayat, durasi layanan, transaksi bersamaan, pembatalan, dan perubahan status berjalan sesuai peran. |
| Pengguna | Profil hanya dapat diubah pemiliknya. Email ganda ditolak dan akun yang mempunyai riwayat reservasi tidak dapat dihapus. |
| Kinerja | Waktu respons API maksimal 3 detik pada jaringan normal sesuai NFR-PERF-001. |
| Integrasi Android | Data reservasi dapat ditampilkan, disimpan sebagai PDF, dan dibuka tanpa internet. Target baca dan tulis berkas kurang dari 2 detik sesuai NFR-PERF-002. |

---

## 16. Progres Mingguan

### 16.1 Rencana dan status pengembangan pertemuan 9–16

Tabel ini merangkum fokus tiap pertemuan. Catatan bertanggal di bawahnya menunjukkan waktu dan hasil pengerjaan yang tercatat.

| Pertemuan | Fokus | Status per 24 Desember 2026 |
|:---:|---|---|
| 9 | Repositori dan empat tabel berelasi | Selesai |
| 10 | PDO, respons JSON, JWT, dan autentikasi | Implementasi sudah di-commit |
| 11 | CRUDS layanan, jadwal, dan reservasi | Layanan sudah di-commit. Endpoint jadwal dan reservasi masih lokal. |
| 12 | Middleware, peran, dan akun pengguna | Middleware sudah di-commit. Endpoint pengguna masih lokal. |
| 13 | Validasi masukan, ketersediaan slot, dan transaksi | Helper validasi, jadwal, dan reservasi sudah di-commit. |
| 14 | Pengujian API, hak akses, dan transaksi bersamaan | Sudah diuji pada salinan terpisah. Verifikasi versi proyek masih diperlukan. |
| 15 | Integrasi Android melalui Retrofit | Integrasi awal. Alur kedua peran masih perlu diuji. |
| 16 | Pengujian akhir, dokumentasi, dan persiapan demo | Direncanakan |

### 16.2 Realisasi progres berdasarkan tanggal

#### 📅 13 Desember 2026 — Inisialisasi backend

- **Repositori awal** ([`60a8e36`](https://github.com/Raraandini/0152_API_BeauTime/commit/60a8e36)) · Menyiapkan struktur proyek PHP, direktori autentikasi, konfigurasi, basis data, helper, dan README awal.

---

#### 📅 16 Desember 2026 — Struktur REST API dan perancangan basis data

- **Struktur endpoint** ([`2d99b4d`](https://github.com/Raraandini/0152_API_BeauTime/commit/2d99b4d)) · Memindahkan autentikasi ke `api/auth/` dan menyiapkan implementasi awal login.
- **Skema MySQL** ([`2501349`](https://github.com/Raraandini/0152_API_BeauTime/commit/2501349)) · Membuat `beautime_db`, empat tabel utama, kunci utama, dan relasi antartabel.

---

#### 📅 17 Desember 2026 — Konfigurasi backend dan autentikasi JWT

- **Data awal** ([`7c8721a`](https://github.com/Raraandini/0152_API_BeauTime/commit/7c8721a)) · Menambahkan enam layanan beserta deskripsi, harga, dan durasi melalui `database/seed.sql`.
- **Koneksi PDO** ([`c097c1b`](https://github.com/Raraandini/0152_API_BeauTime/commit/c097c1b)) · Memisahkan konfigurasi lokal dan contoh serta memperbarui `.gitignore`.
- **Respons JSON** ([`2fd33fa`](https://github.com/Raraandini/0152_API_BeauTime/commit/2fd33fa)) · Menyeragamkan cara API membaca permintaan dan mengirim respons.
- **Helper JWT** ([`76119de`](https://github.com/Raraandini/0152_API_BeauTime/commit/76119de)) · Membuat dan memverifikasi token HS256, termasuk jenis dan masa berlakunya.
- **Registrasi** ([`81c0941`](https://github.com/Raraandini/0152_API_BeauTime/commit/81c0941)) · Memeriksa duplikasi email dan menyimpan hash kata sandi pelanggan.
- **Login** ([`e6c97b0`](https://github.com/Raraandini/0152_API_BeauTime/commit/e6c97b0)) · Memverifikasi kredensial, menerbitkan token, dan mengembalikan profil pengguna.
- **Rotasi refresh token** ([`7546aeb`](https://github.com/Raraandini/0152_API_BeauTime/commit/7546aeb)) · Mengganti hash token aktif ketika sesi diperbarui agar token lama tidak dapat digunakan lagi.

---

#### 📅 22 Desember 2026 — Pengembangan modul dan pemeriksaan awal

- **Katalog dan jadwal** · Menyiapkan operasi layanan, pengelolaan slot, validasi rentang waktu, dan pencarian berdasarkan tanggal.
- **Reservasi** · Menyiapkan proses pemesanan, perubahan status, pembatalan, dan pencegahan pemesanan ganda.
- **Akun** · Mengembangkan pengelolaan pelanggan, pembaruan profil, dan perubahan kata sandi.
- **Pemeriksaan lokal** · Memeriksa ekstensi dan sintaks PHP, menjalankan server pengembangan, dan mencatat respons login `200 OK`.

---

#### 📅 23 Desember 2026 — Autentikasi, otorisasi, dan validasi pengguna

- **Middleware** · Menambahkan `middleware/auth.php` untuk memeriksa Bearer token serta `middleware/role.php` untuk membatasi akses berdasarkan peran.
- **Validasi** · Menyatukan pemeriksaan nama, email, nomor telepon, dan kata sandi dalam `helpers/validation.php`.
- **Autentikasi** · Menyempurnakan registrasi, menambahkan logout dengan pencabutan refresh token, dan menyediakan profil aktif melalui `api/auth/me.php`.
- **Dokumentasi** · Memperbarui fitur, hak akses, skema basis data, endpoint, rencana pengujian, dan progres pengembangan.

---

#### 📅 24 Desember 2026 — CRUDS layanan dan pengelolaan slot reservasi

- **Pemeriksaan server** · Menambahkan `GET /api/health.php` untuk memeriksa status API dan koneksi MySQL.
- **Katalog layanan** · Menambahkan daftar, detail, dan pencarian berdasarkan nama atau deskripsi melalui `read.php`, `detail.php`, dan `search.php` di `api/layanan/`.
- **Pengelolaan layanan oleh admin** · Menambahkan `create.php`, `update.php`, dan `delete.php` di `api/layanan/`. Server memeriksa hak akses admin, memvalidasi harga dan durasi, serta menolak penghapusan layanan yang memiliki riwayat reservasi.
- **Jadwal dan reservasi** · Menambahkan `helpers/jadwal.php` dan `helpers/reservasi.php` untuk memvalidasi tanggal dan jam, mendeteksi benturan jadwal, serta mengunci slot selama transaksi untuk mencegah pemesanan ganda.
- **Dokumentasi** · Memperbarui daftar endpoint, status implementasi, hasil pengujian, dan progres pertemuan 9–16.

---

## 17. Target Pengembangan Selanjutnya

- [ ] Memeriksa batas email dan harga pada skema lokal serta konsistensi validasi tambah dan ubah layanan.
- [ ] Memastikan setiap berkas PHP mengirim header HTTP sebelum keluaran apa pun.
- [ ] Memverifikasi lalu mencatat endpoint jadwal, reservasi, dan pengguna dalam Git secara bertahap.
- [ ] Mengulang pengujian di XAMPP dengan data uji, termasuk dua pemesanan bersamaan dan pembatalan oleh pemilik.
- [ ] Memeriksa integrasi Android untuk admin dan pelanggan, termasuk penyegaran sesi dan e-tiket PDF.
- [ ] Memastikan empat entitas terhubung tampil di aplikasi dan memeriksa cakupan lima fitur CRUDS penuh sesuai pedoman PAM.
- [ ] Mengukur kinerja pada jaringan normal, menyelesaikan pengujian menyeluruh, dan menyiapkan demonstrasi.

---

## 18. Referensi

- *Software Requirements Specification* (SRS) BeauTime versi 0.1, 21 November 2026.
- *Pedoman Project Akhir Pengembangan Aplikasi Mobile 2026*, bagian C, D, dan F.
- [Dokumentasi PHP](https://www.php.net/docs.php) · [Dokumentasi MySQL](https://dev.mysql.com/doc/) · [Pengantar JWT](https://jwt.io/introduction) · [Android Developers](https://developer.android.com/)

---

**Rara Andini Batrisyia** · 20240140152 · Kelas E

Pengembangan Aplikasi Mobile 2026 · BeauTime
