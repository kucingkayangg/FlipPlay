# UAP — Media Rating Management

## Jika FlipPlay Modul 6 kamu sudah berjalan (disarankan)
1. Backup folder project dan database. Ekstrak ZIP ini ke folder sementara.
2. Salin isi folder FlipPlay_Modul6 dalam ZIP ke folder utama project lama (yang berisi artisan), pilih replace untuk file yang sama. Jangan menghapus .env, vendor, atau folder .git milik project lama. ZIP tidak menyertakan ketiganya. Karena composer.json dan composer.lock bawaan ZIP Modul 6 belum memuat JWT, **jangan timpa composer.json dan composer.lock dari project lama yang sudah berhasil di-setup**. Cara paling aman: salin hanya file pada daftar perubahan di bawah, termasuk file-file baru.
3. Start All di Laragon. Di terminal VS Code pada project lama:

    php artisan optimize:clear
    php artisan migrate
    php artisan serve

   Tidak perlu migrate:fresh atau membuat database baru. Migration membuat tabel ratings tanpa menghapus data lama.
4. Buka http://127.0.0.1:8000 dan login dengan akun user.

## Jika menggunakan folder baru
Ikuti setup Modul 6 dalam README: buat database jika belum ada, salin .env lama (jangan generate ulang key yang sudah ada) atau gunakan .env.example untuk konfigurasi database lokal. Jalankan PowerShell:

    powershell -ExecutionPolicy Bypass -File .\SETUP.ps1 -SkipSeed
    php artisan serve

Jika database benar-benar kosong dan belum memiliki media ataupun akun demo, gunakan SETUP.ps1 tanpa -SkipSeed. Pastikan PHP 8.3+ dengan sodium sesuai README Modul 6. Folder vendor memang tidak disertakan.

## Demo frontend
- Login sebagai user. Di kartu media katalog pilih 1–5, klik Beri rating. Nilai yang sama tidak dapat dibuat lagi untuk kombinasi user-media.
- Menu Rating Saya menampilkan rating pribadi. Ubah pilihan, klik Simpan perubahan. Klik Hapus dan konfirmasi untuk menghapus rating.
- Login sebagai akun lain, buka Rating Saya. Data user pertama tidak muncul.
- Rating lama pada katalog (0–10) dan Creator Studio tetap merupakan metadata media; tidak dihitung dari rating pribadi. Tidak ada rata-rata, statistik, atau peringkat baru.

## Demo Postman
Import FlipPlay_UAP_Rating.postman_collection.json. Jalankan request 01–21 berurutan (atau Collection Runner). Katalog harus memiliki minimal satu media. Untuk database kosong, seed hanya jika memang diperlukan. Collection membuat dua akun uji unik dan menyimpan token, media ID serta rating ID otomatis. Rating uji dibersihkan pada akhir; akun tetap tersimpan.

| HTTP | Kondisi |
| --- | --- |
| 201 | Beri rating berhasil |
| 200 | Lihat, ubah, hapus berhasil |
| 401 | JWT tidak tersedia/tidak valid |
| 403 | Ubah/hapus rating milik orang lain |
| 422 | Rating tidak valid/duplikat/media tidak ada |
| 404 | ID rating tidak ditemukan |

Body POST: {"media_id": 1, "rating": 4} (ganti media_id sesuai katalog).
Body PATCH: {"rating": 5}. Gunakan angka JSON bulat, bukan string atau desimal.
Header: Accept: application/json; Authorization: Bearer TOKEN; Content-Type: application/json untuk POST/PATCH.

## Daftar perubahan (salin file berikut ke project lama sesuai path)
- database/migrations/2026_12_28_000001_create_ratings_table.php (baru)
- app/Models/Rating.php (baru)
- app/Models/User.php, app/Models/Media.php (relasi hasMany)
- app/Http/Controllers/RatingController.php (baru)
- routes/api.php, routes/web.php (route)
- resources/views/flipplay.blade.php (menu/halaman)
- public/flipplay/app.js, public/flipplay/style.css (frontend)
- FlipPlay_UAP_Rating.postman_collection.json (baru)
- tests/Feature/RatingManagementTest.php (baru), tests/frontend/api-client.test.cjs (tambahan test)
- README.md, PANDUAN_UAP_RATING.md (dokumentasi)

## Penjelasan saat demo
JWT middleware memverifikasi token. Controller mengambil identitas dari request->user(). Migration membuat foreign key user_id/media_id dengan cascade delete dan unique gabungan untuk memastikan satu rating per media untuk tiap pengguna. Validasi request menolak angka di luar 1–5 dan input user_id, serta duplikat. List disaring lewat relasi ratings milik user; update dan delete melakukan checkOwner sebelum mengubah data. Frontend memanggil API dengan JWT dari localStorage. Tidak ada penghitungan agregat.

## Status pengujian
JavaScript syntax check dan 10 unit test API client/route guard (termasuk 2 pengujian rating) lulus. PHP/Composer/MySQL tidak tersedia pada lingkungan penyusunan; migration, API, Postman dan frontend browser perlu diuji pada Laragon. Feature test Laravel disertakan, jalankan dengan php artisan test --filter=RatingManagementTest jika SQLite PHP tersedia. Tidak ada klaim hasil integrasi aktual sebelum dijalankan.

## Push hasil UAP
Jika memakai folder project lama yang sudah punya .git:
    git status
    git add .
    git commit -m "Add UAP media rating management"
    git push
Jangan unggah .env atau vendor; cek git check-ignore .env vendor/ sebelum push.
