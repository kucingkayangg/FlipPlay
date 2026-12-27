# FlipPlay - Demo Modul 1 + Modul 2 (SATU PROJECT)

Project ini sengaja dibuat **satu project dan satu `index.html`** karena FlipPlay pada Modul 1 adalah fondasi yang dilanjutkan pada Modul 2.

## Struktur

```text
flipplay-demo-modul1-modul2-final/
├── README.md
└── src/
    ├── index.html
    ├── script.js
    └── assets/
        ├── hero.svg
        ├── anime.svg
        ├── drama.svg
        ├── manga.svg
        └── novel.svg
```

## Menjalankan
1. Buka folder project di VS Code.
2. Pastikan ekstensi **Live Server** terpasang.
3. Buka `src/index.html`.
4. Klik kanan -> **Open with Live Server**.
5. Internet diperlukan untuk Tailwind CDN dan public API pada The Vibe Grid.

## Demo Modul 1
- HTML semantik: header, nav, main, section, article, form, footer.
- Tailwind CSS.
- Navbar.
- Hero section.
- Content section.
- Contact form.
- Footer.
- Responsive desktop/tablet/mobile memakai `sm:`, `md:`, `lg:`, `xl:`.

## Demo Modul 2
- The Vibe Grid.
- Public API menggunakan Fetch API GET.
- Loading state.
- Error state.
- Rendering data menjadi grid card.
- Unified Search real-time (`input`).
- Aura-Based Discovery (`click`).
- Template literal.
- Array methods: `map()`, `filter()`, `some()`, `forEach()`.
- Pemeriksaan `response.ok` dan `try/catch`.

## Catatan API
PDF Modul 2 menyebut Jikan API sebagai **contoh**. Public Jikan API dihentikan pada Oktober 2026, sehingga project menggunakan Tenrai API (`https://api.tenrai.org/v1/anime?limit=24`) yang mengikuti skema Jikan v4 agar demo Fetch API tetap dapat dijalankan.


## Pengujian Loading dan Error State (Demo Modul 2)

- Saat halaman dibuka atau tombol **Muat Ulang Data** diklik, card lama dikosongkan dan **Loading media...** ditampilkan minimal 1,5 detik.
- Jika Fetch API berhasil, loading hilang dan card API tampil. Search dan tombol Aura aktif.
- Untuk menguji error: buka website saat internet masih aktif, lalu matikan internet dan klik **Muat Ulang Data**. Request memakai `cache: "no-store"`, sehingga Fetch benar-benar mencoba API. Jika gagal, loading hilang dan **Data gagal diambil** tampil. Search/Aura dinonaktifkan karena belum ada data.
- Nyalakan internet kembali lalu klik **Coba Lagi** untuk mengambil data kembali.
