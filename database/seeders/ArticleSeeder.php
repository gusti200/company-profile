<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Tips Live TikTok untuk Kreator Baru', 'Mulailah dengan jadwal live yang konsisten, siapkan topik, dan interaksi aktif dengan penonton.'],
            ['Mengenal Fitur Stream Key', 'Stream Key memungkinkan kreator melakukan live dengan perangkat tambahan sesuai ketentuan platform.'],
        ];

        foreach ($items as [$title, $content]) {
            Article::firstOrCreate(
                ['slug' => Str::slug($title)],
                ['title' => $title, 'content' => $content, 'is_published' => true]
            );
        }
    }
}
