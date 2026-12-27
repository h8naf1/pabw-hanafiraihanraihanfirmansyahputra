# PABW — HANAFI RAIHAN FIRMANSYAH PUTRA — 25523052

Repo ini memuat pekerjaan mata kuliah Pengembangan Aplikasi Berbasis Web.

## Pertemuan 3 — Halaman profil saya

Topik halaman saya: daftar film yang pernah saya tonton.

- Judul halaman: Daftar Film yang Pernah Saya Tonton
- Deskripsi: daftar film yang pernah saya tonton beserta tahun rilis, sutradara, dan rating pribadi
- Tautan navigasi: Daftar Film, Tambah Film, Profil Saya
- Dua bagian utama: Daftar Film yang Pernah Ditonton, Tambah Film Baru
- Kolom tabel: Judul, Tahun, Sutradara, Rating Saya
- Kolom form: Judul Film, Tahun Rilis, Rating Saya
- Gambar: poster-film.webp

### Catatan penggunaan AI

Menggunakan AI sebagai panduan menyusun rencana di README dan struktur HTML semantik. Penulisan dan eksekusi dikerjakan sendiri.

## Pertemuan 4 — Design token halaman profil

- Berkas gaya yang akan dibuat: tokens.css, base.css, layout.css, komponen.css, tema.css
- Warna utama: #1D3A8C (biru tua), dipilih karena memberikan kesan profesional, tenang, dan memiliki kontras yang sangat baik dan jelas untuk dibaca.

### Token yang saya tetapkan

| Token | Nilai | Untuk apa |
|---|---|---|
| --color-primary | #1D3A8C | tombol, tautan, penanda |
| --color-fg | #0F172A | warna teks utama |
| --color-bg | #F8FAFC | latar halaman |
| --radius-md | 0.5rem | sudut tombol dan kartu |
| --space-4 | 1rem | jarak standar antar elemen |

Kriteria selesai saya: mengubah --color-primary di satu baris harus mengubah warna tombol, tautan, judul, dan garis fokus.

### Catatan penggunaan AI

Saya menggunakan AI sebagai teman diskusi untuk menyusun strategi memisahkan token primitif dan semantik, serta untuk membantu memahami perbedaan cara kerja pseudo-class CSS seperti :user-invalid dan penerapan flexbox gap.

## Pertemuan 8 — JavaScript Modern ES6+, Struktur Data, dan Array Methods

- Data profil, keahlian, dan proyek disimpan dalam variabel JavaScript.
- Membuat fungsi untuk menyusun perkenalan dan memformat daftar keahlian.
- Menggunakan map, filter, dan find pada data.
- Memeriksa hasil kode melalui Console dan memperbaiki galat.

### Catatan penggunaan AI — Pertemuan 8

AI membantu menjelaskan konsep JavaScript, memberikan contoh kode, dan menelusuri pesan galat. Saya menentukan data profil, memasukkan dan menyesuaikan kode di proyek, menjalankan halaman melalui server lokal, serta memeriksa hasilnya di browser.

## Pertemuan 9 — DOM, Event, dan Interaktivitas

- Mengakses elemen HTML menggunakan querySelector dan querySelectorAll.
- Membuat kartu proyek secara dinamis berdasarkan data JavaScript.
- Mengosongkan container sebelum render ulang agar kartu tidak berlipat.
- Menerapkan event delegation pada tombol filter menggunakan addEventListener, event.target.closest, dan dataset.
- Mengatur class aktif pada tombol filter sesuai pilihan pengguna.
- Menampilkan pesan ketika hasil filter tidak memiliki data.
- Membuat validasi form tambah film, termasuk pemeriksaan kolom wajib, tahun rilis, dan rating.
- Menampilkan pesan kesalahan pada kolom yang tidak valid dan mengatur status tombol submit.
- Memeriksa hasil implementasi menggunakan browser DevTools, Console, dan panel Event Listeners.

### Catatan penggunaan AI — Pertemuan 9

Saya menggunakan AI sebagai panduan belajar untuk memahami konsep DOM, event delegation, rendering data, validasi form, serta menelusuri pesan galat. AI membantu memberikan arahan dan menjelaskan langkah pengujian.

Saya mengerjakan dan menyesuaikan kode sendiri, menjalankan halaman melalui server lokal, serta memeriksa hasil implementasi menggunakan browser DevTools. Pengujian dilakukan untuk memahami perilaku selector, rendering kartu, tombol filter, dan validasi form.

## Worksheet P18: Pengenalan Sisi Server dan Penyiapan Lingkungan

- `25523052_Hanafi Raihan Firmansyah Putra.pdf`: lembar worksheet
- `01-info-php.png`: screenshot `http://localhost/info.php`
- `info.php`: berkas untuk menampilkan informasi PHP

Catatan: screenshot diambil ulang pada 23 Desember 2026. Versi PHP di screenshot adalah 8.1.10, sedangkan di PDF tertulis 8.3.36, karena di pertengahan semester saya mengganti versi Laragon.

## Worksheet P19: Introduction to Database dan ERD

- `25523052_Hanafi Raihan Firmansyah Putra.pdf`: lembar worksheet, termasuk ERD PustakaUII
- `CareLink.drawio.png`: salinan ERD proyek kelompok (CareLink)

ERD kelompok disimpan di repository kelompok: https://github.com/h8naf1/CareLink_Aku-Mah-Masih-Pemula/tree/main/docs/erd

## Worksheet P21: SQL Query

