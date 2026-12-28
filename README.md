# FlipPlay — Demo Pemrograman Web Modul 6

Lanjutan langsung dari **FLIPPLAY_DEMO_MODUL5_REVISI.zip**, Laravel 12. Backend, endpoint Modul 4–5, model, migration, JWT dan seed dipertahankan. Frontend memakai Blade, CSS, JavaScript dan Fetch API; tidak memerlukan Node.js, npm, Vite atau CDN untuk dijalankan.

## 1. Persiapan di Laragon / VS Code

1. Ekstrak ZIP ke folder baru (misalnya `C:\laragon\www\FlipPlay_Modul6`). Buka folder yang berisi `artisan` melalui VS Code.
2. Buka Laragon, klik **Start All**. Gunakan PHP 8.3+ dengan ekstensi sodium aktif; cek `php -v` dan `php -m | Select-String sodium`.
3. Di HeidiSQL buat database `flipplay_modul5` jika belum ada:
   ```sql
   CREATE DATABASE IF NOT EXISTS flipplay_modul5;
   ```
4. Di terminal PowerShell:
   ```powershell
   Copy-Item .env.example .env
   ```
   Jika melanjutkan database Modul 5 yang sudah ada, backup database dan salin konfigurasi `.env` lama (termasuk APP_KEY dan JWT_SECRET) ke project baru, jangan mengganti kuncinya. Pastikan DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL sesuai. Jangan menjalankan migrate:fresh.
5. Jalankan:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\SETUP.ps1
   php artisan serve
   ```
   Jika memakai database lama yang sudah memiliki akun demo, gunakan `powershell -ExecutionPolicy Bypass -File .\SETUP.ps1 -SkipSeed` agar data seed tidak diperbarui.
6. Buka **http://127.0.0.1:8000**. API: http://127.0.0.1:8000/api/media.

### Perintah manual (jika tidak menggunakan SETUP.ps1)

```powershell
composer install
composer require php-open-source-saver/jwt-auth:2.8.3 --with-all-dependencies
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan key:generate
php artisan jwt:secret
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Untuk instalasi lama, jalankan key:generate dan jwt:secret **hanya** apabila kunci belum ada. Jalankan db:seed hanya jika membutuhkan akun dan data demo (seeder asli mengatur ulang akun demo dan metadata media seed). Composer lock bawaan Modul 5 belum memuat paket JWT; langkah composer require memperbaruinya. Folder vendor tidak disertakan.

## 2. Akun demo lokal

| Role | Email | Password |
|---|---|---|
| user | demo@flipplay.test | demo-flipplay-123 |
| creator | creator@flipplay.test | Creator12345 |

Register selalu menghasilkan role user. Creator dapat dikelola melalui seeder sebelumnya. Jangan pakai akun seed ini untuk produksi.

## 3. Frontend dan konfigurasi

