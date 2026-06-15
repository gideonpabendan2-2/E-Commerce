<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Alexander Wright',
            'email' => 'admin@shoppro.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'avatar' => null,
        ]);

        // Create categories
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'fa-laptop'],
            ['name' => 'Mode', 'slug' => 'mode', 'icon' => 'fa-shirt'],
            ['name' => 'Rumah & Kantor', 'slug' => 'rumah-kantor', 'icon' => 'fa-chair'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'icon' => 'fa-ring'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'fa-football'],
            ['name' => 'Lainnya', 'slug' => 'lainnya', 'icon' => 'fa-box'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products matching mockups
        $elektronikCat = Category::where('slug', 'elektronik')->first();
        $modeCat = Category::where('slug', 'mode')->first();
        $rumahCat = Category::where('slug', 'rumah-kantor')->first();
        $aksesoriesCat = Category::where('slug', 'aksesoris')->first();
        $olahragaCat = Category::where('slug', 'olahraga')->first();

        $products = [
            // Bestsellers & Featured
            [
                'name' => 'Pro-Audio Series X1',
                'slug' => 'pro-audio-series-x1',
                'sku' => 'PA-X1-001',
                'description' => 'Sistem audio premium dengan teknologi noise cancellation terdepan. Performa luar biasa untuk profesional.',
                'price' => 299.00,
                'stock' => 15,
                'category_id' => $elektronikCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
                'is_active' => true,
                'tags' => 'POPULER',
            ],
            [
                'name' => 'Elite Watch v4',
                'slug' => 'elite-watch-v4',
                'sku' => 'EW-V4-002',
                'description' => 'Smartwatch premium dengan pemantauan kesehatan real-time dan desain elegan.',
                'price' => 189.00,
                'stock' => 22,
                'category_id' => $aksesoriesCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?w=600&q=80',
                'is_active' => true,
                'tags' => 'POPULER',
            ],
            [
                'name' => 'Retro Shot M2',
                'slug' => 'retro-shot-m2',
                'sku' => 'RS-M2-003',
                'description' => 'Kamera instan retro dengan sentuhan modern untuk menangkap momen terbaik.',
                'price' => 120.00,
                'stock' => 10,
                'category_id' => $elektronikCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=600&q=80',
                'is_active' => true,
                'tags' => 'POPULER',
            ],
            [
                'name' => 'Velocity Runners',
                'slug' => 'velocity-runners',
                'sku' => 'VR-RUN-004',
                'description' => 'Rekayasa performa tinggi untuk profesional modern.',
                'price' => 155.00,
                'stock' => 18,
                'category_id' => $olahragaCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80',
                'is_active' => true,
                'tags' => 'PREMIUM',
            ],

            // Newest Products (Produk Terbaru)
            [
                'name' => 'ErgoPoint Wireless',
                'slug' => 'ergopoint-wireless',
                'sku' => 'EP-WL-005',
                'description' => 'Mouse nirkabel dengan desain ergonomis untuk produktivitas maksimal.',
                'price' => 89.00,
                'stock' => 45,
                'category_id' => $elektronikCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600&q=80',
                'is_active' => true,
                'tags' => 'BARU',
            ],
            [
                'name' => 'Aero Shade Classic',
                'slug' => 'aero-shade-classic',
                'sku' => 'AS-CL-006',
                'description' => 'Kacamata hitam klasik dengan proteksi sinar UV optimal.',
                'price' => 215.00,
                'stock' => 30,
                'category_id' => $aksesoriesCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600&q=80',
                'is_active' => true,
                'tags' => 'BARU',
            ],
            [
                'name' => 'TabPro Elite 11',
                'slug' => 'tabpro-elite-11',
                'sku' => 'TP-EL-007',
                'description' => 'Tablet mutakhir dengan performa komputasi tinggi dan layar super jernih.',
                'price' => 749.00,
                'stock' => 12,
                'category_id' => $elektronikCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&q=80',
                'is_active' => true,
                'tags' => 'BARU',
            ],
            [
                'name' => 'Tas Kerja Eksekutif',
                'slug' => 'tas-kerja-eksekutif',
                'sku' => 'TK-EK-008',
                'description' => 'Tas kerja kulit premium dengan kompartemen luas untuk perangkat kerja Anda.',
                'price' => 159.00,
                'stock' => 15,
                'category_id' => $modeCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600&q=80',
                'is_active' => true,
                'tags' => 'BARU',
            ],

            // Cart Items
            [
                'name' => 'Pro-Glide Performance Runner',
                'slug' => 'pro-glide-performance-runner',
                'sku' => 'PRO-RD-2024',
                'description' => 'Sepatu lari Crimson performa tinggi.',
                'price' => 129.99,
                'stock' => 25,
                'category_id' => $olahragaCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80',
                'is_active' => true,
                'tags' => 'WARNA: CRIMSON',
            ],
            [
                'name' => 'Precision Chrono Smartwatch',
                'slug' => 'precision-chrono-smartwatch',
                'sku' => 'CLK-WT-778',
                'description' => 'Jam tangan smartwatch Seri 5.',
                'price' => 299.00,
                'stock' => 14,
                'category_id' => $aksesoriesCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80',
                'is_active' => true,
                'tags' => 'SERI 5',
            ],
            [
                'name' => 'AudioCore ANC Headphones',
                'slug' => 'audiocore-anc-headphones',
                'sku' => 'SND-HP-112',
                'description' => 'Headphones dengan active noise cancelling warna Midnight.',
                'price' => 185.50,
                'stock' => 19,
                'category_id' => $elektronikCat->id,
                'image_path' => 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=600&q=80',
                'is_active' => true,
                'tags' => 'WARNA: MIDNIGHT',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