- `25523052_Hanafi Raihan Firmansyah Putra.pdf`: lembar worksheet
- `p21_jawaban.sql`: query Bagian 1 sampai 4, dengan nomor soal di komentar

## Worksheet P23: PHP Modern, Dasar Sisi Server

- `hello.php`, `typed.php`, `salam.php`, `index.php`, `config.php`: berkas Bagian 1 dan 3
- `potongan-1.php` sampai `potongan-8.php`: potongan kode Bagian 2
- `.env`, `.env.example`, `.gitignore`, `.htaccess`: konfigurasi
- `screenshot/`: hasil di peramban

Catatan: screenshot diambil pada 23 Desember 2026 dengan PHP 8.1.10, sedangkan di PDF tertulis 8.3.36, karena saya mengganti versi Laragon.

### Catatan penggunaan AI — Pertemuan 23

Saya menggunakan AI untuk membantu menulis berkas PHP sesuai worksheet. Saya menjalankannya di Laragon dan mengambil screenshot hasilnya sendiri.

## Pertemuan 24 — Form, Sesi, Autentikasi, dan Keamanan Dasar

- Form kontak dengan validasi sisi server dan escape keluaran.
- Perbaikan halaman rentan: XSS dan hash md5.
- Login dan logout berbasis sesi dengan password_hash dan token CSRF.
- Screenshot hasil ada di folder worksheet-p24/screenshot.

Cara menjalankan: salin folder ke C:\laragon\www\p24, lalu buka http://localhost/p24/login.php. Akun latihan: admin / rahasia123.

## Pertemuan 25 — Koneksi PHP-MySQL (PDO) dan CRUD

- Koneksi PDO yang membaca pengaturan dari .env.
- CRUD tabel mahasiswa dengan prepared statement, validasi, dan token CSRF.
- CRUD tabel kategori_darurat dari skema proyek tim (CareLink).
- Screenshot hasil ada di folder worksheet-p25/screenshot.

Cara menjalankan: salin folder ke C:\laragon\www\p25, impor kampus.sql ke database kampus, lalu buka http://localhost/p25/index.php.

### Catatan penggunaan AI — Pertemuan 25

Saya menggunakan AI untuk membantu menulis kode PHP, menyusun langkah pengerjaan, dan menelusuri galat. Fungsi e() dan CSRF berasal dari tugas P24 saya. Saya memasang, menjalankan, dan menguji aplikasinya di Laragon, serta mengambil screenshot hasilnya.

## Worksheet P26 — REST API, Autentikasi Token, dan Klien `fetch`

- REST API CRUD `mahasiswa` (`api/mahasiswa.php`) berbasis PDO repository (`mahasiswa_repo.php`), validasi sisi server (`validasi_mhs()`), dan JSON helper (`api_helpers.php`).
- Autentikasi Bearer token (`API_TOKEN_ADMIN` dan `API_TOKEN_BACA` dibaca dari `.env` via `config.php`), otorisasi peran (`401` / `403`), serta `.htaccess` untuk memblokir akses ke `.env` dan meneruskan `HTTP_AUTHORIZATION`.
- Klien web `index.html` + `app.js` menggunakan `sessionStorage` (tanpa hardcode token) dan render aman dengan `textContent`.
- Endpoint proyek tim `kategori_darurat` (`api/kategori_darurat.php` + `kategori_darurat_repo.php`) beserta tampilan `fetch` (`kategori.html` + `kategori.js`).
- Screenshot pengujian ada di `worksheet-p26/screenshot/`.

### Cara menjalankan

1. Salin folder ke `C:\laragon\www\worksheet-p26` (pastikan Apache & MySQL Laragon aktif).
2. Pastikan database `kampus` memiliki tabel `mahasiswa` dan `kategori_darurat` (beserta data contoh).
3. Tambahkan `API_TOKEN_ADMIN` dan `API_TOKEN_BACA` ke `.env` (jangan di-commit ke Git).
4. Buka `http://localhost/worksheet-p26/index.html` (atau `kategori.html`), tempel token, lalu klik **Pakai token**.

### Dokumentasi endpoint

- **Mahasiswa:** `http://localhost/worksheet-p26/api/mahasiswa.php`
  - `GET` / `GET ?id=<int>` (`baca` / `admin`): `200`, `400`, `401`, `404`
  - `POST` (`admin`, JSON `nama`, `nim`, `email`): `201` + `Location`, `400`, `401`, `403`, `415`, `422` (`rinci`)
  - `PUT ?id=<int>` (`admin`, JSON `nama`, `nim`, `email`): `200`, `400`, `401`, `403`, `404`, `422`
  - `DELETE ?id=<int>` (`admin`): `200`, `400`, `401`, `403`, `404`
- **Kategori Darurat (Proyek Tim):** `http://localhost/worksheet-p26/api/kategori_darurat.php`
  - `GET` / `GET ?id=<int>` (`baca` / `admin`): `200`, `400`, `401`, `404`
  - `POST` (`admin`, JSON `nama_kategori`, `ikon`, `deskripsi`): `201` + `Location`, `400`, `401`, `403`, `415`, `422` (`rinci`)

### Catatan penggunaan AI — Pertemuan 26

Saya menggunakan AI untuk membantu menyusun struktur endpoint REST API, menyesuaikan signature repository dan nama kolom database (`created_at`/`updated_at`), merancang skenario uji, serta menelusuri galat HTTP/editor. Saya menjalankan pengujian di Laragon dan Thunder Client serta mengambil screenshot hasilnya sendiri.
