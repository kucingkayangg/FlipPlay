# FLIPPLAY — DEMO MODUL 4 (LARAVEL 12)

Kelanjutan **FlipPlay Modul 1–3** menjadi REST API Laravel + MySQL sesuai **DEMO Modul 4 halaman 29–30**. Folder `legacy-modul-1-2-3/` menyimpan **seluruh file asli** Modul 1–3 tanpa perubahan.

## Fitur wajib demo

- Laravel 12; model `Media` dan `User` menggunakan Eloquent.
- Migration `media` dan pivot `media_user`, foreign key, unique pasangan media/pengguna.
- Relationship `belongsToMany` di kedua model, eager loading `with()`/`load()`.
- Media CRUD: `index`, `show`, `store`, `update`, `destroy`. `GET /api/media?search=one` mencari judul.
- Form Request Validation untuk input media, pembuatan pengguna, dan penambahan media ke koleksi. Field yang dikirim saat PATCH harus valid. Kegagalan validasi mengembalikan JSON HTTP 422.
- API Resource `MediaResource`, `UserResource`, dan `whenLoaded`.
- Custom action: attach/detach media ke koleksi pengguna. Duplikat menghasilkan HTTP 409.
- Seeder contoh **6 media dari kode asli Modul 3** dan 1 pengguna demonstrasi.
- Feature test untuk sukses/gagal: `tests/Feature/FlipPlayApiTest.php`.

## Persiapan VS Code + Laragon (Windows)

1. Ekstrak ZIP, **buka folder** `FLIPPLAY_DEMO_MODUL_4_LARAVEL` di VS Code (folder yang berisi file `artisan`).
2. Jalankan **Start All** pada Laragon; buka HeidiSQL / phpMyAdmin, buat database `flipplay_modul4` (MySQL, utf8mb4). Database harus dibuat **sebelum** migrate.
3. Di terminal VS Code, jalankan satu per satu:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

   Jika CMD bukan PowerShell, ganti perintah salin dengan `copy .env.example .env`.
4. Pastikan file `.env` telah tersimpan (`Ctrl+S`). Konfigurasi:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_modul4
DB_USERNAME=root
DB_PASSWORD=
CACHE_STORE=file
SESSION_DRIVER=file
```

   Sesuaikan password atau port MySQL jika Laragon milikmu berbeda.
5. Jalankan:

```powershell
php artisan config:clear
php artisan config:show database.default
php artisan migrate --seed
php artisan route:list --path=api
php artisan serve
```

   `database.default` harus `mysql`. `migrate --seed` membuat tabel dan data contoh. Jika `could not find driver (Connection: mysql)`, aktifkan `extension=pdo_mysql` di `php.ini` CLI. Jika `Connection: sqlite`, periksa `.env` tersimpan dan jalankan `config:clear`.

6. `GET http://127.0.0.1:8000/api/media` dapat dibuka di browser dan harus mengembalikan JSON 6 media. Akses `http://127.0.0.1:8000/` hanya halaman standar Laravel, **bukan** tampilan utama API.

## Postman — Urutan demonstrasi dan hasil

Import file `FLIPPLAY_MODUL4_POSTMAN_COLLECTION.json` ke Postman Desktop (File -> Import). Environment `base_url` otomatis menggunakan `http://127.0.0.1:8000`. **Jalankan `php artisan serve` dulu.** Gunakan Postman Desktop jika API lokal; Postman Cloud Agent tidak bisa mengakses localhost.

