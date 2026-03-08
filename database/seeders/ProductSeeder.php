<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Categories ──────────────────────────────────────────────────────
        $categories = [
            ['name' => 'Paket Pecel', 'description' => 'Paket nasi pecel lengkap dengan berbagai lauk pilihan'],
            ['name' => 'Lauk & Gorengan', 'description' => 'Aneka lauk pelengkap dan gorengan khas warung pecel'],
            ['name' => 'Minuman', 'description' => 'Minuman segar dan hangat pelengkap makan pecel'],
            ['name' => 'Sambal & Bumbu', 'description' => 'Sambal pecel, bumbu kacang, dan pelengkap khas'],
            ['name' => 'Camilan', 'description' => 'Snack dan jajan pasar pelengkap pecel'],
            ['name' => 'Hampers & Paket Kiriman', 'description' => 'Paket oleh-oleh dan kiriman khas pecel dalam kemasan'],
        ];

        $createdCategories = [];
        foreach ($categories as $i => $cat) {
            $createdCategories[$cat['name']] = ProductCategory::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // ─── Products ────────────────────────────────────────────────────────
        $products = [

            // ── Paket Pecel ─────────────────────────────────────────────────
            [
                'category' => 'Paket Pecel',
                'name' => 'Pecel Paket A — Nasi + 3 Lauk',
                'sku' => 'PCL-PAKA',
                'short_description' => 'Nasi pecel dengan 3 lauk pilihan: tempe goreng, tahu goreng, dan rempeyek kacang',
                'description' => '<p><strong>Isi Paket A:</strong></p><ul><li>1 porsi nasi hangat</li><li>Sayur pecel (bayam, tauge, kacang panjang, kemangi) + bumbu kacang khas</li><li>1 potong tempe goreng kriuk</li><li>1 potong tahu goreng crispy</li><li>1 bungkus rempeyek kacang</li></ul><p>Cocok untuk 1 orang. Disajikan hangat dengan kerupuk.</p>',
                'price' => 18000,
                'compare_at_price' => null,
                'cost_price' => 9000,
                'stock' => 50,
                'weight' => 400,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Paket Pecel',
                'name' => 'Pecel Paket B — Nasi + 5 Lauk',
                'sku' => 'PCL-PAKB',
                'short_description' => 'Nasi pecel komplit: tempe, tahu, telur ceplok, rempeyek, dan teri balado',
                'description' => '<p><strong>Isi Paket B:</strong></p><ul><li>1 porsi nasi hangat</li><li>Sayur pecel + bumbu kacang spesial</li><li>1 potong tempe goreng</li><li>1 potong tahu goreng</li><li>1 butir telur ceplok</li><li>1 bungkus rempeyek kacang</li><li>1 porsi teri balado</li></ul><p>Porsi lebih besar, cocok yang lapar atau makan siang.</p>',
                'price' => 25000,
                'compare_at_price' => 28000,
                'cost_price' => 13000,
                'stock' => 40,
                'weight' => 550,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Paket Pecel',
                'name' => 'Pecel Paket C — Super Komplit + Ayam',
                'sku' => 'PCL-PAKC',
                'short_description' => 'Paket pecel paling komplit dengan ayam goreng kampung, cocok untuk makan siang besar',
                'description' => '<p><strong>Isi Paket C:</strong></p><ul><li>1 porsi nasi hangat</li><li>Sayur pecel + bumbu kacang ekstra pedas/manis (pilih)</li><li>1 potong ayam goreng kampung</li><li>1 potong tempe goreng</li><li>1 potong tahu goreng</li><li>1 bungkus rempeyek kacang</li><li>1 porsi perkedel singkong</li><li>Es teh manis gratis</li></ul>',
                'price' => 38000,
                'compare_at_price' => 43000,
                'cost_price' => 20000,
                'stock' => 30,
                'weight' => 750,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Paket Pecel',
                'name' => 'Pecel Paket D — Keluarga (4 Porsi)',
                'sku' => 'PCL-PAKD',
                'short_description' => 'Paket pecel keluarga isi 4 porsi: 4 nasi, sayur, lauk lengkap',
                'description' => '<p><strong>Isi Paket D (untuk 4 orang):</strong></p><ul><li>4 porsi nasi hangat</li><li>Sayur pecel untuk 4 porsi + bumbu kacang kiloan</li><li>4 potong tempe goreng</li><li>4 potong tahu goreng</li><li>2 potong ayam goreng kampung</li><li>4 bungkus rempeyek</li><li>2 porsi teri balado</li><li>Kerupuk udang 1 bungkus</li></ul>',
                'price' => 95000,
                'compare_at_price' => 110000,
                'cost_price' => 55000,
                'stock' => 20,
                'weight' => 2500,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Paket Pecel',
                'name' => 'Pecel Lele Paket — Nasi + Lele Goreng',
                'sku' => 'PCL-LELE',
                'short_description' => 'Nasi pecel dengan lauk lele goreng garing, pelengkap sambal cabai rawit',
                'description' => '<p>Perpaduan unik pecel sayur bumbu kacang dengan lele goreng garing khas Jawa. Tersedia sambal cabai rawit ekstra pedas.<br><strong>Isi:</strong> nasi, sayur pecel, 2 ekor lele goreng, sambal, lalapan, kerupuk.</p>',
                'price' => 22000,
                'compare_at_price' => null,
                'cost_price' => 11000,
                'stock' => 35,
                'weight' => 450,
                'status' => 'active',
                'is_featured' => false,
            ],

            // ── Lauk & Gorengan ─────────────────────────────────────────────
            [
                'category' => 'Lauk & Gorengan',
                'name' => 'Tempe Goreng Kriuk (5 pcs)',
                'sku' => 'LK-TGK05',
                'short_description' => 'Tempe goreng kriuk bumbu kunyit, renyah gurih',
                'description' => '<p>Tempe segar dipotong tipis, digoreng dengan bumbu kunyit dan bawang. Tekstur crispy di luar, lembut di dalam. Isi 5 potong besar.</p>',
                'price' => 8000,
                'compare_at_price' => null,
                'cost_price' => 3500,
                'stock' => 100,
                'weight' => 150,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Lauk & Gorengan',
                'name' => 'Tahu Goreng Telur (4 pcs)',
                'sku' => 'LK-TGT04',
                'short_description' => 'Tahu diisi telur asin, digoreng crispy keemasan',
                'description' => '<p>Tahu putih segar diisi campuran telur dan bumbu, kemudian digoreng hingga keemasan. Gurih di luar dan lembut di dalam. Isi 4 buah.</p>',
                'price' => 10000,
                'compare_at_price' => null,
                'cost_price' => 4500,
                'stock' => 80,
                'weight' => 200,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Lauk & Gorengan',
                'name' => 'Ayam Goreng Kampung (1/2 ekor)',
                'sku' => 'LK-AGK12',
                'short_description' => 'Ayam kampung goreng bumbu kuning, empuk dan gurih',
                'description' => '<p>Ayam kampung pilihan direbus dengan bumbu rempah lalu digoreng hingga matang sempurna. Daging empuk, kulit crispy. Disajikan dengan lalapan dan sambal.</p>',
                'price' => 28000,
                'compare_at_price' => 32000,
                'cost_price' => 16000,
                'stock' => 25,
                'weight' => 350,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Lauk & Gorengan',
                'name' => 'Perkedel Singkong (3 pcs)',
                'sku' => 'LK-PKS03',
                'short_description' => 'Perkedel singkong gurih dengan isian daging cincang berbumbu',
                'description' => '<p>Singkong parut dicampur daging cincang, bawang, dan daun seledri. Digoreng hingga kecokelatan. Renyah di luar, harum di dalam. Isi 3 buah.</p>',
                'price' => 9000,
                'compare_at_price' => null,
                'cost_price' => 4000,
                'stock' => 60,
                'weight' => 180,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Lauk & Gorengan',
                'name' => 'Rempeyek Kacang (Bungkus Besar)',
                'sku' => 'LK-RPK-L',
                'short_description' => 'Rempeyek renyah dengan kacang tanah pilihan',
                'description' => '<p>Rempeyek kacang buatan sendiri dengan kacang tanah lokal pilihan. Tipis, renyah, dan gurih. Cocok sebagai pelengkap pecel. Isi ±10 lembar.</p>',
                'price' => 12000,
                'compare_at_price' => null,
                'cost_price' => 5000,
                'stock' => 75,
                'weight' => 100,
                'status' => 'active',
                'is_featured' => false,
            ],

            // ── Minuman ─────────────────────────────────────────────────────
            [
                'category' => 'Minuman',
                'name' => 'Es Teh Manis Jumbo',
                'sku' => 'MNM-ETJ',
                'short_description' => 'Es teh manis segar ukuran jumbo 500ml',
                'description' => '<p>Teh hitam pilihan diseduh panas lalu didinginkan dengan es batu alami. Manis pas dan menyegarkan. Ukuran jumbo 500ml.</p>',
                'price' => 5000,
                'compare_at_price' => null,
                'cost_price' => 1500,
                'stock' => 200,
                'weight' => 550,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Es Jeruk Peras',
                'sku' => 'MNM-EJP',
                'short_description' => 'Jeruk peras asli segar, manis dan asam alami',
                'description' => '<p>Jeruk segar diperas langsung, dicampur air dan gula aren. Segar, menyehatkan, dan bebas pengawet. Sajian 300ml.</p>',
                'price' => 8000,
                'compare_at_price' => null,
                'cost_price' => 3000,
                'stock' => 150,
                'weight' => 350,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Wedang Jahe Merah Hangat',
                'sku' => 'MNM-WJM',
                'short_description' => 'Minuman jahe merah hangat, cocok menemani makan pecel',
                'description' => '<p>Jahe merah segar diparut dan dimasak bersama gula jawa, serai, dan kayu manis. Menghangatkan badan dan meredakan masuk angin. Disajikan hangat 250ml.</p>',
                'price' => 10000,
                'compare_at_price' => null,
                'cost_price' => 3500,
                'stock' => 80,
                'weight' => 300,
                'status' => 'active',
                'is_featured' => false,
            ],

            // ── Sambal & Bumbu ───────────────────────────────────────────────
            [
                'category' => 'Sambal & Bumbu',
                'name' => 'Bumbu Pecel Kacang Original 250g',
                'sku' => 'SB-BPK250',
                'short_description' => 'Bumbu pecel kacang asli racikan sendiri, tinggal seduh',
                'description' => '<p>Bumbu pecel kacang buatan sendiri dari kacang tanah pilihan yang disangrai, dicampur cabai, gula jawa, kencur, dan rempah khas. Cara penyajian: larutkan dengan air panas, siram ke sayuran. Isi 250g, cukup untuk ±10 porsi.</p>',
                'price' => 25000,
                'compare_at_price' => null,
                'cost_price' => 10000,
                'stock' => 60,
                'weight' => 280,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Sambal & Bumbu',
                'name' => 'Sambal Cabai Rawit Extra Pedas 100g',
                'sku' => 'SB-SCR100',
                'short_description' => 'Sambal cabai rawit segar, level pedas bisa request',
                'description' => '<p>Cabai rawit merah segar diulek bersama tomat, bawang merah, dan garam. Tanpa bahan pengawet. Tahan 2 hari di suhu ruang, 1 minggu di kulkas. Tersedia level: pedas, sangat pedas, dan mantap banget.</p>',
                'price' => 8000,
                'compare_at_price' => null,
                'cost_price' => 3000,
                'stock' => 40,
                'weight' => 120,
                'status' => 'active',
                'is_featured' => false,
            ],

            // ── Camilan ─────────────────────────────────────────────────────
            [
                'category' => 'Camilan',
                'name' => 'Klepon Isi Gula Jawa (10 pcs)',
                'sku' => 'CML-KLW10',
                'short_description' => 'Klepon kenyal isi gula jawa cair, balur kelapa parut',
                'description' => '<p>Klepon tradisional dari tepung ketan, isi gula jawa cair, dibalur kelapa muda parut. Kenyal, manis, dan harum. Isi 10 buah, disajikan segar.</p>',
                'price' => 12000,
                'compare_at_price' => null,
                'cost_price' => 5000,
                'stock' => 30,
                'weight' => 200,
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'category' => 'Camilan',
                'name' => 'Onde-Onde Wijen (8 pcs)',
                'sku' => 'CML-OOW08',
                'short_description' => 'Onde-onde wijen crispy isi kacang hijau manis',
                'description' => '<p>Onde-onde bulat balur wijen, isi pasta kacang hijau manis yang lembut. Digoreng hingga kuning keemasan. Renyah di luar, lembut di dalam. Isi 8 buah.</p>',
                'price' => 15000,
                'compare_at_price' => null,
                'cost_price' => 6500,
                'stock' => 25,
                'weight' => 220,
                'status' => 'active',
                'is_featured' => false,
            ],

            // ── Hampers & Paket Kiriman ──────────────────────────────────────
            [
                'category' => 'Hampers & Paket Kiriman',
                'name' => 'Hampers Pecel Spesial — Paket Oleh-Oleh',
                'sku' => 'HMP-PCS-01',
                'short_description' => 'Paket oleh-oleh pecel lengkap: bumbu, rempeyek, kerupuk, dan jajanan',
                'description' => '<p><strong>Isi Hampers Pecel Spesial:</strong></p><ul><li>2 bungkus Bumbu Pecel Kacang 250g</li><li>2 bungkus Rempeyek Kacang (besar)</li><li>1 bungkus Kerupuk Udang</li><li>1 bungkus Klepon 10pcs (frozen)</li><li>Sertifikat halal & kartu resep</li></ul><p>Dikemas dalam box kraft cantik, cocok untuk oleh-oleh atau kado.</p>',
                'price' => 95000,
                'compare_at_price' => 115000,
                'cost_price' => 50000,
                'stock' => 15,
                'weight' => 1200,
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'category' => 'Hampers & Paket Kiriman',
                'name' => 'Frozen Pecel Meal Kit (2 Porsi)',
                'sku' => 'HMP-FMK-02',
                'short_description' => 'Meal kit pecel beku siap masak untuk 2 porsi, tahan 7 hari',
                'description' => '<p>Kit masak pecel lengkap dalam kondisi beku:<br><strong>Isi:</strong> sayuran blanch (bayam, tauge, kacang panjang), bumbu pecel 2 sachet siap seduh, rempeyek 2 bungkus, kerupuk. Tinggal rebus sayur + seduh bumbu, langsung jadi!</p><p>Dikirim dengan packing styrofoam dan ice pack. Tahan 7 hari dalam kulkas.</p>',
                'price' => 55000,
                'compare_at_price' => 65000,
                'cost_price' => 28000,
                'stock' => 20,
                'weight' => 900,
                'status' => 'active',
                'is_featured' => true,
            ],
        ];

        foreach ($products as $data) {
            $categoryName = $data['category'];
            unset($data['category']);

            Product::create(array_merge($data, [
                'category_id' => $createdCategories[$categoryName]->id,
                'slug' => Str::slug($data['name']),
                'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
            ]));
        }

        $this->command->info('✅  ProductSeeder: ' . count($categories) . ' kategori, ' . count($products) . ' produk pecel seeded.');
    }
}
