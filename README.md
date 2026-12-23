# BeauTime — Backend REST API

## Aplikasi Booking dan Antrean Salon Kecantikan

**BeauTime** merupakan aplikasi mobile berbasis Android yang dirancang untuk membantu UMKM salon kecantikan dalam mengelola layanan perawatan, jadwal operasional, reservasi, dan antrean pelanggan secara digital.

Aplikasi ini memiliki dua peran pengguna, yaitu **Admin (Stylist)** dan **Pelanggan**. Admin bertugas mengelola katalog layanan perawatan, mengatur ketersediaan jadwal operasional, memantau antrean pelanggan, serta memperbarui status reservasi. Pelanggan dapat mencari layanan perawatan, memilih jadwal yang tersedia, melakukan reservasi, membatalkan pesanan, serta menyimpan dan membaca e-tiket reservasi secara offline.

Repositori ini berisi pengembangan backend REST API BeauTime menggunakan **PHP Native**, **MySQL**, dan **JSON Web Token (JWT)** untuk mendukung komunikasi antara aplikasi Android dan server.

Proses pembayaran layanan perawatan dilakukan secara langsung di lokasi salon.

Pengembangan aplikasi mengacu pada dokumen *Software Requirements Specification* (SRS) BeauTime dan Pedoman Project Akhir Pengembangan Aplikasi Mobile (PAM) 2026.

---

## 1. Identitas Mahasiswa

| Informasi | Keterangan |
|---|---|
| Nama | Rara Andini Batrisyia |
| NIM | 20240140152 |
| Kelas | E |
| Mata Kuliah | Pengembangan Aplikasi Mobile (PAM) |
| Tahun | 2026 |
| Nama Proyek | BeauTime |
| Topik Proyek | UMKM |
| Jenis Proyek | Backend REST API |

---

## 2. Repositori Proyek

Pengembangan BeauTime dipisahkan menjadi dua repositori untuk memudahkan pengelolaan kode sumber aplikasi Android dan backend REST API.

