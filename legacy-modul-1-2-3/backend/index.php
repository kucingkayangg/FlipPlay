<?php
declare(strict_types=1);

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Models\Media;
use FlipPlay\Models\Movie;
use FlipPlay\Models\User;
use FlipPlay\Services\MediaLibrary;

require_once __DIR__ . '/src/Models/Media.php';
require_once __DIR__ . '/src/Models/Anime.php';
require_once __DIR__ . '/src/Models/Movie.php';
require_once __DIR__ . '/src/Models/Drama.php';
require_once __DIR__ . '/src/Models/Manga.php';
require_once __DIR__ . '/src/Models/LightNovel.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Services/MediaLibrary.php';

function ask(string $message): string
{
    echo $message;
    $answer = fgets(STDIN);
    return trim($answer === false ? '' : $answer);
}

function askRequired(string $message): string
{
    do {
        $value = ask($message);
        if ($value === '') {
            echo "Input tidak boleh kosong.\n";
        }
    } while ($value === '');

    return $value;
}

function askPositiveInt(string $message): int
{
    while (true) {
        $value = filter_var(ask($message), FILTER_VALIDATE_INT);
        if ($value !== false && $value > 0) {
            return $value;
        }
        echo "Masukkan angka bulat lebih dari 0.\n";
    }
}

function askRating(): float
{
    while (true) {
        $value = str_replace(',', '.', ask('Rating (0-10): '));
        if (is_numeric($value) && (float) $value >= 0 && (float) $value <= 10) {
            return (float) $value;
        }
        echo "Rating harus berupa angka dari 0 sampai 10.\n";
    }
}

/** @param Media[] $items */
function showMediaList(array $items): void
{
    if ($items === []) {
        echo "Belum ada media yang ditemukan.\n";
        return;
    }

    echo "\n================ DAFTAR MEDIA ================\n";
    foreach ($items as $item) {
        echo sprintf(
            "ID: %-3d | %-10s | %-35s | Rating: %.1f/10\n",
            $item->getId(),
            $item->getType(),
            $item->getTitle(),
            $item->getRating()
        );
    }
    echo "================================================\n";
}

function showMediaDetail(Media $media): void
{
    echo "\n================ DETAIL MEDIA ================\n";
    echo $media->getDetail() . "\n";
    echo "================================================\n";
}

function addNewMedia(MediaLibrary $library): void
{
    echo "\nPilih jenis media yang ingin ditambahkan:\n";
    echo "1. Anime\n2. Movie\n3. Drama\n4. Manga\n5. Light Novel\n";
    $type = ask('Pilihan jenis media: ');

    $id = $library->getNextId();
    $title = askRequired('Judul media: ');
    $genre = askRequired('Genre: ');
    $synopsis = askRequired('Sinopsis singkat: ');
    $rating = askRating();

    try {
        $media = match ($type) {
            '1' => new Anime($id, $title, $genre, $synopsis, $rating, askPositiveInt('Jumlah episode: ')),
            '2' => new Movie($id, $title, $genre, $synopsis, $rating, askPositiveInt('Durasi (menit): ')),
            '3' => new Drama($id, $title, $genre, $synopsis, $rating, askPositiveInt('Jumlah season: ')),
            '4' => new Manga($id, $title, $genre, $synopsis, $rating, askPositiveInt('Jumlah chapter: ')),
            '5' => new LightNovel($id, $title, $genre, $synopsis, $rating, askPositiveInt('Jumlah volume: ')),
            default => null,
        };

        if ($media === null) {
            echo "Pilihan jenis media tidak tersedia. Data tidak ditambahkan.\n";
            return;
        }

        if ($library->addMedia($media)) {
            echo "Media '{$media->getTitle()}' berhasil ditambahkan ke library FlipPlay.\n";
        } else {
            echo "Media gagal ditambahkan karena ID sudah digunakan.\n";
        }
    } catch (InvalidArgumentException $error) {
        echo "Data tidak valid: {$error->getMessage()}\n";
    }
}

function addMediaToUserCollection(MediaLibrary $library, User $user): void
{
    showMediaList($library->getAllMedia());
    $id = askPositiveInt("Masukkan ID media yang ingin ditambahkan ke koleksi {$user->getName()}: ");
    $media = $library->findById($id);

    if ($media === null) {
        echo "Media dengan ID {$id} tidak ditemukan di library.\n";
        return;
    }

    if ($user->addToCollection($media)) {
        echo "'{$media->getTitle()}' berhasil ditambahkan ke koleksi {$user->getName()}.\n";
    } else {
        echo "Media tersebut sudah ada di koleksi {$user->getName()}.\n";
    }
}

function showMenu(string $userName): void
{
    echo "\n=============== FLIPPLAY BACKEND ===============\n";
    echo "Pengguna: {$userName}\n";
    echo "1. Tampilkan semua media\n";
    echo "2. Cari media berdasarkan judul\n";
    echo "3. Tampilkan detail media\n";
    echo "4. Tambahkan media ke library\n";
    echo "5. Tambahkan media ke koleksi pengguna\n";
    echo "6. Tampilkan koleksi pengguna\n";
    echo "0. Keluar\n";
    echo "================================================\n";
}

$library = new MediaLibrary([
    new Anime(1, 'One Piece', 'Adventure', 'Petualangan Luffy dan kru Topi Jerami mencari harta karun legendaris.', 9.0, 1100),
    new Anime(2, 'Frieren: Beyond Journey\'s End', 'Fantasy', 'Perjalanan Frieren memahami arti waktu dan hubungan setelah petualangan pahlawan.', 9.3, 28),
    new Movie(3, 'Your Name', 'Romance', 'Dua remaja secara misterius saling bertukar tubuh dan berusaha menemukan satu sama lain.', 8.8, 107),
    new Drama(4, 'Midnight Letters', 'Drama', 'Kisah hubungan dan rahasia yang terungkap melalui surat-surat pada tengah malam.', 8.2, 1),
    new Manga(5, 'Blue Lock', 'Sports', 'Para pemain sepak bola bersaing untuk menjadi striker terbaik Jepang.', 8.5, 300),
    new LightNovel(6, 'The Last Bookmark', 'Fantasy', 'Seorang pembaca menemukan dunia misterius di balik buku terakhir yang ia baca.', 8.1, 5),
]);

$userName = ask('Masukkan nama pengguna [Pengguna FlipPlay]: ');
if ($userName === '') {
    $userName = 'Pengguna FlipPlay';
}
$user = new User($userName);

while (true) {
    showMenu($user->getName());
    $choice = ask('Pilih menu (0-6): ');

    switch ($choice) {
        case '1':
            showMediaList($library->getAllMedia());
            break;

        case '2':
            $keyword = askRequired('Masukkan judul atau kata kunci: ');
            showMediaList($library->findByTitle($keyword));
            break;

        case '3':
            $id = askPositiveInt('Masukkan ID media: ');
            $media = $library->findById($id);
            if ($media === null) {
                echo "Media dengan ID {$id} tidak ditemukan.\n";
            } else {
                showMediaDetail($media);
            }
            break;

        case '4':
            addNewMedia($library);
            break;

        case '5':
            addMediaToUserCollection($library, $user);
            break;

        case '6':
            echo "\nKoleksi milik {$user->getName()}:\n";
            showMediaList($user->getCollection());
            break;

        case '0':
            echo "Terima kasih telah menggunakan simulasi backend FlipPlay.\n";
            exit(0);

        default:
            echo "Pilihan tidak valid. Silakan pilih menu 0 sampai 6.\n";
    }
}
