# FlipPlay DEMO Modul 5 — Lanjutan Modul 4

## Instalasi (Windows / Laragon)
1. Extract ZIP. Buka folder yang langsung berisi `artisan` dan `composer.json` di VS Code.
2. Laragon Start All. Buat database MySQL `flipplay_modul5` melalui HeidiSQL: `CREATE DATABASE IF NOT EXISTS flipplay_modul5;`
3. `php -v` (modul meminta >=8.3; opsi PHP 8.2 menggunakan JWT 2.8.3). `php -m | Select-String sodium`. Jika kosong, buka `notepad (php -r "echo php_ini_loaded_file();")` dan aktifkan `extension=sodium`.
4. `Copy-Item .env.example .env` hanya jika .env belum ada. Sesuaikan DB_PASSWORD / port jika berbeda. Untuk penggunaan lokal, CACHE_STORE=file dan JWT_BLACKLIST_ENABLED=true.
5. Jalankan `powershell -ExecutionPolicy Bypass -File .\SETUP.ps1` atau manual di bawah.
6. `php artisan serve` dan buka http://127.0.0.1:8000/api/media.

### Manual (perintah satu per satu)
```
composer install
composer require php-open-source-saver/jwt-auth:2.8.3 --with-all-dependencies
php artisan key:generate
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
php artisan optimize:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Jangan ulang generate key atau JWT secret pada instalasi yang sudah dipakai. composer.lock asli dipertahankan; langkah composer require wajib untuk memasang JWT dan memperbarui lock. Vendor sengaja tidak disertakan.

## Akun lokal
Creator: creator@flipplay.test / Creator12345
User seed lama: demo@flipplay.test / demo-flipplay-123
Register melalui Postman juga membuat user baru. Role dari body register diabaikan, role default user.

## Postman
Import `FlipPlay_Modul5_DEMO.postman_collection.json`. Jalankan folder 01-06 berurutan; token dan ID otomatis tersimpan. Pada folder 05 pilih file lokal dari sample-upload secara manual. Jangan menambahkan Content-Type manual untuk multipart. Buka thumbnail_url pada browser sebelum menghapus media. Untuk upload 10MB pastikan PHP upload_max_filesize >=10M dan post_max_size >10M. PATCH file menggunakan POST + _method=PATCH.

## Pemetaan rubrik
- JWT: User model, AuthController, RegisterRequest, LoginRequest, config/auth.php
- Middleware: routes/api.php, bootstrap/app.php; request tanpa token 401 bahkan tanpa Accept JSON.
- RBAC: migration role, CreatorSeeder, CheckRole. User biasa 403.
- Studio: GET/POST /api/creator/media, GET/PATCH/DELETE /api/creator/media/{media}. Creator mengelola seluruh katalog.
- Upload: StoreMediaRequest, MediaController, MediaResource, migration thumbnail_path. Disk public, thumbnail_url; gambar lama dihapus saat update/delete.
- Modul 4: relasi belongsToMany, attach/detach, search/pagination, CRUD dipertahankan. Pengelolaan user hanya creator; detail user dan koleksi hanya pemilik. Public catalog tidak menampilkan email pengguna. Endpoint write lama /api/media tetap ada khusus creator.
- Postman: 37 skenario, status target dan assertions.

## Catatan
Kode berangkat dari ZIP Modul 4 asli. Database SQLite lama, .env lama dan vendor tidak dibundel; gunakan database baru atau backup data lama terlebih dahulu. Test Modul 4 lama diarsipkan karena mengasumsikan akses tanpa autentikasi. Legacy modul 1-3 dipertahankan. Uji runtime JWT/MySQL belum dilakukan di lingkungan penyusunan. Jangan gunakan akun seed ini di produksi.
