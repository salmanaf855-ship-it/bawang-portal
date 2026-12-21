<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Price;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============ ADMIN USER ============
        User::updateOrCreate(
            ['email' => 'admin@bawanggemuk.id'],
            [
                'name'     => 'Admin Bawang Gemuk',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // ============ PRODUK ============
        Product::updateOrCreate(
            ['slug' => 'bawang-merah-konsumsi'],
            [
                'name' => 'Bawang Merah Konsumsi',
                'category' => 'Bawang Konsumsi',
                'description' => 'Bawang merah untuk kebutuhan perdagangan, pedagang, distributor, dan pembeli.',
                'is_active' => true,
                'order' => 1,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'benih-bawang-merah'],
            [
                'name' => 'Benih Bawang Merah',
                'category' => 'Benih',
                'description' => 'Pilihan benih bawang merah untuk kebutuhan budidaya dengan informasi varietas dan ketersediaan.',
                'is_active' => true,
                'order' => 2,
            ]
        );

        // ============ HARGA ============
        Price::updateOrCreate(
            ['name' => 'Bawang Merah Konsumsi'],
            [
                'category' => 'BAWANG KONSUMSI',
                'description' => 'Bawang merah untuk kebutuhan perdagangan, pedagang, distributor, dan pembeli.',
                'unit' => 'Kilogram (kg)',
                'price' => 35000,
                'is_active' => true,
                'order' => 1,
                'updated_at_custom' => '2026-12-17 10:00:00',
            ]
        );

        Price::updateOrCreate(
            ['name' => 'Benih Bawang Merah'],
            [
                'category' => 'BENIH BUDIDAYA',
                'description' => 'Pilihan benih bawang merah untuk kebutuhan budidaya dengan informasi varietas dan ketersediaan.',
                'unit' => 'Kilogram (kg)',
                'price' => 45000,
                'is_active' => true,
                'order' => 2,
                'updated_at_custom' => '2026-12-17 10:00:00',
            ]
        );

        // ============ EDUKASI (7 VARIETAS) ============
        $varieties = [
            ['slug' => 'tajuk',        'name' => 'Tajuk',        'asal' => 'Thailand',        'tahun' => '2016', 'umur_panen' => '52–59 hari', 'bentuk_umbi' => 'Bulat',                'warna_umbi' => 'Merah muda',          'daya_simpan' => '3–4 bulan', 'description' => 'Kenali benih Tajuk, karakteristik umbi, label musim panen (Raya, Apitan, Labuhan), dan hal penting sebelum penanaman.', 'image' => 'tajuk.jpg',        'order' => 1],
            ['slug' => 'bima-brebes',  'name' => 'Bima Brebes',  'asal' => 'Brebes',          'tahun' => '1984', 'umur_panen' => '55–60 hari', 'bentuk_umbi' => 'Lonjong bercincin',    'warna_umbi' => 'Merah muda',          'daya_simpan' => '2–3 bulan', 'description' => 'Pelajari pengenalan benih Bima Brebes, varietas unggul lokal Brebes dengan umbi lonjong dan aroma tajam.',              'image' => 'bima-brebes.jpg', 'order' => 2],
            ['slug' => 'bauji',        'name' => 'Bauji',        'asal' => 'Nganjuk',         'tahun' => '2000', 'umur_panen' => '58–60 hari', 'bentuk_umbi' => 'Bulat lonjong',        'warna_umbi' => 'Merah keunguan',      'daya_simpan' => '3–4 bulan', 'description' => 'Kenali benih Bauji, varietas lokal Nganjuk yang tangguh musim hujan dan memiliki beberapa tipe fisik.',                 'image' => 'bauji.jpg',        'order' => 3],
            ['slug' => 'batu-ijo',     'name' => 'Batu Ijo',     'asal' => 'Kota Batu',       'tahun' => '2004', 'umur_panen' => '60–65 hari', 'bentuk_umbi' => 'Bulat',                'warna_umbi' => 'Merah kecoklatan',    'daya_simpan' => '3–5 bulan', 'description' => 'Pelajari benih Batu Ijo, varietas berumbi besar yang cocok untuk dataran tinggi (1.000–1.500 mdpl).',                      'image' => 'batu-ijo.jpg',     'order' => 4],
            ['slug' => 'trisula',      'name' => 'Trisula',      'asal' => 'Balitsa Lembang', 'tahun' => '2011', 'umur_panen' => '50–55 hari', 'bentuk_umbi' => 'Bulat, ujung meruncing', 'warna_umbi' => 'Merah tua keunguan', 'daya_simpan' => '5 bulan',   'description' => 'Temukan informasi benih Trisula, varietas rakitan Balitsa yang tangguh musim hujan dan berdaya simpan panjang.',         'image' => 'trisula.jpg',      'order' => 5],
            ['slug' => 'pancasona',    'name' => 'Pancasona',    'asal' => 'Balitsa Lembang', 'tahun' => '2011', 'umur_panen' => '50–57 hari', 'bentuk_umbi' => 'Bulat',                'warna_umbi' => 'Merah keunguan',      'daya_simpan' => '3–4 bulan', 'description' => 'Pelajari benih Pancasona, varietas rakitan Balitsa dengan potensi hasil tinggi dan adaptif lahan kering.',                'image' => 'pancasona.jpg',    'order' => 6],
            ['slug' => 'maja-cipanas', 'name' => 'Maja Cipanas', 'asal' => 'Cipanas',         'tahun' => '1984', 'umur_panen' => '60 hari',    'bentuk_umbi' => 'Bulat',                'warna_umbi' => 'Merah tua',           'daya_simpan' => null,        'description' => 'Kenali benih Maja Cipanas, varietas legendaris asal Cipanas yang adaptif di dataran rendah dan tinggi.',                  'image' => 'maja-cipanas.jpg', 'order' => 7],
        ];

        foreach ($varieties as $variety) {
            Education::updateOrCreate(
                ['slug' => $variety['slug']],
                array_merge($variety, ['is_active' => true])
            );
        }
    }
}
