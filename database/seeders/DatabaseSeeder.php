<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

// Written out instead of made with factories, because the image leaves out
// Faker and the seeder has to run in it.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        [$andi, $budi, $citra] = array_map(fn ($name) => User::create([
            'name' => ucfirst($name),
            'email' => "$name@example.com",
            'password' => 'password',
        ]), ['andi', 'budi', 'citra']);

        $post = $andi->posts()->create([
            'title' => 'Hari pertama pakai Laravel',
            'body' => 'Ternyata route model binding enak sekali. Cukup tulis {post} di route, controller langsung dapat post-nya, dan kalau tidak ada otomatis 404.',
        ]);
        $this->comment($post, $budi, 'Tunggu sampai kenal policy, lebih enak lagi.');
        $this->comment($post, $andi, 'Itu bab besok.');

        $post = $citra->posts()->create([
            'title' => 'Nasi goreng anak kos',
            'body' => 'Nasi semalam, dua siung bawang putih, kecap, dan satu telur. Wajannya harus benar-benar panas sebelum nasi masuk, kalau tidak hasilnya lembek.',
        ]);
        $this->comment($post, $andi, 'Tambah sedikit terasi, coba deh.');

        $budi->posts()->create([
            'title' => 'Cari teman lari pagi',
            'body' => 'Tiap Sabtu jam enam, lima kilometer, santai saja. Kalau mau ikut, tulis di komentar.',
        ]);
    }

    private function comment(Post $post, User $user, string $body): void
    {
        $post->comments()->make(['body' => $body])->user()->associate($user)->save();
    }
}