| Repositori | Fungsi | Tautan |
|---|---|---|
| Backend API | Pengelolaan data, autentikasi, otorisasi, dan transaksi reservasi | [0152_API_BeauTime](https://github.com/Raraandini/0152_API_BeauTime) |
| Mobile Android | Antarmuka aplikasi Android menggunakan Kotlin dan Jetpack Compose | [0152_BeauTime](https://github.com/Raraandini/0152_BeauTime) |

**Riwayat Pengembangan Backend**

[Riwayat Commit Backend BeauTime](https://github.com/Raraandini/0152_API_BeauTime/commits/main/)

---

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native 8.2 | Bahasa pemrograman backend |
| MySQL | Penyimpanan basis data relasional |
| InnoDB | Pengelolaan transaksi dan relasi antartabel |
| PDO | Koneksi dan pengolahan basis data |
| REST API | Komunikasi antara aplikasi Android dan server |
| JSON | Format pertukaran data |
| JWT HS256 | Pembuatan dan verifikasi token autentikasi |
| Access Token | Autentikasi permintaan ke endpoint terproteksi |
| Refresh Token | Pembaruan sesi autentikasi |
| Refresh Token Rotation | Penggantian refresh token setelah pembaruan sesi |
| Bearer Token | Pengiriman access token melalui HTTP header |
| Password Hashing | Penyimpanan kata sandi menggunakan `password_hash()` |
| SHA-256 | Penyimpanan hash refresh token |
| XAMPP | Lingkungan pengembangan lokal |
| phpMyAdmin | Pengelolaan basis data |
| Postman | Pengujian REST API |
| Visual Studio Code | Editor kode sumber backend |
| Git dan GitHub | Pengelolaan versi dan dokumentasi proyek |

---

## 4. Fitur Utama

Rancangan fitur backend mengacu pada kebutuhan fungsional dan nonfungsional dalam dokumen SRS BeauTime.

### 4.1 Autentikasi dan Otorisasi Berbasis Peran

- Registrasi akun pelanggan.
- Login Admin dan Pelanggan.
- Validasi data pengguna.
- Pembuatan JWT Access Token.
- Pembuatan JWT Refresh Token.
- Pembaruan sesi menggunakan Refresh Token.
- Rotasi Refresh Token.
- Logout pengguna.
- Pengambilan informasi profil pengguna aktif.
- Verifikasi token menggunakan middleware autentikasi.
- Pembatasan hak akses berdasarkan peran pengguna.
- Penyimpanan kata sandi dalam bentuk hash.
- Penanganan kesalahan autentikasi.

### 4.2 Manajemen Layanan Perawatan

Modul layanan perawatan digunakan untuk mengelola katalog layanan salon yang tersedia bagi pelanggan.

| Operasi | Fungsionalitas |
|---|---|
| Create | Menambahkan layanan perawatan baru |
| Read | Menampilkan daftar dan detail layanan perawatan |
| Update | Memperbarui nama, deskripsi, harga, dan durasi layanan |
| Delete | Menghapus layanan yang tidak tersedia |
| Search | Mencari layanan berdasarkan nama layanan |

Validasi data layanan meliputi kelengkapan data, harga lebih dari nol, dan durasi perawatan lebih dari nol.

### 4.3 Manajemen Jadwal Operasional

Modul jadwal operasional digunakan untuk mengatur ketersediaan waktu pelayanan salon.

| Operasi | Fungsionalitas |
|---|---|
| Create | Menambahkan slot jadwal operasional |
| Read | Menampilkan daftar dan detail jadwal |
| Update | Memperbarui tanggal, jam, dan status ketersediaan |
| Delete | Menghapus jadwal yang memenuhi ketentuan |
| Search | Mencari jadwal berdasarkan tanggal |

Ketentuan pengelolaan jadwal meliputi:

- Jam selesai harus lebih besar daripada jam mulai.
- Jadwal operasional tidak boleh bertabrakan.
- Admin dapat membuka dan menutup ketersediaan slot.
- Pelanggan dapat mencari slot waktu yang tersedia.
- Jadwal yang memiliki riwayat reservasi harus dijaga konsistensi datanya.

### 4.4 Manajemen Booking dan Antrean Reservasi

Modul reservasi merupakan fitur utama yang menghubungkan data pelanggan, layanan perawatan, dan jadwal operasional.

| Operasi | Fungsionalitas |
|---|---|
| Create | Membuat reservasi layanan perawatan |
| Read | Menampilkan daftar, detail, dan riwayat reservasi |
| Update | Memperbarui status reservasi |
| Delete | Membatalkan reservasi sesuai ketentuan |
| Search | Mencari data reservasi dan riwayat antrean |

Fitur pendukung reservasi meliputi:

- Pembuatan nomor antrean unik.
- Validasi ketersediaan jadwal.
- Validasi kesesuaian durasi layanan dengan slot jadwal.
- Pencegahan pemesanan ganda (*double booking*).
- Pengelolaan status reservasi.
- Pembatalan reservasi milik pelanggan.
- Pengembalian ketersediaan slot setelah pembatalan yang memenuhi ketentuan.
- Penyediaan informasi reservasi untuk pembuatan e-tiket.

### 4.5 Manajemen Akun Pengguna

Modul pengelolaan akun merupakan fitur pendukung autentikasi dan pengelolaan data pengguna.

| Operasi | Fungsionalitas |
|---|---|
| Create | Menambahkan akun pelanggan |
| Read | Menampilkan daftar dan detail pengguna |
| Update | Memperbarui informasi profil pengguna |
| Delete | Menghapus akun pelanggan yang memenuhi ketentuan |
| Search | Mencari data pelanggan |

Fitur pendukung lainnya meliputi:

- Pengambilan profil pengguna aktif.
- Perubahan kata sandi.
- Validasi format email.
- Validasi nomor telepon.
- Validasi kelengkapan data pengguna.
- Pemeriksaan duplikasi email.

### 4.6 Dukungan E-Tiket Reservasi

Backend menyediakan data reservasi yang diperlukan oleh aplikasi Android untuk menghasilkan e-tiket.

Informasi yang digunakan dalam e-tiket meliputi:

- Nomor antrean.
- Nama pelanggan.
- Nama layanan perawatan.
- Tanggal reservasi.
- Jam pelayanan.
- Status reservasi.

Proses pembuatan, penyimpanan, dan pembacaan berkas e-tiket berformat `.pdf` dilakukan pada aplikasi Android menggunakan penyimpanan internal perangkat.

E-tiket yang telah tersimpan dapat dibuka kembali secara offline tanpa memerlukan koneksi ke server.

---

## 5. Hak Akses Pengguna

Sistem BeauTime menggunakan otorisasi berbasis peran (*Role-Based Authorization*) dengan dua jenis pengguna.

### Admin (Stylist)

Admin bertanggung jawab atas pengelolaan operasional salon, katalog layanan, ketersediaan jadwal, serta pemantauan dan pembaruan status antrean pelanggan.

### Pelanggan (User)

Pelanggan merupakan pengguna yang dapat mencari layanan perawatan, memilih jadwal, membuat reservasi, melihat riwayat pribadi, membatalkan pesanan, serta mengakses e-tiket reservasi.

### Matriks Hak Akses

| Fitur | Admin | Pelanggan |
|---|:---:|:---:|
| Registrasi melalui aplikasi | ❌ | ✅ |
| Login | ✅ | ✅ |
| Logout | ✅ | ✅ |
| Pembaruan sesi | ✅ | ✅ |
| Melihat profil sendiri | ✅ | ✅ |
| Mengubah profil sendiri | ✅ | ✅ |
| Mengubah kata sandi sendiri | ✅ | ✅ |
| Melihat layanan perawatan | ✅ | ✅ |
| Menambahkan layanan | ✅ | ❌ |
| Mengubah layanan | ✅ | ❌ |
| Menghapus layanan | ✅ | ❌ |
| Mencari layanan | ✅ | ✅ |
| Melihat jadwal operasional | ✅ | ✅ |
| Menambahkan jadwal | ✅ | ❌ |
| Mengubah jadwal | ✅ | ❌ |
| Menghapus jadwal | ✅ | ❌ |
| Mengatur ketersediaan jadwal | ✅ | ❌ |
| Mencari jadwal | ✅ | ✅ |
| Membuat reservasi | ❌ | ✅ |
| Melihat seluruh reservasi | ✅ | ❌ |
| Melihat riwayat reservasi pribadi | ❌ | ✅ |
| Memperbarui status reservasi | ✅ | ❌ |
| Membatalkan reservasi pribadi | ❌ | ✅ |
| Mencari reservasi sesuai hak akses | ✅ | ✅ |
| Mengelola akun pelanggan | ✅ | ❌ |
| Mengunduh dan membaca e-tiket pribadi | ❌ | ✅ |

Setiap akun yang melakukan registrasi melalui aplikasi memperoleh peran `pelanggan` secara default.

Hak akses administratif dibatasi untuk pengguna yang memiliki peran `admin`.

---

## 6. Arsitektur Sistem

BeauTime menggunakan arsitektur *client-server* dengan aplikasi Android sebagai client dan REST API PHP sebagai server.

Aplikasi Android menerapkan arsitektur MVVM (*Model-View-ViewModel*) untuk memisahkan antarmuka pengguna, pengelolaan state, dan akses data.

```mermaid
flowchart TD
    A[Android Jetpack Compose]
    B[ViewModel]
    C[Repository]
    D[Retrofit dan OkHttp]
    E[PHP REST API]
    F[Middleware JWT dan Role]
    G[MySQL Database]
    H[Local File Storage]
    I[E-Tiket PDF]

    A <--> B
    B <--> C
    C <--> D
    D <-->|HTTP dan JSON| E
    E <--> F
    E <--> G
    C <--> H
    H <--> I
```

### Alur Komunikasi Sistem

1. Pengguna melakukan interaksi melalui aplikasi Android.
2. ViewModel mengelola data dan permintaan pengguna.
3. Repository meneruskan permintaan melalui Retrofit dan OkHttp.
4. Backend PHP menerima permintaan REST API.
5. Middleware memeriksa autentikasi dan hak akses pada endpoint terproteksi.
6. Backend melakukan validasi dan pengolahan data melalui MySQL.
7. Server mengembalikan respons dalam format JSON.
8. Aplikasi Android memperbarui tampilan berdasarkan respons yang diterima.
9. Aplikasi Android dapat menyimpan data reservasi sebagai e-tiket PDF pada perangkat.

---

## 7. Struktur Folder Backend

Struktur berikut menggambarkan susunan berkas pada lingkungan pengembangan backend BeauTime. Sebagian modul masih berada dalam tahap pengembangan lokal.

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

### Penjelasan Struktur Folder

| Folder | Fungsi |
|---|---|
| `api/auth/` | Autentikasi dan pengelolaan sesi pengguna |
| `api/layanan/` | Pengelolaan katalog layanan perawatan |
| `api/jadwal/` | Pengelolaan jadwal operasional |
| `api/booking/` | Pengelolaan reservasi dan antrean |
| `api/user/` | Pengelolaan akun dan profil pengguna |
| `config/` | Konfigurasi koneksi database dan JWT |
| `database/` | Skema database dan data awal |
| `helpers/` | Fungsi pendukung yang digunakan oleh endpoint |
| `middleware/` | Pemeriksaan autentikasi dan otorisasi pengguna |
| `tests/` | Berkas pendukung pengujian backend |

---

## 8. Struktur Basis Data

Nama basis data yang digunakan adalah `beautime_db`.

Basis data BeauTime terdiri atas empat entitas utama yang saling berelasi menggunakan Primary Key (PK) dan Foreign Key (FK).

### 8.1 Entitas Basis Data

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | `user` | Menyimpan informasi akun Admin dan Pelanggan |
| 2 | `layanan_treatment` | Menyimpan katalog layanan perawatan salon |
| 3 | `jadwal_tersedia` | Menyimpan slot jadwal dan status ketersediaan |
| 4 | `booking_reservasi` | Menyimpan transaksi reservasi dan nomor antrean |

### 8.2 Struktur Atribut

| Tabel | Primary Key | Atribut |
|---|---|---|
| `user` | `id_user` | `nama`, `email`, `password_hash`, `no_hp`, `role`, `refresh_token` |
| `layanan_treatment` | `id_layanan` | `nama_layanan`, `deskripsi`, `harga`, `durasi_menit` |
| `jadwal_tersedia` | `id_jadwal` | `tanggal`, `jam_mulai`, `jam_selesai`, `status_tersedia` |
| `booking_reservasi` | `id_booking` | `id_user`, `id_layanan`, `id_jadwal`, `nomor_antrean`, `status_booking`, `created_at` |

### 8.3 Entity Relationship Diagram (ERD)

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

### 8.4 Relasi Antartabel

- Satu pengguna dapat memiliki beberapa riwayat reservasi.
- Satu layanan perawatan dapat digunakan dalam beberapa reservasi.
- Satu jadwal dapat memiliki beberapa riwayat reservasi akibat pembatalan dan pemesanan ulang.
- Setiap reservasi terhubung dengan satu pengguna, satu layanan, dan satu jadwal.
- Setiap reservasi memiliki nomor antrean unik.
- Satu slot jadwal hanya dapat digunakan oleh satu reservasi yang belum dibatalkan.

### 8.5 Data Awal Layanan Perawatan

Data awal layanan tersedia pada file `database/seed.sql`.

| No. | Nama Layanan | Harga | Durasi |
|---|---|---:|---:|
| 1 | Hair Spa | Rp85.000 | 60 menit |
| 2 | Facial Treatment | Rp100.000 | 60 menit |
| 3 | Creambath | Rp65.000 | 45 menit |
| 4 | Nail Art | Rp75.000 | 60 menit |
| 5 | Haircut | Rp50.000 | 30 menit |
| 6 | Hair Coloring | Rp200.000 | 120 menit |

---

## 9. Daftar Endpoint REST API

Daftar berikut mencakup endpoint yang telah dikembangkan maupun yang masih berada dalam tahap implementasi lokal. Status pengembangan setiap modul dapat dilihat pada bagian Status Implementasi Backend.

### 9.1 Health Check

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/health.php` | Memeriksa kondisi server dan koneksi database |

### 9.2 Autentikasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/auth/register.php` | Registrasi akun pelanggan |
| POST | `/api/auth/login.php` | Login Admin dan Pelanggan |
| POST | `/api/auth/refresh.php` | Memperbarui access token dan refresh token |
| POST | `/api/auth/logout.php` | Mengakhiri sesi pembaruan token |
| GET | `/api/auth/me.php` | Mengambil profil pengguna aktif |

### 9.3 Layanan Perawatan

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/layanan/create.php` | Menambahkan layanan |
| GET | `/api/layanan/read.php` | Menampilkan daftar layanan |
| GET | `/api/layanan/detail.php` | Menampilkan detail layanan |
| PUT | `/api/layanan/update.php` | Memperbarui layanan |
| DELETE | `/api/layanan/delete.php` | Menghapus layanan |
| GET | `/api/layanan/search.php` | Mencari layanan |

### 9.4 Jadwal Operasional

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/jadwal/create.php` | Menambahkan jadwal |
| GET | `/api/jadwal/read.php` | Menampilkan daftar jadwal |
| GET | `/api/jadwal/detail.php` | Menampilkan detail jadwal |
| PUT | `/api/jadwal/update.php` | Memperbarui jadwal dan ketersediaan |
| DELETE | `/api/jadwal/delete.php` | Menghapus jadwal yang memenuhi ketentuan |
| GET | `/api/jadwal/search.php` | Mencari jadwal berdasarkan tanggal |

### 9.5 Booking dan Antrean Reservasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/booking/create.php` | Membuat reservasi |
| GET | `/api/booking/read.php` | Menampilkan daftar reservasi sesuai peran |
| GET | `/api/booking/detail.php` | Menampilkan detail reservasi |
| PUT | `/api/booking/update.php` | Memperbarui status reservasi |
| DELETE | `/api/booking/delete.php` | Membatalkan reservasi |
| GET | `/api/booking/search.php` | Mencari data reservasi |

### 9.6 Pengguna

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/user/create.php` | Menambahkan pelanggan |
| GET | `/api/user/read.php` | Menampilkan daftar pelanggan |
| GET | `/api/user/detail.php` | Menampilkan detail pengguna |
| PUT | `/api/user/update.php` | Memperbarui profil |
| DELETE | `/api/user/delete.php` | Menghapus pelanggan |
| GET | `/api/user/search.php` | Mencari pelanggan |
| PUT | `/api/user/change_password.php` | Mengubah kata sandi |

### 9.7 Rekap Endpoint

| Modul | Jumlah Endpoint |
|---|---:|
| Health Check | 1 |
| Autentikasi | 5 |
| Layanan Perawatan | 6 |
| Jadwal Operasional | 6 |
| Booking dan Antrean | 6 |
| Pengguna | 7 |
| **Total Endpoint** | **31** |

---

## 10. Alur Autentikasi JWT

BeauTime menggunakan JSON Web Token (JWT) dengan algoritma HS256 yang diimplementasikan menggunakan PHP Native.

Sistem menggunakan dua jenis token untuk mengelola sesi pengguna.

| Jenis Token | Fungsi |
|---|---|
| Access Token | Memverifikasi identitas pengguna pada endpoint terproteksi |
| Refresh Token | Memperoleh pasangan token baru ketika access token kedaluwarsa |

### 10.1 Proses Autentikasi

```mermaid
flowchart TD
    A[Pengguna melakukan login]
    B[Validasi email dan kata sandi]
    C{Kredensial valid}
    D[Login gagal]
    E[Pembuatan Access Token dan Refresh Token]
    F[Penyimpanan hash Refresh Token]
    G[Pengiriman token dan profil pengguna]
    H[Akses fitur sesuai peran]
    I{Access Token kedaluwarsa}
    J[Permintaan Refresh Token]
    K{Refresh Token valid}
    L[Pembuatan pasangan token baru]
    M[Login ulang]

    A --> B
    B --> C
    C -->|Tidak| D
    C -->|Ya| E
    E --> F
    F --> G
    G --> H
    H --> I
    I -->|Tidak| H
    I -->|Ya| J
    J --> K
    K -->|Ya| L
    L --> F
    K -->|Tidak| M
```

### 10.2 Authorization Header

Endpoint terproteksi memerlukan access token yang dikirimkan melalui HTTP header.

```http
Authorization: Bearer <access_token>
Content-Type: application/json
```

### 10.3 Refresh Token Rotation

1. Aplikasi mengirimkan refresh token aktif kepada server.
2. Server memverifikasi tanda tangan, jenis token, dan masa berlaku JWT.
3. Server mencocokkan hash refresh token dengan data pengguna pada database.
4. Server menghasilkan access token dan refresh token baru.
5. Server memperbarui hash refresh token pada database.
6. Refresh token lama tidak dapat digunakan kembali.

### 10.4 Logout

1. Pengguna memilih menu logout.
2. Aplikasi mengirimkan refresh token aktif kepada server.
3. Server memverifikasi refresh token.
4. Server menghapus hash refresh token yang sesuai dari database.
5. Aplikasi menghapus token dari penyimpanan lokal.
6. Pengguna diarahkan kembali ke halaman login.

Access token yang telah diterbitkan tetap mengikuti masa berlaku JWT. Penghapusan refresh token mencegah pembaruan sesi menggunakan token tersebut.

---

## 11. Alur Status Reservasi

```mermaid
flowchart TD
    A[Pelanggan memilih layanan]
    B[Memilih tanggal dan jam]
    C{Jadwal tersedia dan durasi sesuai}
    D[Pilih jadwal lain]
    E[Konfirmasi reservasi]
    F[Menunggu]
    G[Diproses]
    H[Selesai]
    I[Dibatalkan]
    J[Slot tersedia kembali]

    A --> B
    B --> C
    C -->|Tidak| D
    D --> B
    C -->|Ya| E
    E --> F
    F -->|Admin memulai layanan| G
    G -->|Admin menyelesaikan layanan| H
    F -->|Pelanggan membatalkan sebelum jadwal| I
    I --> J
```

### 11.1 Status Reservasi

| Status | Keterangan |
|---|---|
| `Menunggu` | Reservasi berhasil dibuat dan menunggu pelayanan |
| `Diproses` | Pelanggan sedang menerima layanan perawatan |
| `Selesai` | Layanan perawatan telah selesai |
| `Dibatalkan` | Reservasi dibatalkan sesuai ketentuan |

### 11.2 Ketentuan Reservasi

- Pelanggan harus melakukan login sebelum membuat reservasi.
- Pel

````markdown
# BeauTime — Backend REST API

## Aplikasi Booking dan Antrean Salon Kecantikan

**BeauTime** merupakan aplikasi mobile berbasis Android yang dirancang untuk membantu UMKM salon kecantikan dalam mengelola layanan perawatan, jadwal operasional, reservasi, dan antrean pelanggan secara digital.

Aplikasi ini memiliki dua peran pengguna, yaitu **Admin (Stylist)** dan **Pelanggan**. Admin bertanggung jawab mengelola katalog layanan perawatan, mengatur ketersediaan jadwal operasional, serta memantau dan memperbarui status reservasi pelanggan. Pelanggan dapat mencari layanan perawatan, memilih jadwal yang tersedia, melakukan reservasi, melihat riwayat antrean, membatalkan reservasi, serta menyimpan dan membaca e-tiket dalam format PDF secara offline melalui aplikasi Android.

Repositori ini berisi implementasi backend REST API BeauTime menggunakan **PHP Native** dan **MySQL** dengan autentikasi berbasis **JSON Web Token (JWT)**.

Backend bertanggung jawab dalam pengelolaan data, autentikasi pengguna, otorisasi berdasarkan peran, validasi masukan, pengelolaan transaksi reservasi, serta pencegahan pemesanan ganda (*double booking*).

Proses pembayaran layanan perawatan dilakukan secara langsung di lokasi salon (*on-site*).

---

## 1. Identitas Mahasiswa

| Informasi | Keterangan |
|---|---|
| Nama | Rara Andini Batrisyia |
| NIM | 20240140152 |
| Kelas | E |
| Mata Kuliah | Pengembangan Aplikasi Mobile (PAM) |
| Tahun | 2026 |
| Nama Proyek | BeauTime |
| Topik Proyek | UMKM |
| Jenis Proyek | Backend REST API |
| Dokumen Acuan | SRS BeauTime Versi 0.1 |

---

## 2. Repositori Proyek

Pengembangan BeauTime menggunakan dua repositori terpisah untuk pengelolaan aplikasi Android dan layanan backend REST API.

| Repositori | Tautan |
|---|---|
| Backend REST API | [0152_API_BeauTime](https://github.com/Raraandini/0152_API_BeauTime) |
| Mobile Android | [0152_BeauTime](https://github.com/Raraandini/0152_BeauTime) |
| Riwayat Commit Backend | [Riwayat Pengembangan API](https://github.com/Raraandini/0152_API_BeauTime/commits/main/) |

---

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native 8.2 | Pengembangan backend REST API |
| MySQL | Penyimpanan data relasional |
| InnoDB | Pengelolaan transaksi dan relasi basis data |
| PDO | Koneksi dan pengolahan basis data |
| REST API | Komunikasi antara aplikasi Android dan server |
| JSON | Format pertukaran data |
| JWT HS256 | Autentikasi pengguna berbasis token |
| Bearer Token | Akses terhadap endpoint terproteksi |
| Refresh Token Rotation | Pembaruan sesi pengguna |
| Password Hashing | Perlindungan kata sandi pengguna |
| XAMPP | Lingkungan pengembangan lokal |
| phpMyAdmin | Pengelolaan basis data |
| Postman | Pengujian REST API |
| Visual Studio Code | Editor kode |
| Git dan GitHub | Pengelolaan versi dan dokumentasi proyek |

### Teknologi Integrasi Mobile

| Teknologi | Kegunaan |
|---|---|
| Kotlin | Bahasa pemrograman aplikasi Android |
| Jetpack Compose | Pengembangan antarmuka aplikasi |
| Material Design 3 | Komponen dan desain antarmuka |
| MVVM | Pemisahan tampilan, pengelolaan state, dan akses data |
| Navigation Compose | Navigasi antarlayar |
| Retrofit | Komunikasi dengan REST API |
| OkHttp | Pengelolaan permintaan HTTP |
| Gson | Konversi data JSON |
| DataStore | Penyimpanan sesi pengguna |
| Kotlin Coroutines | Pemrosesan data secara asinkron |
| Local File Storage | Penyimpanan dan pembacaan e-tiket PDF |

---

## 4. Fitur Utama

Pengembangan fitur BeauTime mengacu pada Software Requirement Specification (SRS) BeauTime versi 0.1 tanggal 21 November 2026.

### 4.1 Autentikasi dan Otorisasi Pengguna

**Referensi SRS:** FR-AUTH-001 sampai FR-AUTH-006.

- Registrasi akun pelanggan.
- Login pengguna berdasarkan email dan kata sandi.
- Pembuatan JWT Access Token.
- Pembuatan JWT Refresh Token.
- Pembaruan sesi melalui Refresh Token Rotation.
- Logout pengguna.
- Penyimpanan hash kata sandi.
- Validasi data pengguna.
- Pemeriksaan autentikasi melalui middleware.
- Pembatasan hak akses berdasarkan peran pengguna.
- Pengambilan informasi profil pengguna aktif.
- Penanganan kesalahan autentikasi.

Pengguna yang melakukan registrasi melalui aplikasi secara default memiliki peran `pelanggan`. Hak akses `admin` diberikan melalui pengelolaan akun yang berwenang.

### 4.2 Manajemen Layanan Perawatan

**Referensi SRS:** FR-LAY-001 sampai FR-LAY-006.

Fitur ini digunakan untuk mengelola katalog layanan perawatan salon melalui operasi CRUDS (*Create, Read, Update, Delete, Search*).

| Operasi | Deskripsi |
|---|---|
| Create | Menambahkan layanan perawatan |
| Read | Menampilkan daftar dan detail layanan |
| Update | Mengubah informasi layanan |
| Delete | Menghapus layanan perawatan |
| Search | Mencari layanan berdasarkan nama |

Informasi layanan meliputi nama layanan, deskripsi, harga, dan durasi perawatan dalam satuan menit.

Sistem memvalidasi kelengkapan data serta memastikan harga dan durasi layanan bernilai lebih dari nol.

### 4.3 Manajemen Jadwal Operasional

**Referensi SRS:** FR-JDW-001 sampai FR-JDW-006.

Fitur ini digunakan untuk mengelola ketersediaan slot waktu operasional salon.

| Operasi | Deskripsi |
|---|---|
| Create | Menambahkan slot jadwal operasional |
| Read | Menampilkan daftar dan detail jadwal |
| Update | Mengubah tanggal, jam, dan status ketersediaan |
| Delete | Menghapus atau menutup slot jadwal |
| Search | Mencari jadwal berdasarkan tanggal |

Ketentuan pengelolaan jadwal meliputi beberapa hal berikut.

- Jam selesai harus lebih besar daripada jam mulai.
- Jadwal operasional tidak boleh bertabrakan.
- Pelanggan dapat mencari slot berdasarkan tanggal.
- Slot yang sudah dipesan tidak dapat digunakan untuk reservasi lain pada waktu yang sama.
- Slot dengan riwayat reservasi dipertahankan untuk menjaga konsistensi data.
- Durasi slot harus mencukupi durasi layanan yang dipilih.

### 4.4 Manajemen Booking dan Antrean

**Referensi SRS:** FR-BKG-001 sampai FR-BKG-006.

Fitur ini merupakan proses utama aplikasi BeauTime yang menghubungkan pengguna, layanan perawatan, dan jadwal operasional dalam satu transaksi reservasi.

| Operasi | Deskripsi |
|---|---|
| Create | Membuat reservasi layanan perawatan |
| Read | Menampilkan daftar dan riwayat reservasi |
| Update | Memperbarui status reservasi |
| Delete | Membatalkan reservasi |
| Search | Mencari data reservasi |

Fitur pendukung reservasi meliputi beberapa hal berikut.

- Pembuatan nomor antrean unik.
- Validasi ketersediaan jadwal.
- Validasi durasi layanan.
- Pencegahan pemesanan ganda (*double booking*).
- Pengelolaan transaksi basis data.
- Pencarian reservasi berdasarkan nama pelanggan atau nomor antrean.
- Pembatasan akses terhadap riwayat reservasi pribadi.
- Pengembalian ketersediaan slot setelah pembatalan yang memenuhi ketentuan.

### 4.5 Pengelolaan E-Tiket Reservasi

**Referensi SRS:** FR-FILE-001 sampai FR-FILE-003.

Backend menyediakan data reservasi yang diperlukan aplikasi Android untuk menghasilkan e-tiket dalam format `.pdf`.

Informasi e-tiket meliputi beberapa data berikut.

- Nomor antrean.
- Nama pelanggan.
- Nama layanan perawatan.
- Tanggal reservasi.
- Jam kedatangan.
- Status reservasi.

Proses pembuatan, penyimpanan, dan pembacaan berkas PDF dilakukan pada sisi aplikasi Android menggunakan penyimpanan internal perangkat.

Pelanggan dapat membaca kembali e-tiket yang sudah tersimpan tanpa koneksi internet.

### 4.6 Manajemen Akun Pengguna

Modul tambahan ini mendukung pengelolaan akun pengguna dan informasi profil.

- Menambahkan akun pelanggan.
- Menampilkan daftar pelanggan.
- Menampilkan detail pengguna.
- Memperbarui profil pribadi.
- Menghapus akun pelanggan yang tidak memiliki riwayat reservasi.
- Mencari akun pelanggan.
- Mengubah kata sandi.
- Memvalidasi informasi akun.

---

## 5. Hak Akses Pengguna

BeauTime memiliki dua peran pengguna, yaitu `admin` dan `pelanggan`.

Pembatasan hak akses diterapkan pada sisi backend melalui middleware serta pada sisi aplikasi Android melalui tampilan antarmuka berdasarkan peran pengguna (*Role-based UI*).

| Fitur | Admin (Stylist) | Pelanggan |
|---|:---:|:---:|
| Registrasi melalui aplikasi | ❌ | ✅ |
| Login | ✅ | ✅ |
| Logout | ✅ | ✅ |
| Memperbarui sesi pengguna | ✅ | ✅ |
| Melihat profil sendiri | ✅ | ✅ |
| Mengubah profil sendiri | ✅ | ✅ |
| Mengubah kata sandi sendiri | ✅ | ✅ |
| Melihat katalog layanan | ✅ | ✅ |
| Melihat detail layanan | ✅ | ✅ |
| Menambahkan layanan | ✅ | ❌ |
| Mengubah layanan | ✅ | ❌ |
| Menghapus layanan | ✅ | ❌ |
| Mencari layanan | ✅ | ✅ |
| Melihat jadwal | ✅ | ✅ |
| Menambahkan jadwal | ✅ | ❌ |
| Mengubah jadwal | ✅ | ❌ |
| Menghapus atau menutup jadwal | ✅ | ❌ |
| Mencari jadwal berdasarkan tanggal | ✅ | ✅ |
| Membuat reservasi | ❌ | ✅ |
| Melihat seluruh reservasi | ✅ | ❌ |
| Melihat riwayat reservasi pribadi | ❌ | ✅ |
| Memperbarui status reservasi | ✅ | ❌ |
| Membatalkan reservasi pribadi | ❌ | ✅ |
| Mencari reservasi sesuai hak akses | ✅ | ✅ |
| Menyimpan dan membaca e-tiket pribadi | ❌ | ✅ |
| Mengelola akun pelanggan | ✅ | ❌ |

---

## 6. Arsitektur Sistem

BeauTime menggunakan arsitektur *client-server* dengan aplikasi Android sebagai sisi klien dan REST API PHP sebagai sisi server.

Aplikasi Android menerapkan arsitektur MVVM (*Model-View-ViewModel*) untuk memisahkan komponen tampilan, pengelolaan state, dan akses data.

### Diagram Arsitektur Sistem

```mermaid
flowchart TD
    A[Android Jetpack Compose]
    B[ViewModel]
    C[Repository]
    D[Retrofit dan OkHttp]
    E[PHP REST API]
    F[Middleware JWT dan Role]
    G[Validasi dan Logika Bisnis]
    H[PDO]
    I[(MySQL)]
    J[Penyimpanan E-Tiket PDF]

    A <--> B
    B <--> C
    C <--> D
    D <-->|JSON| E
    E -->|Endpoint terproteksi| F
    F --> G
    E -->|Endpoint publik| G
    G <--> H
    H <--> I
    A <--> J
```

### Alur Komunikasi Sistem

1. Pengguna melakukan interaksi melalui aplikasi Android.
2. ViewModel menerima tindakan pengguna dan mengelola state antarmuka.
3. Repository mengelola permintaan data.
4. Retrofit dan OkHttp mengirimkan permintaan HTTP ke REST API.
5. Backend melakukan validasi autentikasi dan otorisasi sesuai kebutuhan endpoint.
6. Backend memproses data menggunakan PHP dan PDO.
7. MySQL menyimpan atau menyediakan data yang diperlukan.
8. Backend mengembalikan respons dalam format JSON.
9. Aplikasi Android memperbarui tampilan berdasarkan hasil respons.
10. Data reservasi dapat digunakan untuk menghasilkan e-tiket PDF pada perangkat Android.

---

## 7. Struktur Folder Backend

Berikut merupakan struktur pengembangan backend BeauTime pada lingkungan lokal.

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

### Keterangan Direktori

| Direktori | Fungsi |
|---|---|
| `api/auth/` | Mengelola autentikasi dan sesi pengguna |
| `api/layanan/` | Mengelola katalog layanan perawatan |
| `api/jadwal/` | Mengelola jadwal operasional |
| `api/booking/` | Mengelola reservasi dan antrean |
| `api/user/` | Mengelola data akun pengguna |
| `config/` | Menyimpan konfigurasi database dan JWT |
| `database/` | Menyimpan skema database dan data awal |
| `helpers/` | Menyimpan fungsi pendukung yang dapat digunakan kembali |
| `middleware/` | Memeriksa autentikasi dan hak akses pengguna |
| `tests/` | Menyimpan berkas pendukung pengujian |

Sebagian modul masih berada dalam tahap pengembangan lokal dan akan dimasukkan ke repositori secara bertahap sesuai progres implementasi dan pengujian.

---

## 8. Struktur Database

BeauTime menggunakan basis data relasional MySQL dengan empat entitas utama yang saling berhubungan.

### Konfigurasi Database

| Konfigurasi | Keterangan |
|---|---|
| Nama Database | `beautime_db` |
| DBMS | MySQL |
| Host Lokal | `127.0.0.1` |
| Port Lokal | `3308` |
| Storage Engine | InnoDB |
| Character Set | utf8mb4 |
| Collation | utf8mb4_unicode_ci |
| Koneksi | PDO |

### 8.1 Tabel User

Tabel `user` menyimpan informasi akun Admin dan Pelanggan.

| Field | Tipe Data | Keterangan |
|---|---|---|
| `id_user` | INT | Primary Key, Auto Increment |
| `nama` | VARCHAR(100) | Nama lengkap pengguna |
| `email` | VARCHAR(150) | Alamat email unik |
| `password_hash` | VARCHAR(255) | Hash kata sandi |
| `no_hp` | VARCHAR(20) | Nomor telepon |
| `role` | ENUM | admin atau pelanggan |
| `refresh_token` | TEXT | Hash refresh token aktif |

### 8.2 Tabel Layanan Treatment

Tabel `layanan_treatment` menyimpan katalog layanan perawatan salon.

| Field | Tipe Data | Keterangan |
|---|---|---|
| `id_layanan` | INT | Primary Key, Auto Increment |
| `nama_layanan` | VARCHAR(100) | Nama layanan perawatan |
| `deskripsi` | TEXT | Deskripsi layanan |
| `harga` | DECIMAL(12,2) | Harga layanan |
| `durasi_menit` | INT | Durasi perawatan dalam menit |

### 8.3 Tabel Jadwal Tersedia

Tabel `jadwal_tersedia` menyimpan slot jadwal operasional salon.

| Field | Tipe Data | Keterangan |
|---|---|---|
| `id_jadwal` | INT | Primary Key, Auto Increment |
| `tanggal` | DATE | Tanggal layanan |
| `jam_mulai` | TIME | Waktu mulai |
| `jam_selesai` | TIME | Waktu selesai |
| `status_tersedia` | BOOLEAN | Status ketersediaan slot |

### 8.4 Tabel Booking Reservasi

Tabel `booking_reservasi` menyimpan transaksi reservasi pelanggan dan informasi antrean.

| Field | Tipe Data | Keterangan |
|---|---|---|
| `id_booking` | INT | Primary Key, Auto Increment |
| `id_user` | INT | Foreign Key tabel user |
| `id_layanan` | INT | Foreign Key tabel layanan_treatment |
| `id_jadwal` | INT | Foreign Key tabel jadwal_tersedia |
| `nomor_antrean` | VARCHAR(30) | Nomor antrean unik |
| `status_booking` | ENUM | Status reservasi |
| `created_at` | TIMESTAMP | Waktu pembuatan reservasi |

### 8.5 Entity Relationship Diagram (ERD)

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

### 8.6 Relasi Antar Tabel

- Satu pengguna dapat memiliki banyak riwayat reservasi.
- Satu layanan perawatan dapat digunakan dalam banyak transaksi reservasi.
- Setiap reservasi terhubung dengan satu pengguna, satu layanan, dan satu jadwal.
- Satu jadwal dapat memiliki beberapa riwayat reservasi akibat pembatalan dan pemesanan ulang.
- Sistem membatasi penggunaan slot agar tidak terdapat dua reservasi aktif pada waktu yang sama.

### 8.7 Data Awal Layanan Perawatan

Data awal layanan tersedia pada berkas `database/seed.sql`.

| No. | Nama Layanan | Harga | Durasi |
|:---:|---|---:|---:|
| 1 | Hair Spa | Rp85.000 | 60 menit |
| 2 | Facial Treatment | Rp100.000 | 60 menit |
| 3 | Creambath | Rp65.000 | 45 menit |
| 4 | Nail Art | Rp75.000 | 60 menit |
| 5 | Haircut | Rp50.000 | 30 menit |
| 6 | Hair Coloring | Rp200.000 | 120 menit |

Admin dapat mengelola data layanan sesuai kebutuhan operasional salon.

---

## 9. Daftar Endpoint REST API

Daftar berikut mencakup endpoint autentikasi dan modul API yang sedang dikembangkan pada lingkungan lokal.

### Base URL

| Lingkungan | Base URL |
|---|---|
| Localhost | `http://127.0.0.1:8000/api/` |
| Android Emulator | `http://10.0.2.2:8000/api/` |

### 9.1 Health Check

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/health.php` | Memeriksa kondisi server dan database |

### 9.2 Autentikasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/auth/register.php` | Registrasi pelanggan |
| POST | `/api/auth/login.php` | Login pengguna |
| POST | `/api/auth/refresh.php` | Memperbarui access token dan refresh token |
| POST | `/api/auth/logout.php` | Mengakhiri sesi pengguna |
| GET | `/api/auth/me.php` | Mengambil profil pengguna aktif |

### 9.3 Layanan Perawatan

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/layanan/create.php` | Menambahkan layanan |
| GET | `/api/layanan/read.php` | Menampilkan daftar layanan |
| GET | `/api/layanan/detail.php` | Menampilkan detail layanan |
| PUT | `/api/layanan/update.php` | Mengubah layanan |
| DELETE | `/api/layanan/delete.php` | Menghapus layanan |
| GET | `/api/layanan/search.php` | Mencari layanan |

### 9.4 Jadwal Operasional

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/jadwal/create.php` | Menambahkan jadwal |
| GET | `/api/jadwal/read.php` | Menampilkan daftar jadwal |
| GET | `/api/jadwal/detail.php` | Menampilkan detail jadwal |
| PUT | `/api/jadwal/update.php` | Mengubah jadwal |
| DELETE | `/api/jadwal/delete.php` | Menghapus jadwal |
| GET | `/api/jadwal/search.php` | Mencari jadwal berdasarkan tanggal |

### 9.5 Booking dan Reservasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/booking/create.php` | Membuat reservasi |
| GET | `/api/booking/read.php` | Menampilkan daftar reservasi |
| GET | `/api/booking/detail.php` | Menampilkan detail reservasi |
| PUT | `/api/booking/update.php` | Memperbarui status reservasi |
| DELETE | `/api/booking/delete.php` | Membatalkan reservasi |
| GET | `/api/booking/search.php` | Mencari reservasi |

### 9.6 Pengguna

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/user/create.php` | Menambahkan pelanggan |
| GET | `/api/user/read.php` | Menampilkan daftar pelanggan |
| GET | `/api/user/detail.php` | Menampilkan detail pengguna |
| PUT | `/api/user/update.php` | Memperbarui profil pengguna |
| DELETE | `/api/user/delete.php` | Menghapus akun pelanggan |
| GET | `/api/user/search.php` | Mencari pelanggan |
| PUT | `/api/user/change_password.php` | Mengubah kata sandi |

### 9.7 Rekap Endpoint

| Modul | Jumlah Endpoint | Status Pengembangan |
|---|:---:|---|
| Health Check | 1 | Tersedia secara lokal |
| Autentikasi | 5 | Implementasi tercatat dalam commit |
| Layanan Perawatan | 6 | Tersedia secara lokal |
| Jadwal Operasional | 6 | Tersedia secara lokal |
| Booking dan Reservasi | 6 | Tersedia secara lokal |
| Pengguna | 7 | Tersedia secara lokal |
| **Total** | **31** | **Dalam pengembangan dan pengujian** |

---

## 10. Format Request dan Response API

Pertukaran data antara aplikasi Android dan backend menggunakan format JSON.

### 10.1 Request Header

```http
Content-Type: application/json
Accept: application/json
```

Untuk mengakses endpoint yang dilindungi menggunakan JWT, sertakan header berikut.

```http
Authorization: Bearer <access_token>
```

### 10.2 Contoh Request Login

**POST** `/api/auth/login.php`

```json
{
    "email": "pelanggan@example.com",
    "password": "<kata_sandi>"
}
```

### 10.3 Contoh Response Login Berhasil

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

### 10.4 Contoh Response Gagal

```json
{
    "success": false,
    "message": "Email atau password salah",
    "data": null
}
```

### 10.5 Contoh Request Pembuatan Reservasi

**POST** `/api/booking/create.php`

```json
{
    "id_layanan": 1,
    "id_jadwal": 3
}
```

Identitas pelanggan diperoleh dari access token yang telah diverifikasi oleh middleware autentikasi.

### 10.6 HTTP Status Code

| Status Code | Keterangan |
|---|---|
| 200 OK | Permintaan berhasil |
| 201 Created | Data berhasil dibuat |
| 400 Bad Request | Data masukan tidak valid |
| 401 Unauthorized | Autentikasi gagal atau token tidak valid |
| 403 Forbidden | Pengguna tidak memiliki hak akses |
| 404 Not Found | Data tidak ditemukan |
| 405 Method Not Allowed | HTTP method tidak diizinkan |
| 409 Conflict | Terjadi konflik data |
| 500 Internal Server Error | Terjadi kesalahan pada server |
| 503 Service Unavailable | Layanan sementara tidak tersedia |

---

## 11. Alur Status Reservasi

BeauTime menggunakan empat status reservasi untuk mengelola proses antrean pelanggan.

| Status | Keterangan |
|---|---|
| `Menunggu` | Reservasi berhasil dibuat dan menunggu pelayanan |
| `Diproses` | Pelanggan sedang menerima layanan perawatan |
| `Selesai` | Layanan perawatan telah selesai |
| `Dibatalkan` | Reservasi dibatalkan oleh pelanggan |

### Diagram Alur Reservasi

```mermaid
flowchart TD
    A[Pelanggan memilih layanan]
    B[Pelanggan memilih jadwal]
    C{Slot tersedia dan durasi sesuai?}
    D[Reservasi berhasil dibuat]
    E[Menunggu]
    F[Diproses]
    G[Selesai]
    H[Dibatalkan]
    I[Pilih jadwal lain]

    A --> B
    B --> C

    C -->|Ya| D
    C -->|Tidak| I

    I --> B
    D --> E

    E -->|Admin memulai layanan| F
    F -->|Admin menyelesaikan layanan| G

    E -->|Pelanggan membatalkan sebelum jadwal| H
```

### Ketentuan Reservasi

1. Pelanggan harus melakukan login sebelum membuat reservasi.
2. Pelanggan memilih satu layanan perawatan dan satu slot jadwal yang tersedia.
3. Durasi slot jadwal harus mencukupi durasi layanan.
4. Server melakukan validasi ulang terhadap ketersediaan jadwal sebelum menyimpan transaksi.
5. Setiap reservasi yang berhasil mendapatkan nomor antrean unik.
6. Status awal reservasi adalah `Menunggu`.
7. Admin memperbarui status reservasi secara bertahap menjadi `Diproses` dan `Selesai`.
8. Pelanggan hanya dapat membatalkan reservasi miliknya sendiri yang masih berstatus `Menunggu` sebelum jadwal dimulai.
9. Reservasi yang dibatalkan tetap tersimpan sebagai riwayat dengan status `Dibatalkan`.
10. Slot yang memenuhi ketentuan dapat tersedia kembali setelah pembatalan.
11. Pembayaran layanan dilakukan secara langsung di salon.

### Contoh Nomor Antrean

```text
BT-20261223-001
BT-20261223-002
BT-20261223-003
```

Nomor antrean menggunakan pola `BT-YYYYMMDD-XXX` dengan tanggal layanan dan nomor urut harian.

---

## 12. Cara Instalasi Backend

### 12.1 Persiapan Lingkungan Pengembangan

Perangkat pengembangan menggunakan perangkat lunak berikut.

- PHP 8.2.
- MySQL dengan dukungan InnoDB.
- XAMPP.
- Git.
- Visual Studio Code.
- Postman untuk pengujian API apabila diperlukan.

Ekstensi PHP yang digunakan meliputi beberapa ekstensi berikut.

- `pdo_mysql`
- `mbstring`
- `openssl`

### 12.2 Clone Repositori

Jalankan perintah berikut melalui terminal.

```bash
git clone https://github.com/Raraandini/0152_API_BeauTime.git
```

Masuk ke direktori proyek.

```powershell
Set-Location "0152_API_BeauTime"
```

### 12.3 Konfigurasi Database

1. Buka XAMPP Control Panel.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin melalui browser.

```text
http://localhost/phpmyadmin
```

4. Impor berkas SQL secara berurutan.

   - `database/beautime.sql`
   - `database/seed.sql`

5. Pastikan database `beautime_db` dan keempat tabel utama berhasil dibuat.

Jalankan `seed.sql` satu kali pada database baru untuk menghindari duplikasi data awal layanan.

### 12.4 Konfigurasi Koneksi Database Lokal

Salin berkas konfigurasi contoh melalui PowerShell apabila konfigurasi lokal belum tersedia.

```powershell
Copy-Item config/database.example.php config/database.local.php
```

Sesuaikan isi `config/database.local.php` dengan konfigurasi MySQL pada perangkat.

```php
<?php

return [
    'host' => '127.0.0.1',
    'port' => '3308',
    'dbname' => 'beautime_db',
    'username' => 'YOUR_USERNAME',
    'password' => 'YOUR_PASSWORD'
];
```

### 12.5 Konfigurasi JWT

Salin berkas konfigurasi JWT apabila konfigurasi lokal belum tersedia.

```powershell
Copy-Item config/jwt.example.php config/jwt.local.php
```

Buat secret key menggunakan PHP.

```powershell
& "C:\xampp\php\php.exe" -r "echo bin2hex(random_bytes(32));"
```

Masukkan secret key yang dihasilkan ke dalam konfigurasi `secret` pada berkas `config/jwt.local.php`.

Pertahankan konfigurasi `access_expiry` dan `refresh_expiry` sesuai kebutuhan aplikasi.

### 12.6 Menjalankan Server PHP

Jalankan perintah berikut melalui PowerShell dari direktori utama proyek.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000
```

Server pengembangan lokal dapat diakses melalui alamat berikut.

```text
http://127.0.0.1:8000
```

### 12.7 Pemeriksaan Server

Setelah modul Health Check tersedia pada salinan proyek, server dapat diperiksa melalui endpoint berikut.

```text
http://127.0.0.1:8000/api/health.php
```

### 12.8 Integrasi dengan Android Emulator

Aplikasi Android menggunakan alamat server lokal berikut saat dijalankan melalui Android Emulator.

```text
http://10.0.2.2:8000/api/
```

Pastikan server PHP dan MySQL aktif serta aplikasi Android memiliki izin akses internet.

Penggunaan HTTP lokal dibatasi untuk lingkungan pengembangan. Komunikasi pada lingkungan produksi menggunakan HTTPS.

---

## 13. Mekanisme Keamanan

### 13.1 Autentikasi JWT

BeauTime menggunakan JSON Web Token (JWT) dengan algoritma HS256 yang diimplementasikan melalui fungsi bawaan PHP Native.

Sistem menggunakan dua jenis token.

| Jenis Token | Fungsi |
|---|---|
| Access Token | Memverifikasi identitas pengguna ketika mengakses endpoint terproteksi |
| Refresh Token | Memperbarui sesi pengguna ketika access token kedaluwarsa |

### 13.2 Refresh Token Rotation

Mekanisme pembaruan sesi dilakukan melalui tahapan berikut.

1. Pengguna melakukan login.
2. Server menerbitkan access token dan refresh token.
3. Server menyimpan hash refresh token ke dalam database.
4. Aplikasi mengirimkan refresh token ketika membutuhkan pembaruan sesi.
5. Server memverifikasi token dan mencocokkannya dengan hash yang tersimpan.
6. Server menghasilkan pasangan token baru.
7. Server mengganti hash refresh token lama dengan hash refresh token baru.
8. Refresh token lama tidak dapat digunakan kembali.

Saat logout, server menghapus hash refresh token aktif yang sesuai dari database. Aplikasi Android bertanggung jawab menghapus token sesi dari penyimpanan lokal perangkat.

### 13.3 Perlindungan Data dan Hak Akses

Mekanisme keamanan yang digunakan dalam pengembangan backend meliputi beberapa hal berikut.

- JWT menggunakan algoritma HS256.
- Password hashing menggunakan `password_hash()`.
- Verifikasi kata sandi menggunakan `password_verify()`.
- Penyimpanan hash refresh token menggunakan SHA-256.
- PDO Prepared Statements.
- Middleware autentikasi JWT.
- Otorisasi berdasarkan peran pengguna.
- Validasi masukan pada sisi server.
- Pemeriksaan kepemilikan data reservasi.
- Transaksi database untuk pengelolaan reservasi.
- Penguncian data untuk mencegah pemesanan ganda.
- Pemisahan konfigurasi privat dari kode sumber.

### 13.4 Konfigurasi Privat

Berkas berikut digunakan pada lingkungan pengembangan lokal dan dikecualikan dari repositori GitHub melalui `.gitignore`.

```text
config/database.local.php
config/jwt.local.php
```

Repositori menyediakan berkas konfigurasi contoh berikut.

```text
config/database.example.php
config/jwt.example.php
```

---

## 14. Status Implementasi Backend

**Pembaruan terakhir — 23 Desember 2026**

### 14.1 Implementasi yang Sudah Tercatat dalam Commit

- [x] Inisialisasi repositori backend.
- [x] Perancangan database MySQL.
- [x] Pembuatan empat entitas database yang saling berelasi.
- [x] Pembuatan data awal layanan perawatan.
- [x] Konfigurasi koneksi database menggunakan PDO.
- [x] Pembuatan helper respons JSON.
- [x] Pembuatan helper JWT.
- [x] Implementasi registrasi pelanggan.
- [x] Implementasi login pengguna.
- [x] Implementasi Access Token dan Refresh Token.
- [x] Implementasi Refresh Token Rotation.
- [x] Implementasi middleware autentikasi JWT.
- [x] Implementasi middleware otorisasi berdasarkan peran.
- [x] Implementasi helper validasi data pengguna.
- [x] Penyempurnaan proses registrasi pelanggan.
- [x] Implementasi logout pengguna.
- [x] Implementasi endpoint profil pengguna aktif.

### 14.2 Implementasi Lokal yang Menunggu Commit dan Verifikasi

- [ ] Health Check API.
- [ ] CRUDS layanan perawatan.
- [ ] CRUDS jadwal operasional.
- [ ] CRUDS booking dan antrean.
- [ ] CRUDS pengelolaan akun pengguna.
- [ ] Pembaruan profil pengguna.
- [ ] Perubahan kata sandi.
- [ ] Helper pengelolaan jadwal.
- [ ] Helper pengelolaan reservasi.
- [ ] Mekanisme pencegahan double booking.

### 14.3 Pengujian dan Integrasi

- [ ] Pengujian seluruh endpoint REST API.
- [ ] Pengujian hak akses Admin dan Pelanggan.
- [ ] Pengujian validasi data pengguna.
- [ ] Pengujian kepemilikan data reservasi.
- [ ] Pengujian pemesanan secara bersamaan.
- [ ] Pengujian pembatalan reservasi.
- [ ] Pengujian performa REST API.
- [ ] Verifikasi integrasi backend dengan aplikasi Android.
- [ ] Pengujian end-to-end.
- [ ] Finalisasi dokumentasi proyek.

Status implementasi dan hasil pengujian dicatat secara terpisah agar perkembangan kode, proses integrasi, serta hasil pengujian dapat dipantau secara bertahap.

---

## 15. Status Pengujian API

### 15.1 Pengujian Autentikasi

Berikut merupakan hasil pengujian awal yang telah dicatat selama pengembangan backend.

| No. | Skenario Pengujian | Hasil | Status |
|:---:|---|---|---|
| 1 | Registrasi pelanggan | 201 Created | ✅ Berhasil |
| 2 | Login pelanggan | 200 OK | ✅ Berhasil |
| 3 | Login menggunakan kata sandi salah | 401 Unauthorized | ✅ Berhasil |
| 4 | Refresh token valid | 200 OK | ✅ Berhasil |
| 5 | Penggunaan kembali refresh token lama | 401 Unauthorized | ✅ Berhasil |
| 6 | Refresh token tidak valid | 401 Unauthorized | ✅ Berhasil |
| 7 | Refresh token kosong | 400 Bad Request | ✅ Berhasil |

### 15.2 Pemeriksaan Sintaks PHP

| Berkas | Hasil |
|---|---|
| `helpers/jwt.php` | ✅ Tidak ditemukan kesalahan sintaks |
| `helpers/validation.php` | ✅ Tidak ditemukan kesalahan sintaks |
| `api/user/update.php` | ✅ Tidak ditemukan kesalahan sintaks |
| `api/user/change_password.php` | ✅ Tidak ditemukan kesalahan sintaks |

### 15.3 Rencana Pengujian Lanjutan

| Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|
| Login admin | Pengguna memperoleh akses sesuai peran admin | ⏳ Menunggu pengujian |
| Logout | Refresh token aktif tidak dapat digunakan kembali | ⏳ Menunggu pengujian |
| Profil pengguna aktif | Data profil sesuai pemilik access token | ⏳ Menunggu pengujian |
| Middleware JWT | Permintaan tanpa token valid ditolak | ⏳ Menunggu pengujian |
| Middleware role | Pengguna tanpa hak akses memperoleh respons 403 | ⏳ Menunggu pengujian |
| Validasi pengguna | Data masukan yang tidak valid ditolak | ⏳ Menunggu pengujian |
| CRUDS layanan | Seluruh operasi berjalan sesuai hak akses | ⏳ Menunggu pengujian |
| CRUDS jadwal | Jadwal dapat dikelola dan dicari berdasarkan tanggal | ⏳ Menunggu pengujian |
| CRUDS reservasi | Reservasi dapat dibuat, dilihat, diperbarui, dibatalkan, dan dicari | ⏳ Menunggu pengujian |
| CRUDS pengguna | Pengelolaan akun sesuai hak akses | ⏳ Menunggu pengujian |
| Double booking | Hanya satu reservasi aktif yang berhasil dibuat pada slot yang sama | ⏳ Menunggu pengujian |
| Pembatalan reservasi | Pembatalan hanya dapat dilakukan oleh pemilik reservasi sesuai ketentuan | ⏳ Menunggu pengujian |
| Performa API | Waktu respons maksimal 3 detik pada kondisi jaringan normal | ⏳ Menunggu pengujian |
| Integrasi Android | Data JSON dapat diterima dan ditampilkan pada aplikasi | ⏳ Menunggu verifikasi menyeluruh |

Pengujian ulang terhadap endpoint yang mengalami perubahan akan dilakukan untuk memastikan konsistensi fungsi setelah pembaruan kode.

---

## 16. Progres Mingguan (Weekly Progress)

Dokumentasi progres pengembangan backend BeauTime disusun berdasarkan tahapan pengerjaan proyek, riwayat commit GitHub, serta perkembangan implementasi fitur sesuai SRS dan pedoman Project Akhir PAM 2026.

### 16.1 Rencana dan Status Pengembangan Pertemuan 9–16

| Pertemuan | Fokus Pengembangan Backend | Status |
|:---:|---|---|
| 9 | Inisialisasi repositori GitHub dan perancangan database MySQL dengan empat entitas berelasi. | ✅ Selesai |
| 10 | Implementasi koneksi PDO, helper JSON, JWT, registrasi, login, refresh token, dan logout. | ✅ Implementasi tersedia |
| 11 | Pengembangan CRUDS layanan perawatan, jadwal operasional, dan booking reservasi. | 🔄 Pengembangan lokal |
| 12 | Implementasi middleware autentikasi, otorisasi berdasarkan peran, dan pengelolaan akun pengguna. | 🔄 Dalam pengembangan |
| 13 | Penyempurnaan validasi masukan, konsistensi respons JSON, dan pengelolaan ketersediaan jadwal. | 🔄 Dalam pengembangan |
| 14 | Pengujian endpoint REST API, hak akses pengguna, dan validasi transaksi reservasi. | ⏳ Pengujian lanjutan |
| 15 | Integrasi REST API dengan aplikasi Android menggunakan Retrofit dan pengujian komunikasi client-server. | 🔄 Integrasi awal |
| 16 | Pengujian akhir, perbaikan bug, finalisasi dokumentasi, dan persiapan demonstrasi aplikasi. | ⏳ Direncanakan |

### 16.2 Realisasi Progres Berdasarkan Tanggal

#### 📅 13 Desember 2026 — Inisialisasi Backend

- **Inisialisasi Repositori** ([`60a8e36`](https://github.com/Raraandini/0152_API_BeauTime/commit/60a8e36))
  - Membuat repositori backend `0152_API_BeauTime`.
  - Menyiapkan struktur awal proyek PHP Native.
  - Menyiapkan direktori autentikasi, konfigurasi, database, dan helper.
  - Menyusun dokumentasi awal proyek melalui README.

**Status:** Selesai.

---

#### 📅 16 Desember 2026 — Struktur REST API dan Perancangan Database

- **Penyesuaian Struktur Endpoint** ([`2d99b4d`](https://github.com/Raraandini/0152_API_BeauTime/commit/2d99b4d))
  - Menyesuaikan struktur direktori endpoint autentikasi.
  - Memindahkan endpoint autentikasi ke direktori `api/auth/`.
  - Menyiapkan implementasi awal proses login pengguna.

- **Perancangan Database MySQL** ([`2501349`](https://github.com/Raraandini/0152_API_BeauTime/commit/2501349))
  - Membuat database `beautime_db`.
  - Membuat tabel `user`.
  - Membuat tabel `layanan_treatment`.
  - Membuat tabel `jadwal_tersedia`.
  - Membuat tabel `booking_reservasi`.
  - Menentukan primary key, foreign key, serta relasi antarentitas.

**Status:** Selesai.

---

#### 📅 17 Desember 2026 — Konfigurasi Backend dan Autentikasi JWT

- **Pembuatan Data Awal Layanan** ([`7c8721a`](https://github.com/Raraandini/0152_API_BeauTime/commit/7c8721a))
  - Menambahkan data awal enam layanan perawatan salon.
  - Menyiapkan informasi harga, deskripsi, dan durasi layanan melalui `database/seed.sql`.

- **Konfigurasi Koneksi Database** ([`c097c1b`](https://github.com/Raraandini/0152_API_BeauTime/commit/c097c1b))
  - Mengimplementasikan koneksi MySQL menggunakan PDO.
  - Memisahkan konfigurasi database lokal dan konfigurasi contoh.
  - Menambahkan pengaturan `.gitignore` untuk melindungi konfigurasi privat.

- **Implementasi Helper Respons JSON** ([`2fd33fa`](https://github.com/Raraandini/0152_API_BeauTime/commit/2fd33fa))
  - Membuat fungsi respons API dalam format JSON.
  - Menyiapkan fungsi pembacaan data JSON.
  - Menyeragamkan struktur respons API.

- **Implementasi Helper JWT** ([`76119de`](https://github.com/Raraandini/0152_API_BeauTime/commit/76119de))
  - Membuat fungsi pembuatan dan verifikasi JWT menggunakan PHP Native.
  - Mengimplementasikan algoritma HS256.
  - Menyiapkan Access Token dan Refresh Token.
  - Menambahkan validasi tipe token dan masa berlaku token.

- **Implementasi Registrasi Pengguna** ([`81c0941`](https://github.com/Raraandini/0152_API_BeauTime/commit/81c0941))
  - Membuat endpoint registrasi pelanggan.
  - Menambahkan pemeriksaan email yang sudah terdaftar.
  - Mengimplementasikan password hashing.

- **Implementasi Login Pengguna** ([`e6c97b0`](https://github.com/Raraandini/0152_API_BeauTime/commit/e6c97b0))
  - Mengimplementasikan verifikasi email dan kata sandi.
  - Menghasilkan Access Token dan Refresh Token.
  - Mengembalikan informasi profil dan peran pengguna.
  - Menyimpan hash refresh token pada database.

- **Implementasi Refresh Token Rotation** ([`7546aeb`](https://github.com/Raraandini/0152_API_BeauTime/commit/7546aeb))
  - Membuat mekanisme pembaruan sesi pengguna.
  - Melakukan validasi refresh token terhadap database.
  - Mengganti refresh token lama dengan refresh token baru.
  - Mencegah penggunaan kembali refresh token lama.

**Status:** Implementasi autentikasi dasar selesai dan pengujian awal telah dilakukan.

---

#### 📅 22 Desember 2026 — Pengembangan Modul Backend dan Pemeriksaan Awal

- **Pengembangan Modul Layanan Perawatan**
  - Menyiapkan endpoint tambah, tampil, detail, ubah, hapus, dan pencarian layanan perawatan.

- **Pengembangan Modul Jadwal Operasional**
  - Menyiapkan pengelolaan slot jadwal.
  - Menambahkan validasi rentang waktu dan ketersediaan jadwal.
  - Menyiapkan pencarian jadwal berdasarkan tanggal.

- **Pengembangan Modul Booking dan Antrean**
  - Menyiapkan proses pembuatan reservasi.
  - Menyiapkan pembaruan status dan pembatalan reservasi.
  - Mengembangkan mekanisme pencegahan double booking.

- **Pengembangan Modul Pengguna**
  - Menyiapkan pengelolaan data pelanggan.
  - Mengembangkan fitur pembaruan profil dan perubahan kata sandi.

- **Pemeriksaan Lingkungan Backend**
  - Memeriksa ketersediaan ekstensi PHP yang digunakan.
  - Melakukan pemeriksaan sintaks terhadap helper validasi dan endpoint pengguna.
  - Menjalankan server PHP lokal.
  - Memeriksa respons login pengguna dengan hasil HTTP 200.

**Status:** Pengembangan lokal dan pemeriksaan awal. Pengujian fungsional seluruh modul masih diperlukan.

---

#### 📅 23 Desember 2026 — Autentikasi, Otorisasi, dan Validasi Pengguna

- **Implementasi Middleware Autentikasi dan Otorisasi**
  - Membuat `middleware/auth.php` untuk memeriksa Bearer Token pada permintaan API.
  - Memverifikasi access token JWT dan identitas pengguna.
  - Membuat `middleware/role.php` untuk membatasi hak akses berdasarkan peran pengguna.
  - Membedakan hak akses Admin dan Pelanggan terhadap endpoint yang dilindungi.

- **Implementasi Helper Validasi Data Pengguna**
  - Membuat `helpers/validation.php` sebagai fungsi validasi yang dapat digunakan kembali.
  - Menambahkan validasi nama pengguna.
  - Menambahkan validasi format email.
  - Menambahkan validasi nomor telepon.
  - Menambahkan validasi kata sandi.
  - Menyeragamkan pemeriksaan data masukan pengguna.

- **Penyempurnaan Autentikasi dan Pengelolaan Sesi**
  - Menyempurnakan endpoint `api/auth/register.php` untuk proses registrasi pelanggan.
  - Mengimplementasikan endpoint `api/auth/logout.php` untuk mengakhiri sesi melalui pencabutan refresh token.
  - Mengimplementasikan endpoint `api/auth/me.php` untuk memperoleh informasi profil pengguna aktif berdasarkan JWT.
  - Menyesuaikan pengelolaan data pengguna dengan hak akses yang dimiliki.

- **Pembaruan Dokumentasi Backend**
  - Menyesuaikan dokumentasi backend dengan SRS BeauTime.
  - Memperbarui deskripsi fitur dan hak akses pengguna.
  - Melengkapi dokumentasi struktur basis data dan endpoint REST API.
  - Memperbarui status implementasi dan rencana pengujian.
  - Menambahkan laporan progres pengembangan backend.

**Status:** Implementasi middleware, validasi pengguna, dan penyempurnaan autentikasi telah dicatat dalam commit lokal. Dokumentasi diperbarui untuk mencatat progres tersebut.

---

## 17. Target Pengembangan Selanjutnya

- [ ] Menyelesaikan dokumentasi dan pencatatan implementasi CRUDS layanan perawatan.
- [ ] Menyelesaikan dokumentasi dan pencatatan implementasi CRUDS jadwal operasional.
- [ ] Menyelesaikan dokumentasi dan pencatatan implementasi CRUDS booking dan antrean.
- [ ] Menyelesaikan dokumentasi dan pencatatan implementasi pengelolaan pengguna.
- [ ] Memverifikasi hak akses Admin dan Pelanggan.
- [ ] Memverifikasi pembaruan sesi pengguna melalui Refresh Token.
- [ ] Menguji validasi jadwal dan durasi layanan.
- [ ] Menguji pencegahan double booking.
- [ ] Menguji pembatalan dan pengembalian ketersediaan jadwal.
- [ ] Memverifikasi integrasi seluruh modul dengan aplikasi Android.
- [ ] Memastikan data reservasi mendukung pembuatan e-tiket PDF.
- [ ] Menguji waktu respons API sesuai kebutuhan nonfungsional SRS.
- [ ] Melakukan pengujian end-to-end.
- [ ] Melakukan perbaikan bug dan finalisasi dokumentasi.

---

## 18. Referensi

- Software Requirement Specification (SRS) BeauTime Versi 0.1, 21 November 2026.
- Pedoman Project Akhir Pengembangan Aplikasi Mobile 2026.
- [Dokumentasi PHP](https://www.php.net/docs.php)
- [Dokumentasi MySQL](https://dev.mysql.com/doc/)
- [Dokumentasi JSON Web Token](https://jwt.io/introduction)
- [Dokumentasi Android Developers](https://developer.android.com/)

---

## Author

**Rara Andini Batrisyia**

20240140152 | Kelas E

Pengembangan Aplikasi Mobile (PAM) 2026

**BeauTime — Aplikasi Booking dan Antrean Salon Kecantikan**