- `/` — katalog publik, pencarian, pagination, thumbnail dari API, tombol Masuk/Daftar atau Logout.
- `/register`, `/login` — form registrasi/login, pesan error per field dan loading.
- `/creator-studio` — route guard memeriksa token aktual lewat `/api/auth/me`, bukan sekadar role yang tersimpan; user dan guest diarahkan ke login. Backend tetap memeriksa JWT serta role pada semua endpoint creator.
- Token, user, role disimpan dalam localStorage agar mudah diperiksa saat demo; logout menghapus data tersebut setelah endpoint logout berhasil (atau sesi sudah tidak valid). Untuk produksi, penyimpanan JWT perlu ditinjau terhadap risiko XSS.
- Base URL terpusat: `FLIPPLAY_API_BASE_URL=/api` dalam .env, dibaca melalui config/flipplay.php. Frontend dan backend disajikan oleh Laravel pada origin yang sama. Jika backend terpisah, konfigurasi URL lengkap (mis. http://127.0.0.1:8000/api) dan `FLIPPLAY_ALLOWED_ORIGINS` di backend. Jalankan php artisan optimize:clear setelah mengubah .env.
- Upload thumbnail menggunakan FormData, tanpa header Content-Type manual; update menggunakan POST + _method PATCH. Gambar jpg/jpeg/png/webp hingga 10 MB; sesuaikan upload_max_filesize dan post_max_size pada php.ini bila diperlukan. URL cover diberikan MediaResource dan dapat dibuka di browser. Jalankan storage:link serta pastikan APP_URL benar.

## 4. Skenario demo (urut)

1. Buka halaman utama, klik Daftar, masukkan nama, email baru, password minimal 8 karakter dan konfirmasi. Tunjukkan error email duplikat atau password tidak cocok. Login sebagai user.
2. Periksa DevTools (F12 → Application → Local Storage → http://127.0.0.1:8000). Tunjukkan key token, role, user. Menu Creator Studio tidak muncul.
3. Ketik http://127.0.0.1:8000/creator-studio; user diarahkan ke login dengan pesan akses ditolak.
4. Login menggunakan akun creator. Menu Creator Studio muncul. Klik menu itu.
5. Klik Simpan konten saat field judul/genre/sinopsis kosong. Tampilkan respon 422 dan pesan field. Isi judul unik, jenis, genre, sinopsis, rating 0–10 dan jumlah episode/durasi/season/chapter/volume.
6. Pilih sample-upload/thumbnail-1.png sebagai cover. Klik Simpan konten. Tombol dinonaktifkan saat menunggu respons. Konten muncul di daftar.
7. Buka halaman utama; konten terbaru di urutan pertama. Klik cover untuk membuka URL file dari API.
8. Kembali ke Studio, klik Ubah; ubah rating/genre atau pilih cover baru lalu Simpan. Uji Hapus menggunakan konten demo yang baru dibuat, bukan data penting.
9. Di Studio buka DevTools dan hapus key token (Application → Local Storage). Tutup DevTools lalu tekan Simpan konten atau Hapus pada konten uji. Guard mengarahkan ke login dan menampilkan sesi berakhir. Alternatif, ubah token menjadi nilai invalid untuk melihat respon HTTP 401.
10. Login lagi, klik Logout. Cek localStorage; token/role/user hilang. Ketik URL Studio langsung; akses ditolak. Di Postman gunakan token lama untuk protected endpoint; harus HTTP 401.
11. Postman: import FlipPlay_Modul6_DEMO.postman_collection.json. Jalankan folder 00–06 berurutan; folder 05 upload perlu memilih file manual. Token dan ID otomatis tersimpan. Folder 00 mengecek endpoint katalog terbaru dan halaman frontend. Pengujian frontend sendiri dilakukan lewat browser.

## 5. Dokumentasi API dan perubahan

- [Dokumentasi endpoint](API_ENDPOINTS.md).
- [Daftar perubahan dan pemetaan rubrik](PERUBAHAN_MODUL6.md).
- Collection Modul 5 asli juga tetap tersedia.

## 6. Status verifikasi

Frontend diperiksa dengan JavaScript syntax check dan 8 unit test Node.js menggunakan mock API/DOM (semuanya lulus). Jalankan ulang dengan `node --test tests/frontend/api-client.test.cjs` jika Node.js tersedia (opsional). Percobaan browser headless tidak bisa dilanjutkan karena binary Chromium tidak tersedia; tampilan visual dan alur browser belum diverifikasi. PHP/Composer dan MySQL juga tidak tersedia pada mesin penyusunan, sehingga pengujian integrasi Laravel/JWT/MySQL sungguhan perlu dilakukan di Laragon memakai langkah di atas.

## 7. UAP — Media Rating Management

FlipPlay kini mempunyai fitur rating pribadi terpisah dari metadata rating katalog. Pengguna terautentikasi dapat memilih media dan memberi rating bulat 1–5 (Sangat Buruk, Buruk, Cukup, Baik, Sangat Baik), melihat daftar **Rating Saya**, mengubah, dan menghapus rating sendiri. Duplikat user-media ditolak. Tidak ada rata-rata/statistik/peringkat baru.

Jalankan `php artisan migrate` pada database yang sudah digunakan FlipPlay (jangan migrate:fresh). Buka katalog, login sebagai user, pilih nilai rating dan klik Beri rating. Buka menu Rating Saya untuk memperbarui atau menghapus rating. Route API menggunakan JWT:
- GET /api/ratings: daftar rating milik user aktif.
- POST /api/ratings: JSON media_id dan rating, HTTP 201.
- PATCH /api/ratings/{id}: JSON rating, HTTP 200.
- DELETE /api/ratings/{id}: HTTP 200.
- HTTP 401 untuk tanpa autentikasi, 403 untuk rating milik orang lain, 422 untuk nilai/duplikat tidak valid.

Panduan instalasi/update proyek, demo dan lokasi perubahan: [PANDUAN_UAP_RATING.md](PANDUAN_UAP_RATING.md). Import [Postman Collection UAP Rating](FlipPlay_UAP_Rating.postman_collection.json) dan jalankan request 01–21 berurutan. Pengujian integrasi di Laragon masih perlu dilakukan.
