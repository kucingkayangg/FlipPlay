# Dokumentasi endpoint FlipPlay

Base URL lokal: http://127.0.0.1:8000/api. Untuk endpoint protected, kirim `Accept: application/json` dan `Authorization: Bearer {JWT}`. Body JSON kecuali upload multipart.

| Method | Endpoint (relatif /api) | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | /auth/register | Tidak | Publik | Buat akun user (name, email, password, password_confirmation) |
| POST | /auth/login | Tidak | Publik | Login dan menerima token serta user.role |
| GET | /auth/me | JWT | User, Creator | Informasi akun aktif |
| POST | /auth/logout | JWT | User, Creator | Invalidasi token JWT |
| GET | /media | Tidak | Publik | Katalog, pagination 10, search, sort=latest/oldest |
| GET | /media/{media} | Tidak | Publik | Detail media dan URL thumbnail |
| GET | /creator/media | JWT | Creator | Daftar media studio |
| POST | /creator/media | JWT | Creator | Tambah media dan thumbnail opsional |
| GET | /creator/media/{media} | JWT | Creator | Detail media studio |
| PATCH/PUT | /creator/media/{media} | JWT | Creator | Ubah media JSON |
| POST + _method=PATCH | /creator/media/{media} | JWT | Creator | Ubah media multipart termasuk thumbnail |
| DELETE | /creator/media/{media} | JWT | Creator | Hapus media |
| POST | /media | JWT | Creator | Endpoint tambah Modul 4, tetap kompatibel |
| PATCH/PUT | /media/{media} | JWT | Creator | Endpoint update Modul 4 |
| DELETE | /media/{media} | JWT | Creator | Endpoint hapus Modul 4 |
| GET | /users | JWT | Creator | Daftar pengguna |
| POST | /users | JWT | Creator | Tambah pengguna |
| GET | /users/{user} | JWT | Pemilik akun | Detail pengguna dan koleksi |
| POST | /users/{user}/collection | JWT | Pemilik akun | Tambah media_id pada koleksi |
| DELETE | /users/{user}/collection/{media} | JWT | Pemilik akun | Hapus media dari koleksi |

Field media: title (unik), type (Anime, Movie, Drama, Manga, Light Novel), genre, synopsis, rating (0–10), extra_value (integer 1–4294967295), thumbnail (opsional JPG/JPEG/PNG/WebP maks 10 MB). Respons katalog mempunyai data, links, meta. URL gambar adalah data.thumbnail_url pada detail atau item Data.

Status: 200 sukses, 201 dibuat, 401 token hilang/tidak valid, 403 role dilarang, 404 tidak ditemukan, 409 konflik koleksi, 422 validasi (errors per field), 429 throttle.

Frontend routes: GET /, /login, /register, /creator-studio. HTML Studio hanya shell; data dan action memerlukan API JWT creator.
