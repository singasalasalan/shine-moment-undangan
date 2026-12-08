<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class NusantaraAdatSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            // 5 Adat Jawa
            ['slug' => 'jawa-keraton-yogya-3d', 'name' => 'Jawa Keraton Yogyakarta 3D', 'region' => 'Jawa', 'primary' => '#6D4C2F', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'jawa-solo-putri-3d', 'name' => 'Jawa Solo Putri 3D', 'region' => 'Jawa', 'primary' => '#4A3222', 'accent' => '#C59A4F', 'bg' => '#FAF6EC'],
            ['slug' => 'jawa-wayang-gunungan-3d', 'name' => 'Jawa Wayang Gunungan 3D', 'region' => 'Jawa', 'primary' => '#2C221E', 'accent' => '#E5B84B', 'bg' => '#F7EFE0'],
            ['slug' => 'jawa-pendopo-agung-3d', 'name' => 'Jawa Pendopo Agung 3D', 'region' => 'Jawa', 'primary' => '#5C4033', 'accent' => '#D2B16E', 'bg' => '#FDFBF7'],
            ['slug' => 'jawa-batik-parang-3d', 'name' => 'Jawa Batik Parang Kusumo 3D', 'region' => 'Jawa', 'primary' => '#7A5438', 'accent' => '#C89E47', 'bg' => '#FEFDFB'],

            // 5 Adat Sunda
            ['slug' => 'sunda-siger-kencana-3d', 'name' => 'Sunda Siger Kencana 3D', 'region' => 'Sunda', 'primary' => '#8D6034', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'sunda-priangan-royal-3d', 'name' => 'Sunda Priangan Royal 3D', 'region' => 'Sunda', 'primary' => '#2E5A44', 'accent' => '#D4AF37', 'bg' => '#FAF8F3'],
            ['slug' => 'sunda-kujang-heritage-3d', 'name' => 'Sunda Kujang Heritage 3D', 'region' => 'Sunda', 'primary' => '#5A4137', 'accent' => '#C59A4F', 'bg' => '#F9F5EB'],
            ['slug' => 'sunda-angklung-bamboo-3d', 'name' => 'Sunda Angklung Serenity 3D', 'region' => 'Sunda', 'primary' => '#4A654D', 'accent' => '#C89E47', 'bg' => '#FDFBF7'],
            ['slug' => 'sunda-mega-mendung-3d', 'name' => 'Sunda Mega Mendung 3D', 'region' => 'Sunda', 'primary' => '#1E3A5F', 'accent' => '#D4AF37', 'bg' => '#F8FAFC'],

            // 3 Adat Bali
            ['slug' => 'bali-agung-purana-3d', 'name' => 'Bali Agung Purana 3D', 'region' => 'Bali', 'primary' => '#7A1C1C', 'accent' => '#E5B84B', 'bg' => '#FDFBF7'],
            ['slug' => 'bali-payas-madya-3d', 'name' => 'Bali Payas Madya 3D', 'region' => 'Bali', 'primary' => '#8B5E2A', 'accent' => '#F0C75E', 'bg' => '#FAF6EC'],
            ['slug' => 'bali-uluwatu-cliff-3d', 'name' => 'Bali Uluwatu Cliff 3D', 'region' => 'Bali', 'primary' => '#61402C', 'accent' => '#D4AF37', 'bg' => '#FEFDFB'],

            // 3 Adat Minang
            ['slug' => 'minang-suntiang-emas-3d', 'name' => 'Minang Suntiang Emas 3D', 'region' => 'Minang', 'primary' => '#801818', 'accent' => '#E5B84B', 'bg' => '#FDFBF7'],
            ['slug' => 'minang-rumah-gadang-3d', 'name' => 'Minang Rumah Gadang 3D', 'region' => 'Minang', 'primary' => '#1F1A17', 'accent' => '#D4AF37', 'bg' => '#FAF6EC'],
            ['slug' => 'minang-songket-pandai-sikek-3d', 'name' => 'Minang Songket Pandai Sikek 3D', 'region' => 'Minang', 'primary' => '#991B1B', 'accent' => '#D2B16E', 'bg' => '#FEFDFB'],

            // 3 Adat Batak
            ['slug' => 'batak-ulos-ragidup-3d', 'name' => 'Batak Ulos Ragidup 3D', 'region' => 'Batak', 'primary' => '#7F1D1D', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'batak-toba-gorga-3d', 'name' => 'Batak Toba Gorga 3D', 'region' => 'Batak', 'primary' => '#1C1917', 'accent' => '#DC2626', 'bg' => '#FAF6EC'],
            ['slug' => 'batak-karo-tiga-rambu-3d', 'name' => 'Batak Karo Tiga Rambu 3D', 'region' => 'Batak', 'primary' => '#292524', 'accent' => '#E5B84B', 'bg' => '#FDFBF7'],

            // 3 Adat Melayu
            ['slug' => 'melayu-songket-diraja-3d', 'name' => 'Melayu Songket Diraja 3D', 'region' => 'Melayu', 'primary' => '#92400E', 'accent' => '#FBBF24', 'bg' => '#FEFDFB'],
            ['slug' => 'melayu-tanjak-deli-3d', 'name' => 'Melayu Tanjak Deli 3D', 'region' => 'Melayu', 'primary' => '#065F46', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'melayu-lancik-riau-3d', 'name' => 'Melayu Lancik Riau 3D', 'region' => 'Melayu', 'primary' => '#744D30', 'accent' => '#E5CD92', 'bg' => '#FAF6EC'],

            // 3 Adat Betawi
            ['slug' => 'betawi-ondel-kembang-kelapa-3d', 'name' => 'Betawi Kembang Kelapa 3D', 'region' => 'Betawi', 'primary' => '#9A3412', 'accent' => '#F59E0B', 'bg' => '#FDFBF7'],
            ['slug' => 'betawi-none-kebaya-3d', 'name' => 'Betawi None Kebaya 3D', 'region' => 'Betawi', 'primary' => '#991B1B', 'accent' => '#E5B84B', 'bg' => '#FAF6EC'],
            ['slug' => 'betawi-baba-encim-3d', 'name' => 'Betawi Baba Encim 3D', 'region' => 'Betawi', 'primary' => '#831843', 'accent' => '#D4AF37', 'bg' => '#FEFDFB'],

            // 3 Adat Palembang
            ['slug' => 'palembang-aesan-gede-3d', 'name' => 'Palembang Aesan Gede 3D', 'region' => 'Palembang', 'primary' => '#7F1D1D', 'accent' => '#E5B84B', 'bg' => '#FDFBF7'],
            ['slug' => 'palembang-aesan-paksangko-3d', 'name' => 'Palembang Aesan Paksangko 3D', 'region' => 'Palembang', 'primary' => '#881337', 'accent' => '#D4AF37', 'bg' => '#FAF6EC'],
            ['slug' => 'palembang-musi-royal-3d', 'name' => 'Palembang Musi Royal 3D', 'region' => 'Palembang', 'primary' => '#78350F', 'accent' => '#FCD34D', 'bg' => '#FEFDFB'],

            // 3 Adat Bugis
            ['slug' => 'bugis-baju-bodo-3d', 'name' => 'Bugis Baju Bodo 3D', 'region' => 'Bugis', 'primary' => '#991B1B', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'bugis-pinisi-royal-3d', 'name' => 'Bugis Pinisi Royal 3D', 'region' => 'Bugis', 'primary' => '#1E3A8A', 'accent' => '#E5B84B', 'bg' => '#F8FAFC'],
            ['slug' => 'bugis-lontara-heritage-3d', 'name' => 'Bugis Lontara Heritage 3D', 'region' => 'Bugis', 'primary' => '#61402C', 'accent' => '#C59A4F', 'bg' => '#FDFBF7'],

            // 3 Adat Makassar
            ['slug' => 'makassar-bunting-lompoa-3d', 'name' => 'Makassar Bunting Lompoa 3D', 'region' => 'Makassar', 'primary' => '#7A1C1C', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'makassar-losari-sunset-3d', 'name' => 'Makassar Losari Sunset 3D', 'region' => 'Makassar', 'primary' => '#92400E', 'accent' => '#E5CD92', 'bg' => '#FAF6EC'],
            ['slug' => 'makassar-sutra-sulawesi-3d', 'name' => 'Makassar Sutra Sulawesi 3D', 'region' => 'Makassar', 'primary' => '#581C87', 'accent' => '#E5B84B', 'bg' => '#FDFBF7'],

            // 3 Adat Lampung
            ['slug' => 'lampung-siger-pepadun-3d', 'name' => 'Lampung Siger Pepadun 3D', 'region' => 'Lampung', 'primary' => '#8D6034', 'accent' => '#E5B84B', 'bg' => '#FEFDFB'],
            ['slug' => 'lampung-tapis-saibatin-3d', 'name' => 'Lampung Tapis Saibatin 3D', 'region' => 'Lampung', 'primary' => '#7F1D1D', 'accent' => '#D4AF37', 'bg' => '#FDFBF7'],
            ['slug' => 'lampung-kain-tapis-3d', 'name' => 'Lampung Kain Tapis 3D', 'region' => 'Lampung', 'primary' => '#1F1A17', 'accent' => '#C59A4F', 'bg' => '#FAF6EC'],
        ];

        foreach ($themes as $theme) {
            Template::updateOrCreate(
                ['slug' => $theme['slug']],
                [
                    'name' => $theme['name'],
                    'category' => 'adat',
                    'thumbnail_path' => '/images/templates/alsa-royal-adat.jpeg',
                    'is_active' => true,
                    'default_design_json' => [
                        'palette' => 'alsa',
                        'region' => $theme['region'],
                        'is3d' => true,
                        'colors' => [
                            'primary' => $theme['primary'],
                            'accent' => $theme['accent'],
                            'background' => $theme['bg'],
                        ],
                        'weddingTitle' => 'The Wedding of Rama & Shinta',
                        'coverImage' => '/images/templates/ningrum/couple-3d.gif',
                        'couple' => [
                            'groom' => [
                                'nickname' => 'Rama',
                                'fullName' => 'Rama Wijaya, S.T.',
                                'father' => 'Bpk. Hendra Wijaya',
                                'mother' => 'Ibu Ratna Sari',
                            ],
                            'bride' => [
                                'nickname' => 'Shinta',
                                'fullName' => 'Shinta Dewi, S.E.',
                                'father' => 'Bpk. Surya Kusuma',
                                'mother' => 'Ibu Dewi Lestari',
                            ],
                        ],
                        'quote' => [
                            'text' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.',
                            'source' => 'QS. Ar-Rum: 21',
                        ],
                    ],
                ]
            );
        }
    }
}
