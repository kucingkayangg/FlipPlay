# FlipPlay — Project Berkelanjutan Demo Modul 1, 2, dan 3

Project ini melanjutkan studi kasus FlipPlay dari Modul 1 dan Modul 2. Folder `src/` mempertahankan website FlipPlay (HTML semantik, Tailwind CSS, JavaScript, The Vibe Grid, dan Fetch API). Modul 3 menambahkan prototype backend menggunakan PHP OOP pada folder `backend/`.

## Struktur project

```text
flipplay-demo-modul1-modul2-modul3/
├── README.md
├── README-modul1-2.md
├── src/                         # Website Demo Modul 1 + Modul 2
│   ├── index.html
│   ├── script.js
│   └── assets/
└── backend/                     # Demo Modul 3: PHP OOP (CLI)
    ├── index.php                # Entry point simulasi
    └── src/
        ├── Models/
        │   ├── Media.php        # Parent class
        │   ├── Anime.php        # Child class
        │   ├── Movie.php        # Child class
        │   ├── Drama.php        # Child class
        │   ├── Manga.php        # Child class
        │   ├── LightNovel.php   # Child class
        │   └── User.php
        └── Services/
            └── MediaLibrary.php
```

## Cara menjalankan Demo Modul 1 dan 2

1. Buka folder project ini di VS Code.
2. Pastikan ekstensi Live Server terpasang.
3. Buka `src/index.html`.
4. Klik kanan, lalu pilih **Open with Live Server**.
5. Internet diperlukan untuk Tailwind CDN dan pengambilan data public API pada The Vibe Grid.

## Cara menjalankan Demo Modul 3

Demo Modul 3 sesuai modul dijalankan melalui **Terminal/Command Line**, bukan melalui browser. Tidak perlu membuat halaman HTML baru untuk demo ini.

1. Pastikan PHP 8.x sudah terpasang.
2. Buka folder project di VS Code.
3. Buka Terminal (Ctrl + `).
4. Masuk ke folder backend:

   ```bash
   cd backend
   ```

5. Jalankan simulasi:

   ```bash
   php index.php
   ```

   Alternatif dari folder utama project:

   ```bash
   php backend/index.php
   ```

6. Ikuti menu yang muncul di terminal. Ketik nomor menu, lalu tekan Enter.

Jika perintah `php` tidak dikenali di Windows dan kamu menggunakan XAMPP, jalankan dengan lokasi PHP XAMPP:

```powershell
C:\xampp\php\php.exe index.php
```

Pastikan terminal sedang berada di folder `backend` saat menjalankan perintah tersebut.

## Fitur simulasi backend FlipPlay

1. Menampilkan semua media yang tersedia.
2. Mencari media berdasarkan judul.
3. Menampilkan detail media berdasarkan ID.
4. Menambahkan media baru ke library.
5. Menambahkan media dari library ke koleksi pengguna.
6. Menampilkan koleksi media milik pengguna.

Data awal merupakan data contoh yang disimpan sementara di memory program. Demo ini berfokus pada penerapan OOP, sehingga belum menggunakan database dan tidak mengubah cara kerja website Modul 1–2.

## Pemetaan ketentuan Demo Modul 3

| Ketentuan pada modul | Implementasi dalam project |
|---|---|
| Minimal tiga class | `Media`, `Anime`, `Movie`, `Drama`, `Manga`, `LightNovel`, `User`, `MediaLibrary` |
| Constructor `__construct` | Digunakan pada setiap class model dan service |
| Property dan method | Property data media, pengguna, dan library; method getter, pencarian, penambahan, dan detail |
| Access modifier | `private`, `protected`, dan `public` digunakan sesuai kebutuhan |
| Inheritance atau struktur class rapi | `Anime`, `Movie`, `Drama`, `Manga`, dan `LightNovel` mewarisi `Media` |
| Type hinting dan return type | Parameter dan nilai kembalian method diberi tipe |
| Namespace | `FlipPlay\\Models` dan `FlipPlay\\Services` |
| `index.php` sebagai entry point | `backend/index.php` menjalankan simulasi terminal |

## Contoh alur saat presentasi

- Pilih menu `1` untuk menampilkan daftar media.
- Pilih menu `2`, lalu cari `One Piece` untuk menunjukkan fitur pencarian.
- Pilih menu `3`, masukkan ID `1` untuk menampilkan detail media.
- Pilih menu `5`, masukkan ID `1` untuk menambahkan One Piece ke koleksi pengguna.
- Pilih menu `6` untuk melihat koleksi pengguna.
- Pilih menu `4` untuk mencoba menambahkan media baru ke library.

## Catatan

- Demo Modul 3 menggunakan PHP murni tanpa framework, sesuai catatan modul.
- Website Modul 1–2 tetap berada di `src/index.html`; simulasi PHP Modul 3 memiliki entry point sendiri di `backend/index.php` karena modul meminta satu file utama `index.php` untuk simulasi CLI.
- Isi library dan koleksi pengguna akan kembali ke data awal ketika program dijalankan ulang karena belum menggunakan database atau penyimpanan permanen.
