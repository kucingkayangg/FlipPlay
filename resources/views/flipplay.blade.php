<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="api-base" content="{{ config('flipplay.api_base_url') }}">
    <title>FlipPlay — {{ ['catalog' => 'Katalog', 'login' => 'Masuk', 'register' => 'Daftar', 'studio' => 'Creator Studio', 'ratings' => 'Rating Saya'][$page] }}</title>
    <link rel="stylesheet" href="{{ asset('flipplay/style.css') }}">
    <script defer src="{{ asset('flipplay/app.js') }}"></script>
</head>
<body data-page="{{ $page }}">
    <header class="header">
        <div class="nav">
            <a class="logo" href="/">Flip<span>Play</span><i></i></a>
            <nav aria-label="Navigasi utama">
                <a href="/" @if($page === 'catalog') aria-current="page" @endif>Katalog</a>
                <a id="ratings-link" href="/my-ratings" hidden @if($page === 'ratings') aria-current="page" @endif>Rating Saya</a>
                <a id="studio-link" href="/creator-studio" hidden @if($page === 'studio') aria-current="page" @endif>Creator Studio</a>
            </nav>
            <div id="account" class="account"></div>
        </div>
    </header>
    <main class="container">
        <div id="notice" class="notice" role="status" aria-live="polite" hidden></div>
        @if($page === 'catalog')
        <section class="hero">
            <div class="hero-copy"><p class="eyebrow">ANIME · FILM · MANGA · DRAMA · NOVEL</p>
            <h1>Temukan cerita<br>favoritmu.</h1>
            <p>Jelajahi katalog hiburan FlipPlay, mulai dari layar hingga halaman.</p>
            <a class="btn primary" href="#catalog">Jelajahi katalog <span aria-hidden="true">↓</span></a></div>
            <div class="hero-art" aria-hidden="true"><div class="orbit orbit-1"></div><div class="orbit orbit-2"></div><div class="orbit orbit-3"></div><div class="hero-mark">F<span>P</span></div></div>
        </section>
        <section id="catalog">
            <div class="section-heading"><div><h2>Katalog media</h2><p id="catalog-count" class="muted"></p></div>
            <form id="search-form" class="search"><label class="sr-only" for="search">Cari judul</label><input id="search" placeholder="Cari judul media..." maxlength="255"><button class="btn" type="submit">Cari</button></form></div>
            <div id="catalog-list" class="media-grid" aria-live="polite"></div>
            <div id="catalog-pages" class="pagination"></div>
        </section>
        @elseif($page === 'login' || $page === 'register')
        <section class="auth-wrap">
            <div class="auth-intro"><p class="eyebrow">FLIPPLAY</p><h1>{{ $page === 'login' ? 'Selamat datang kembali.' : 'Mulai petualanganmu.' }}</h1><p>Anime, film, manga, drama dan light novel, dalam satu katalog.</p></div>
            <div class="panel auth-card">
                <h2>{{ $page === 'login' ? 'Masuk' : 'Buat akun' }}</h2>
                <p class="muted">{{ $page === 'login' ? 'Masuk menggunakan akun FlipPlay kamu.' : 'Akun baru memiliki role user.' }}</p>
                <form id="auth-form" novalidate>
                    @if($page === 'register')
                    <label for="name">Nama</label><input name="name" id="name" autocomplete="name" required><small class="field-error" data-error="name"></small>
                    @endif
                    <label for="email">Email</label><input name="email" id="email" type="email" autocomplete="email" required><small class="field-error" data-error="email"></small>
                    <label for="password">Password</label><input name="password" id="password" type="password" autocomplete="{{ $page === 'login' ? 'current-password' : 'new-password' }}" required><small class="field-error" data-error="password"></small>
                    @if($page === 'register')
                    <label for="password_confirmation">Konfirmasi password</label><input name="password_confirmation" id="password_confirmation" type="password" autocomplete="new-password" required><small class="field-error" data-error="password_confirmation"></small>
                    @endif
                    <div class="form-error" role="alert" hidden></div>
                    <button class="btn primary full" type="submit">{{ $page === 'login' ? 'Masuk' : 'Daftar' }}</button>
                </form>
                <p class="auth-switch">@if($page === 'login') Belum punya akun? <a href="/register">Daftar</a> @else Sudah punya akun? <a href="/login">Masuk</a> @endif</p>
            </div>
        </section>
        @elseif($page === 'ratings')
        <section>
            <div class="section-heading studio-heading">
                <div><h1>Rating Saya</h1><p class="muted">Lihat, ubah, dan hapus rating pribadi untuk media favoritmu.</p></div>
                <a class="btn primary" href="/#catalog">+ Beri rating di katalog</a>
            </div>
            <div id="my-ratings-list" class="panel" aria-live="polite">Memuat rating...</div>
        </section>
        @else
        <div id="studio-loading" class="loading" role="status">Memeriksa hak akses...</div>
        <section id="studio" hidden>
            <div class="section-heading studio-heading"><div><p class="eyebrow">CREATOR STUDIO</p><h1>Kelola katalog.</h1><p class="muted">Tambah, ubah, dan hapus konten FlipPlay.</p></div><button id="new-media" class="btn primary">+ Konten baru</button></div>
            <div class="studio-grid">
                <section class="panel">
                    <h2>Daftar konten</h2>
                    <p id="studio-count" class="muted"></p>
                    <div class="table-wrap"><table><thead><tr><th>Judul</th><th>Jenis</th><th>Rating</th><th>Aksi</th></tr></thead><tbody id="studio-list"></tbody></table></div>
                    <div id="studio-pages" class="pagination"></div>
                </section>
                <section class="panel">
                    <h2 id="form-title">Tambah konten</h2>
                    <form id="media-form" enctype="multipart/form-data" novalidate>
                        <label for="title">Judul</label><input id="title" name="title" required><small class="field-error" data-error="title"></small>
                        <div class="form-row">
                            <div><label for="type">Jenis</label><select id="type" name="type" required><option>Anime</option><option>Movie</option><option>Drama</option><option>Manga</option><option>Light Novel</option></select><small class="field-error" data-error="type"></small></div>
                            <div><label for="genre">Genre</label><input id="genre" name="genre" required><small class="field-error" data-error="genre"></small></div>
                        </div>
                        <label for="synopsis">Sinopsis</label><textarea id="synopsis" name="synopsis" rows="3" required></textarea><small class="field-error" data-error="synopsis"></small>
                        <div class="form-row">
                            <div><label for="rating">Rating (0–10)</label><input id="rating" name="rating" type="number" step="0.1" min="0" max="10" required><small class="field-error" data-error="rating"></small></div>
                            <div><label id="extra-label" for="extra_value">Jumlah episode</label><input id="extra_value" name="extra_value" type="number" min="1" step="1" required><small class="field-error" data-error="extra_value"></small></div>
                        </div>
                        <label for="thumbnail">Cover / gambar (opsional)</label><input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp"><small class="muted">JPG, PNG, WebP; maksimal 10 MB.</small><small class="field-error" data-error="thumbnail"></small>
                        <div id="cover-preview" hidden><img id="preview-img" alt="Pratinjau cover"></div>
                        <div class="form-error" role="alert" hidden></div>
                        <div class="form-actions"><button class="btn primary" type="submit">Simpan konten</button><button id="cancel-edit" class="btn" type="button" hidden>Batal</button></div>
                    </form>
                </section>
            </div>
        </section>
        @endif
    </main>
    <footer><div class="container footer-inner"><a class="logo" href="/">Flip<span>Play</span></a><span>Katalog hiburan digital</span></div></footer>
</body>
</html>
