# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah

- **Nama:** RECZIDIONHO
- **NIM:** 24010110007

## Perhitungan Nomor Provinsi

$$\text{Nomor Provinsi} = (\text{2 digit terakhir NIM} \bmod 38) + 1$$
$$\text{Nomor Provinsi} = (07 \bmod 38) + 1 = 7 + 1 = 8$$

- **Nomor Provinsi:** 8
- **Provinsi:** Lampung
- **Kode Wilayah Kemendagri:** 18

## Daftar Endpoint

### Province
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/provinces` | Daftar provinsi |
| GET | `/api/provinces/{province}` | Detail provinsi |
| POST | `/api/provinces` | Tambah provinsi |
| PUT/PATCH | `/api/provinces/{province}` | Ubah provinsi |
| DELETE | `/api/provinces/{province}` | Hapus provinsi (409 jika masih punya kota) |

### City
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota/kabupaten (paginasi 10, urut `code`) |
| GET | `/api/provinces/{province}/cities` | Daftar kota/kabupaten berdasarkan provinsi |
| GET | `/api/cities/{city}` | Detail kota/kabupaten beserta data `province` |
| POST | `/api/cities` | Tambah kota/kabupaten |
| PUT/PATCH | `/api/cities/{city}` | Ubah kota/kabupaten |
| DELETE | `/api/cities/{city}` | Hapus kota/kabupaten (soft delete, 409 jika masih punya kecamatan) |

### District
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan (paginasi 10, urut `code`) |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan berdasarkan kota/kabupaten |
| GET | `/api/districts/{district}` | Detail kecamatan beserta data `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Ubah kecamatan |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) |