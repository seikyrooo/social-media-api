<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        [$andi, $budi, $citra] = array_map(fn ($name) => User::create([
            'name' => ucfirst($name),
            'email' => "$name@example.com",
            'password' => 'password',
        ]), ['andi', 'budi', 'citra']);

        $post = $andi->posts()->create(['content' => 'Tugas basis data akhirnya selesai. Ternyata normalisasi tidak seseram itu.']);
        $post->likes()->attach([$budi->id, $citra->id]);
        $post->comments()->create(['user_id' => $budi->id, 'comment' => 'Boleh lihat punyamu? Aku masih bingung di bentuk ketiga.']);
        $post->comments()->create(['user_id' => $andi->id, 'comment' => 'Boleh, besok aku bawa laptop.']);

        $post = $citra->posts()->create(['content' => 'Hujan dari pagi, jadi kopi ketiga hari ini.', 'image_url' => 'https://placehold.co/300']);
        $post->likes()->attach($andi);
        $post->comments()->create(['user_id' => $andi->id, 'comment' => 'Awas tidak bisa tidur.']);

        $budi->posts()->create(['content' => 'Ada yang jual kursi kerja bekas di sekitar kampus?']);

        foreach ([
            [$budi, $andi, 'Besok jadi belajar bareng?'],
            [$andi, $budi, 'Jadi, jam 7 di perpustakaan.'],
            [$budi, $andi, 'Oke, aku ajak Citra juga ya.'],
        ] as [$sender, $receiver, $message]) {
            Message::create(['sender_id' => $sender->id, 'receiver_id' => $receiver->id, 'message' => $message]);
        }
    }
}
