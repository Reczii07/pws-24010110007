# Tugas 1, 2 & 3 Pemrograman Web Service — REST API Wilayah

- **Nama:** RECZIDIONHO
- **NIM:** 24010110007

## Perhitungan Nomor Provinsi

$$\text{Nomor Provinsi} = (\text{2 digit terakhir NIM} \bmod 38) + 1$$
$$\text{Nomor Provinsi} = (07 \bmod 38) + 1 = 7 + 1 = 8$$

- **Nomor Provinsi:** 8
- **Provinsi:** Lampung
- **Kode Wilayah Kemendagri:** 18

## Daftar Endpoint

### Auth
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| POST | `/api/auth/login` | Login dan mendapatkan token JWT |
| POST | `/api/auth/logout` | Logout (menonaktifkan token) |
| POST | `/api/auth/refresh` | Memperbarui token JWT |
| GET | `/api/auth/me` | Melihat data pengguna yang sedang login |

### Province
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/provinces` | Daftar provinsi |
| GET | `/api/provinces/{province}` | Detail provinsi |
| POST | `/api/provinces` | Tambah provinsi (Admin) |
| PUT/PATCH | `/api/provinces/{province}` | Ubah provinsi (Admin) |
| DELETE | `/api/provinces/{province}` | Hapus provinsi (Admin, 409 jika masih punya kota) |

### City
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota/kabupaten (paginasi 10, urut `code`) |
| GET | `/api/provinces/{province}/cities` | Daftar kota/kabupaten berdasarkan provinsi |
| GET | `/api/cities/{city}` | Detail kota/kabupaten beserta data `province` |
| POST | `/api/cities` | Tambah kota/kabupaten (Admin & Operator) |
| PUT/PATCH | `/api/cities/{city}` | Ubah kota/kabupaten (Admin & Operator) |
| DELETE | `/api/cities/{city}` | Hapus kota/kabupaten (Admin & Operator, soft delete, 409 jika masih punya kecamatan) |
| POST | `/api/cities/{city}/restore` | Mengembalikan kota/kabupaten yang di-soft delete (Admin) |

### District
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan (paginasi 10, urut `code`) |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan berdasarkan kota/kabupaten |
| GET | `/api/districts/{district}` | Detail kecamatan beserta data `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Ubah kecamatan |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) |

## Tugas 3 — Autentikasi JWT, RBAC & Restore Soft Delete

API ini menggunakan autentikasi **JWT (JSON Web Token)** dengan tiga peran pengguna (*role*). Sertakan header `Authorization: Bearer <token>` pada setiap request yang membutuhkan autentikasi.

### Tabel Hak Akses (RBAC)

| Role | Province | City (Read) | City (Create/Update/Delete) | City (Restore) | District |
| :--- | :---: | :---: | :---: | :---: | :---: |
| `admin` | Full Akses | ✅ | ✅ | ✅ | Full Akses |
| `operator` | Read-only | ✅ | ✅ | ❌ (`403`) | Read-only |
| `user` | Read-only | ✅ | ❌ (`403`) | ❌ (`403`) | Read-only |

### Contoh Respons `POST /api/cities/{city}/restore`

**1. Berhasil (`200 OK`)** — saat data kota berstatus *soft-deleted* berhasil dipulihkan oleh Admin:
```json
{
    "data": {
        "id": 5,
        "province_id": 1,
        "code": "9999",
        "name": "Kota Test Operator",
        "created_at": "2026-12-22T15:34:34.000000Z",
        "updated_at": "2026-12-24T11:24:37.000000Z"
    }
}