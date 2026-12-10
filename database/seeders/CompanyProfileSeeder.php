<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::count() === 0) {
            CompanyProfile::create([
                'name'    => 'RICH Entertainment',
                'tagline' => 'Solusi Pengembangan untuk Live Anda',
                'about'   => 'RICH Entertainment merupakan agensi TikTok resmi yang didirikan pada tahun 2022.',
                'vision'  => 'Menjadi agensi TikTok yang independen di Indonesia.',
                'mission' => 'Memberikan layanan terbaik dan berkualitas, inovatif, dan berorientasi pada kebutuhan kreator.',
            ]);
        }
    }
}
