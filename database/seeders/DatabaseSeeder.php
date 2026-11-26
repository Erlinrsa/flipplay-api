<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Erlin', 'email' => 'erlin@example.com']);
        User::factory()->create(['name' => 'Budi', 'email' => 'budi@example.com']);

        Media::create([
            'title' => 'Inception',
            'type' => 'movie',
            'year' => 2010,
            'genre' => 'Sci-Fi',
            'creator' => 'Christopher Nolan',
        ]);

        Media::create([
            'title' => 'Interstellar',
            'type' => 'movie',
            'year' => 2014,
            'genre' => 'Sci-Fi',
            'creator' => 'Christopher Nolan',
        ]);

        Media::create([
            'title' => 'Bohemian Rhapsody',
            'type' => 'music',
            'year' => 1975,
            'genre' => 'Rock',
            'creator' => 'Queen',
        ]);
    }
}