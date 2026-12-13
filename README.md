# 0152_API_BeauTime — Backend REST API BeauTime

Backend layanan REST API berbasis **PHP** dan basis data relasional **MySQL** untuk aplikasi mobile Android **BeauTime (Aplikasi Booking dan Antrean Salon Kecantikan)**.

## Identitas Mahasiswa
* **Nama:** Rara Andini Batrisyia
* **NIM:** 20240140152
* **Mata Kuliah:** Pengembangan Aplikasi Mobile (PAM) 2026

---

## Spesifikasi Teknis Backend
* **Bahasa Server:** PHP Native (REST API JSON)
* **Database:** RDBMS MySQL (`beautime_db`, Port `3308`)
* **Autentikasi & Keamanan:** JWT (*Access Token* & *Refresh Token*), Password Hashing (`bcrypt`), dan Validasi Otorisasi Berbasis Peran (`admin` & `pelanggan`)

---

## Struktur Entitas Database (`beautime_db`)
1. `user` — Menyimpan data akun Admin (Stylist) dan Pelanggan beserta `refresh_token`.
2. `layanan_treatment` — Menyimpan katalog layanan perawatan salon, harga, dan durasi.
3. `jadwal_tersedia` — Menyimpan slot tanggal, jam mulai, jam selesai, dan status ketersediaan.
4. `booking_reservasi` — Menyimpan transaksi reservasi yang berelasi dengan `user`, `layanan_treatment`, dan `jadwal_tersedia`.

---

## Daftar Endpoint REST API
* **Auth:** `POST /api/auth/register.php`, `POST /api/auth/login.php`, `POST /api/auth/refresh.php`, `POST /api/auth/logout.php`
* **Layanan Treatment (CRUDS):** `GET`, `POST`, `PUT`, `DELETE` `/api/layanan/`
* **Jadwal Tersedia (CRUDS):** `GET`, `POST`, `PUT`, `DELETE` `/api/jadwal/`
* **Booking Reservasi (CRUDS):** `GET`, `POST`, `PUT`, `DELETE` `/api/booking/`

---

## Status Pengembangan API
- [x] Perancangan Skema Database MySQL (`database/beautime.sql`)
- [x] Koneksi Database PDO & Helper JWT (`config/`, `helpers/`)
- [x] Endpoint Autentikasi JWT (`register`, `login`, `refresh`, `logout`)
- [ ] Endpoint CRUDS Layanan Perawatan (`layanan_treatment`)
- [ ] Endpoint CRUDS Jadwal Operasional (`jadwal_tersedia`)
- [ ] Endpoint CRUDS Booking & Antrean (`booking_reservasi`)
- [ ] Pengujian Seluruh Endpoint API

---

## Update Progress Mingguan (Pertemuan 9 – 16)

| Pertemuan | Fokus Progress Backend API | Status |
| :--- | :--- | :--- |
| **Pertemuan 9** | Inisialisasi repositori `0152_API_BeauTime` dan perancangan skema database MySQL 4 entitas (`beautime.sql`). | Selesai |
| **Pertemuan 10** | Implementasi koneksi PDO MySQL, helper JWT (Access & Refresh Token), serta endpoint Auth (`register`, `login`, `refresh`, `logout`). | In Progress |
| **Pertemuan 11** | Implementasi endpoint CRUDS `layanan_treatment`, `jadwal_tersedia`, dan `booking_reservasi` (anti *double booking*) serta pengujian endpoint. | Planned |
| **Pertemuan 12–16** | Integrasi dengan aplikasi Android Jetpack Compose, penyesuaian respons JSON, dan pengujian *end-to-end*. | Planned |