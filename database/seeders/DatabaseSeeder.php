<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@merchband.test'],
            [
                'name' => 'Admin Merch Band',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'konsumen@merchband.test'],
            [
                'name' => 'Budi Konsumen',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081298765432',
            ]
        );

        $categories = [
            [
                'name' => 'Baju',
                'slug' => 'baju',
                'description' => 'Kaos oversized, t-shirt tour, dan hoodie resmi band.',
            ],
            [
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'description' => 'Enamel pin, keychain, wristband, dan aksesoris konser.',
            ],
            [
                'name' => 'Topi',
                'slug' => 'topi',
                'description' => 'Dad cap, trucker hat, dan beanie bordir eksklusif.',
            ],
            [
                'name' => 'Tas',
                'slug' => 'tas',
                'description' => 'Tote bag kanvas tebal dan sling bag harian.',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $record = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['slug']] = $record->id;
        }

        $products = [
            [
                'category_id' => $categoryMap['baju'],
                'name' => 'Noisewave World Tour 2026 Oversized Tee',
                'slug' => 'noisewave-world-tour-2026-oversized-tee',
                'band_name' => 'NOISEWAVE',
                'description' => 'Kaos cotton combed 24s heavyweight dengan sablon plastisol high-density edisi World Tour 2026. Potongan boxy oversized yang nyaman dipakai harian maupun ke gig.',
                'price' => 185000,
                'stock' => 32,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'image' => 'images/products/tshirt-noisewave.svg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryMap['baju'],
                'name' => 'Velvet Riot Heavyweight Pullover Hoodie',
                'slug' => 'velvet-riot-heavyweight-pullover-hoodie',
                'band_name' => 'VELVET RIOT',
                'description' => 'Hoodie fleece 330gsm warna charcoal washed dengan grafis album perdana Velvet Riot. Dilengkapi kantong kanguru dan tali hoodie metal-tip.',
                'price' => 385000,
                'stock' => 4,
                'sizes' => ['M', 'L', 'XL'],
                'image' => 'images/products/hoodie-velvet.svg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryMap['baju'],
                'name' => 'Echoes of Jakarta Live at Senayan Tee',
                'slug' => 'echoes-of-jakarta-live-at-senayan-tee',
                'band_name' => 'ECHOES OF JAKARTA',
                'description' => 'Kaos off-white edisi terbatas konser Senayan. Bahan 100% katun premium adem dengan detail tipografi minimalis di bagian depan dan setlist di belakang.',
                'price' => 175000,
                'stock' => 18,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'image' => 'images/products/tshirt-echoes.svg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $categoryMap['topi'],
                'name' => 'Noisewave Embroidered Dad Cap',
                'slug' => 'noisewave-embroidered-dad-cap',
                'band_name' => 'NOISEWAVE',
                'description' => 'Topi 6-panel bahan cotton twill hitam pekat dengan bordir logo NW timbul di bagian depan dan strap pengatur besi di belakang.',
                'price' => 135000,
                'stock' => 24,
                'sizes' => ['All Size'],
                'image' => 'images/products/cap-noisewave.svg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryMap['topi'],
                'name' => 'Static Pulse Ribbed Beanie',
                'slug' => 'static-pulse-ribbed-beanie',
                'band_name' => 'STATIC PULSE',
                'description' => 'Kupluk rajut acrylic lembut dengan woven patch Static Pulse di bagian lipatan. Hangat, elastis, dan cocok untuk gaya streetwear.',
                'price' => 115000,
                'stock' => 15,
                'sizes' => ['All Size'],
                'image' => 'images/products/beanie-static.svg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $categoryMap['tas'],
                'name' => 'Noisewave Heavy Canvas 14oz Tote Bag',
                'slug' => 'noisewave-heavy-canvas-14oz-tote-bag',
                'band_name' => 'NOISEWAVE',
                'description' => 'Tote bag kanvas tebal 14oz dengan resleting utama dan saku dalam untuk laptop 14 inci. Sablon bold Noisewave yang tahan cuci.',
                'price' => 145000,
                'stock' => 20,
                'sizes' => ['All Size'],
                'image' => 'images/products/tote-noisewave.svg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryMap['tas'],
                'name' => 'Velvet Riot Tactical Sling Bag',
                'slug' => 'velvet-riot-tactical-sling-bag',
                'band_name' => 'VELVET RIOT',
                'description' => 'Sling bag berbahan cordura water-resistant dengan 3 kompartemen resleting YKK. Ideal untuk membawa barang esensial saat menonton festival musik.',
                'price' => 210000,
                'stock' => 3,
                'sizes' => ['All Size'],
                'image' => 'images/products/slingbag-riot.svg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $categoryMap['aksesoris'],
                'name' => 'Noisewave Stage Pass Enamel Pin Set (3 Pcs)',
                'slug' => 'noisewave-stage-pass-enamel-pin-set',
                'band_name' => 'NOISEWAVE',
                'description' => 'Satu set berisi 3 buah hard enamel pin berlapis nikel dengan pengunci karet kokoh. Cocok dipasang di jaket denim, topi, maupun tas.',
                'price' => 75000,
                'stock' => 45,
                'sizes' => ['All Size'],
                'image' => 'images/products/pin-set.svg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryMap['aksesoris'],
                'name' => 'Echoes Guitar Pick Acrylic Keychain',
                'slug' => 'echoes-guitar-pick-acrylic-keychain',
                'band_name' => 'ECHOES OF JAKARTA',
                'description' => 'Gantungan kunci akrilik double-sided berbentuk pick gitar setebal 4mm dengan ring stainless anti karat.',
                'price' => 45000,
                'stock' => 60,
                'sizes' => ['All Size'],
                'image' => 'images/products/keychain-guitar.svg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $categoryMap['aksesoris'],
                'name' => 'Static Pulse Tour Silicone Wristband',
                'slug' => 'static-pulse-tour-silicone-wristband',
                'band_name' => 'STATIC PULSE',
                'description' => 'Gelang karet debossed edisi tur nasional Static Pulse. Edisi kolektor terbatas.',
                'price' => 35000,
                'stock' => 0,
                'sizes' => ['All Size'],
                'image' => 'images/products/wristband-tour.svg',
                'is_available' => false,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