| Langkah | Method & endpoint | Body (JSON) | Harapan |
|---|---|---|---|
| 1 | `GET /api/media` | - | 200, 6 media awal |
| 2 | `GET /api/users` | - | 200, pengguna demo; catat `id` (database baru biasanya 1) |
| 3 | `POST /api/media` | `{"title":"Solo Leveling","type":"Anime","genre":"Action","synopsis":"Seorang pemburu berkembang menjadi lebih kuat.","rating":9.1,"extra_value":12}` | 201; simpan ID media dari respons |
| 4 | `GET /api/media?search=Solo` | - | 200, judul hasil filter |
| 5 | `GET /api/media/{id}` | - | 200, detail + `users` |
| 6 | `PATCH /api/media/{id}` | `{"rating":9.5}` | 200, rating berubah |
| 7 | `PUT /api/media/{id}` | Body lengkap seperti langkah 3 dengan rating 9.3 | 200, rating berubah |
| 8 | `PATCH /api/media/{id}` | `{"title":""}` | 422, judul kosong |
| 9 | `POST /api/users/{user_id}/collection` | `{"media_id":{id}}` | 200, relasi ditambahkan |
| 10 | `GET /api/users/{user_id}` | - | 200, koleksi berisi media uji |
| 11 | `GET /api/media/{id}` | - | 200, relasi berisi pengguna |
| 12 | `POST /api/users/{user_id}/collection` | Sama seperti langkah 9 | 409, koleksi duplikat |
| 13 | `POST /api/users/{user_id}/collection` | `{}` | 422, ID media wajib diisi |
| 14 | `DELETE /api/users/{user_id}/collection/{id}` | - | 200, media dilepas dari koleksi |
| 15 | `GET /api/users/{user_id}` | - | 200, media uji sudah keluar dari koleksi |
| 16 | `DELETE /api/media/{id}` | - | 200, media dihapus |
| 17 | `GET /api/media/{id}` | - | 404, media tidak ditemukan |
| 18 | `POST /api/media` | `{"title":""}` | 422, judul kosong |
| 19 | `POST /api/users` | Nama, email unik, dan kata sandi | 201, pengguna uji dibuat |
| 20 | `POST /api/users` | `{"email":"bukan-email"}` | 422, validasi pengguna gagal |
| 21 | `POST /api/media` | Body lengkap seperti langkah 3, dengan judul `One Piece` dari seeder | 422, judul duplikat |

> Jalankan koleksi dari langkah pertama melalui Postman Collection Runner. Setiap request memeriksa status HTTP dan isi respons. Koleksi menyimpan ID dari respons pembuatan media dan daftar pengguna. Gunakan database demo karena langkah 19 membuat pengguna uji.

**Makna `extra_value` sesuai tipe OOP asli:** Anime = jumlah episode, Movie = durasi menit, Drama = jumlah season, Manga = jumlah chapter, Light Novel = jumlah volume. Detail lama tetap disimpan di `legacy-modul-1-2-3/backend`.

## Testing otomatis (opsional tetapi disarankan)

Tes menggunakan SQLite in-memory agar **database MySQL utama tidak dihapus**. Aktifkan ekstensi `pdo_sqlite` dan `sqlite3` di PHP CLI lalu jalankan:

```powershell
php artisan test --filter=FlipPlayApiTest
```

Jangan menjalankan `migrate:fresh --seed` jika ada data yang ingin disimpan: itu menghapus seluruh tabel. Jika database latihan boleh direset, baru gunakan perintah tersebut.

## Penjelasan singkat file demo

- `database/migrations/2026_11_22_000001_create_media_table.php` = tabel media.
- `database/migrations/2026_11_22_000002_create_media_user_table.php` = pivot many-to-many.
- `app/Models/Media.php`, `app/Models/User.php` = Eloquent, `belongsToMany`, scope search.
- `app/Http/Controllers/MediaController.php` = CRUD + filter.
- `app/Http/Controllers/UserController.php` = daftar, detail, dan pembuatan pengguna serta attach/detach koleksi.
- `app/Http/Requests/` = validasi input media, pengguna, dan penambahan media ke koleksi.
- `app/Http/Resources/MediaResource.php` dan `UserResource.php` = respons JSON standar.
- `routes/api.php` = seluruh endpoint (cek dengan `php artisan route:list`).
- `database/seeders/DatabaseSeeder.php` = data asli FlipPlay.
- `legacy-modul-1-2-3/` = arsip project asli, **bukan** Laravel; tidak perlu dipindahkan ke folder app Laravel.

## GitHub — ketentuan modul

Modul mewajibkan satu repositori GitHub untuk proyek Laravel. Buat repositori GitHub kosong di akun pengumpul tugas, lalu jalankan perintah berikut dari folder proyek.

```powershell
git init
git add .
git commit -m "DEMO Modul 4 FlipPlay REST API Laravel 12"
git branch -M main
git remote add origin https://github.com/USERNAME/flipplay-demo-modul4.git
git push -u origin main
```

Ganti `USERNAME` dan pastikan repository kosong sudah dibuat lewat GitHub. `.env` dan `vendor/` harus tetap diabaikan oleh `.gitignore`.

## Hasil verifikasi DEMO

- Laravel 12.65.0 menampilkan 10 rute API melalui `php artisan route:list --path=api`.
- PHPUnit lulus 5 tes dengan 29 pemeriksaan menggunakan SQLite in-memory.
- Koleksi Postman lulus 21 request HTTP dengan 42 pemeriksaan melalui Newman pada database SQLite lokal yang diisi seeder.
- MySQL 8.0.30 di Laragon berhasil menjalankan `php artisan migrate --seed`. Endpoint `GET /api/media` mengembalikan HTTP 200 dengan 6 media.
- Pengumpulan memerlukan tautan repositori GitHub yang berisi proyek.
