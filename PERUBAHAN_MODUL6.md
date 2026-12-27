# Perubahan Modul 6
| Ketentuan modul | Implementasi / file |
|---|---|
| Register, login, logout, JWT | resources/views/flipplay.blade.php; public/flipplay/app.js: initAuth, apiFetch, saveSession, logout |
| Role dan route guard | app.js: checkSession, boot, renderNav, loginRedirect; routes/web.php; middleware lama CheckRole |
| Integrasi data | app.js: loadCatalog, loadStudio, editMedia, deleteMedia, initStudio |
| File upload | app.js: FormData, preview, safeCover; MediaResource/StoreMediaRequest/MediaController lama |
| Loading dan error | app.js: busy, clearErrors, showErrors, notices, ApiError; loading list, logout/delete disabled |
| Konfigurasi dan dokumentasi | config/flipplay.php, config/cors.php, .env.example, README.md, API_ENDPOINTS.md, Postman Collection |

- Frontend baru: Blade + CSS + JavaScript tanpa framework tambahan agar mudah dijalankan di Laragon.
- API lama dipertahankan. Perubahan MediaController hanya menambahkan query sort=latest/oldest (default tetap id ascending) untuk memunculkan konten terbaru lebih dahulu.
- Model, migration, seed, AuthController, CheckRole, CheckOwner, API routes, upload original dipertahankan.
- Cache view dan session bawaan ZIP dibuang; tidak menghapus database pengguna.
- Modul 5 dan legacy Modul 1–4 tetap ada.
