<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CreatorSeeder::class);
        User::updateOrCreate(['email' => 'demo@flipplay.test'], [
            'name' => 'Pengguna FlipPlay',
            'password' => 'demo-flipplay-123',
        ]);
        foreach ([
            ['title' => 'One Piece', 'type' => 'Anime', 'genre' => 'Adventure', 'synopsis' => 'Petualangan Luffy dan kru Topi Jerami mencari harta karun legendaris.', 'rating' => 9.0, 'extra_value' => 1100],
            ['title' => "Frieren: Beyond Journey's End", 'type' => 'Anime', 'genre' => 'Fantasy', 'synopsis' => 'Perjalanan Frieren memahami arti waktu dan hubungan setelah petualangan pahlawan.', 'rating' => 9.3, 'extra_value' => 28],
            ['title' => 'Your Name', 'type' => 'Movie', 'genre' => 'Romance', 'synopsis' => 'Dua remaja secara misterius saling bertukar tubuh dan berusaha menemukan satu sama lain.', 'rating' => 8.8, 'extra_value' => 107],
            ['title' => 'Midnight Letters', 'type' => 'Drama', 'genre' => 'Drama', 'synopsis' => 'Kisah hubungan dan rahasia yang terungkap melalui surat-surat pada tengah malam.', 'rating' => 8.2, 'extra_value' => 1],
            ['title' => 'Blue Lock', 'type' => 'Manga', 'genre' => 'Sports', 'synopsis' => 'Para pemain sepak bola bersaing untuk menjadi striker terbaik Jepang.', 'rating' => 8.5, 'extra_value' => 300],
            ['title' => 'The Last Bookmark', 'type' => 'Light Novel', 'genre' => 'Fantasy', 'synopsis' => 'Seorang pembaca menemukan dunia misterius di balik buku terakhir yang ia baca.', 'rating' => 8.1, 'extra_value' => 5],
        ] as $row) {
            Media::updateOrCreate(['title' => $row['title']], $row);
        }
    }
}
