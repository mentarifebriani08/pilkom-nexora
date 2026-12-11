# Dokumentasi REST API - PILKOM NEXORA

## 1. Deskripsi

PILKOM NEXORA menyediakan REST API berbasis Laravel untuk memberikan akses terhadap data lowongan pekerjaan dan kompetensi.

API ini dapat digunakan oleh aplikasi atau sistem lain untuk mengambil data tanpa mengakses database secara langsung.

## 2. Base URL

```text
http://127.0.0.1:8000/api/v1
```

## 3. Daftar Endpoint

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | `/lowongan` | Mengambil daftar lowongan aktif |
| GET | `/lowongan/{id}` | Mengambil detail lowongan |
| GET | `/kompetensi` | Mengambil daftar kompetensi |

Seluruh endpoint di atas bersifat publik.

## 4. Detail Endpoint

### A. Daftar Lowongan

**Endpoint:** `GET /lowongan`

Mengambil daftar lowongan dengan status publikasi aktif dan batas lamaran yang belum terlewati.

Parameter opsional:
- `search`: mencari berdasarkan judul lowongan, lokasi, atau nama perusahaan.
- `jenis_pekerjaan`: menyaring berdasarkan jenis pekerjaan.

Contoh:
```text
/api/v1/lowongan
/api/v1/lowongan?search=Frontend
/api/v1/lowongan?jenis_pekerjaan=internship
```

Data respons mencakup:
- Informasi lowongan.
- Informasi perusahaan.
- Kompetensi yang dibutuhkan.
- Informasi pagination.

### B. Detail Lowongan

**Endpoint:** `GET /lowongan/{id}`

Mengambil detail satu lowongan berdasarkan ID.

Contoh:
```text
/api/v1/lowongan/3
```

Data respons mencakup informasi lowongan, perusahaan, dan kompetensi yang dibutuhkan.

### C. Daftar Kompetensi

**Endpoint:** `GET /kompetensi`

Mengambil daftar kompetensi yang tersedia dalam sistem.

Data respons mencakup:
- ID kompetensi.
- Nama kompetensi.
- Kategori.
- Deskripsi.

## 5. Format Respons

Respons API menggunakan format JSON.

Contoh respons berhasil:
```json
{
  "success": true,
  "message": "Daftar lowongan berhasil diambil.",
  "data": [],
  "pagination": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 10,
    "total": 0
  }
}
```

## 6. Keamanan dan Privasi

API publik hanya menyediakan informasi lowongan, informasi perusahaan yang ditampilkan pada lowongan, dan kompetensi.

Data pribadi talenta, dokumen CV, sertifikat, serta informasi lamaran tidak disediakan melalui endpoint publik.

## 7. Hasil Pengujian

Pengujian dilakukan melalui browser dengan mengakses endpoint API.

| Pengujian | Hasil |
|---|---|
| Daftar lowongan | Berhasil |
| Detail lowongan | Berhasil |
| Daftar kompetensi | Berhasil |
| Pencarian lowongan | Berhasil |
| Filter jenis pekerjaan | Berhasil |
| Pagination | Berhasil |

## 8. Teknologi

- Framework: Laravel 10
- Bahasa pemrograman: PHP 8.1
- Format pertukaran data: JSON
- Arsitektur: REST API
