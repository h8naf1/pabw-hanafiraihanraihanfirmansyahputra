## Endpoint Proyek Tim: `kategori_darurat`
- **Base URL:** `http://localhost/worksheet-p26/api/kategori_darurat.php`
- **Autentikasi:** Header `Authorization: Bearer <TOKEN>` (`baca` untuk `GET`, `admin` untuk `POST`).
- **GET** `/api/kategori_darurat.php` → `200` (`{"data":[...]}`)
- **GET** `/api/kategori_darurat.php?id=<int>` → `200` (`{"data":{...}}`), `400` (bukan integer), `404` (tidak ditemukan)
- **POST** `/api/kategori_darurat.php` (`Content-Type: application/json`)
  - Contoh body:
    ```json
    {
      "nama_kategori": "Evakuasi Banjir",
      "ikon": "ico_banjir.svg",
      "deskripsi": "Koordinasi perahu karet, evakuasi warga, dan titik kumpul darurat."
    }
    ```
  - Respons: `201` + header `Location`, `400` (JSON tidak valid), `401` (token tidak ada/salah), `403` (bukan `admin`), `415` (bukan JSON), `422` (`rinci`)