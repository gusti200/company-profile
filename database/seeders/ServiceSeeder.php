<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Komunikasi Harian', 'Komunikasi', 'Membantu mengatasi masalah, pada setiap kreator yang sudah bergabung.', true],
            ['Unlock Stream Key', 'Fitur', 'Membuka sebuah Fitur Stream Key untuk kreator yang sudah tergabung.', true],
            ['Keamanan Akun Kreator', 'Safety', 'Menjaga akun para kreator dari Pelanggaran maupun pembatasan.', true],
            ['PK Resmi', 'Benefit', 'Membantu mencarikan lawan PK dari agensi lain.', false],
            ['Event Resmi TikTok', 'Event', 'Mengadakan event resmi yang di selenggarakan oleh TikTok.', false],
            ['Tabel Bonus Komisi', 'Bonus', 'Memberikan bonus komisi, kepada setiap talent yang mencapai tabel bonus.', false],
            ['Menaikan Impresi Algoritma Akun', 'Benefit', 'Membantu mengembangkan algoritma akun para kreator, agar live semakin ramai.', false],
            ['Promosi Live', 'Bonus', 'Memberikan kupon promosi live kepada kreator yang aktif melakukan ive.', false],
            ['Konsultasi Transformasi Digital', 'Konsultasi', 'Pendampingan strategi perkembangan live TikTok.', false],
            ['Support Gift', 'Bonus', 'Memberiikan support gift kepada kreator yang mencapai tabel bonus.', false],
        ];

        foreach ($data as $i => [$name, $cat, $desc, $feat]) {
            Service::create([
                'name'        => $name,
                'slug'        => Str::slug($name),
                'category'    => $cat,
                'description' => $desc,
                'image'       => 'images/services/service-' . ($i + 1) . '.jpg',
                'is_featured' => $feat,
            ]);
        }
    }
}
