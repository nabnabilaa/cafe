<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ────────────────────────────────────────────
        \App\Models\User::factory()->create([
            'name'     => 'Admin Cafe',
            'email'    => 'admin@cafe.test',
            'password' => Hash::make('password'),
        ]);

        // ── Meja ─────────────────────────────────────────────────
        $tables = [
            ['number' => 'A1', 'capacity' => 2, 'location' => 'Indoor'],
            ['number' => 'A2', 'capacity' => 2, 'location' => 'Indoor'],
            ['number' => 'A3', 'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'A4', 'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'B1', 'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'B2', 'capacity' => 6, 'location' => 'Indoor'],
            ['number' => 'B3', 'capacity' => 6, 'location' => 'Indoor'],
            ['number' => 'C1', 'capacity' => 2, 'location' => 'Outdoor'],
            ['number' => 'C2', 'capacity' => 2, 'location' => 'Outdoor'],
            ['number' => 'C3', 'capacity' => 4, 'location' => 'Outdoor'],
            ['number' => 'VIP-1', 'capacity' => 8, 'location' => 'VIP'],
            ['number' => 'VIP-2', 'capacity' => 10, 'location' => 'VIP'],
        ];

        foreach ($tables as $t) {
            Table::create($t + ['status' => 'available']);
        }

        // ── Kategori ─────────────────────────────────────────────
        $categories = [
            ['name' => 'Kopi',       'slug' => 'kopi',     'icon' => '☕', 'sort_order' => 1],
            ['name' => 'Non-Kopi',   'slug' => 'non-kopi', 'icon' => '🧋', 'sort_order' => 2],
            ['name' => 'Makanan',    'slug' => 'makanan',  'icon' => '🍽️', 'sort_order' => 3],
            ['name' => 'Dessert',    'slug' => 'dessert',  'icon' => '🍰', 'sort_order' => 4],
            ['name' => 'Snack',      'slug' => 'snack',    'icon' => '🥪', 'sort_order' => 5],
        ];

        $createdCats = [];
        foreach ($categories as $c) {
            $createdCats[$c['slug']] = MenuCategory::create($c);
        }

        // ── Menu Items ────────────────────────────────────────────
        $menuItems = [
            // KOPI
            ['category' => 'kopi', 'name' => 'Espresso', 'desc' => 'Single shot espresso murni dari biji robusta pilihan. Bold, intense, klasik.', 'price' => 22000, 'featured' => false, 'rating' => 4.6, 'orders' => 89, 'prep' => 5, 'tags' => ['kuat','klasik'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']]]],
            ['category' => 'kopi', 'name' => 'Americano', 'desc' => 'Espresso dilarutkan dengan air panas. Ringan namun tetap berkarakter.', 'price' => 28000, 'featured' => true, 'rating' => 4.7, 'orders' => 214, 'prep' => 5, 'tags' => ['populer'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Ukuran', 'options' => ['Regular', 'Large +5k']]]],
            ['category' => 'kopi', 'name' => 'Cappuccino', 'desc' => 'Espresso dengan steamed milk dan foam tebal. Tekstur lembut dan creamy.', 'price' => 35000, 'featured' => true, 'rating' => 4.8, 'orders' => 341, 'prep' => 7, 'tags' => ['best-seller','creamy'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Gula', 'options' => ['Tanpa Gula', 'Normal', 'Extra Manis']]]],
            ['category' => 'kopi', 'name' => 'Latte', 'desc' => 'Espresso dengan lebih banyak susu steamed dan sedikit foam. Mild dan mellow.', 'price' => 38000, 'featured' => true, 'rating' => 4.9, 'orders' => 512, 'prep' => 7, 'tags' => ['best-seller','mild'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Milk', 'options' => ['Full Cream', 'Oat +5k', 'Almond +5k']], ['name' => 'Gula', 'options' => ['Tanpa Gula', 'Normal', 'Extra Manis']]]],
            ['category' => 'kopi', 'name' => 'Kopi Susu Gula Aren', 'desc' => 'Paduan espresso segar, susu full cream, dan gula aren asli dari Jawa. Favorit pelanggan!', 'price' => 32000, 'featured' => true, 'rating' => 4.9, 'orders' => 689, 'prep' => 6, 'tags' => ['best-seller','lokal','manis'], 'variants' => [['name' => 'Es', 'options' => ['Tanpa Es', 'Normal', 'Extra Es']], ['name' => 'Manis', 'options' => ['Kurang Manis', 'Normal', 'Extra Manis']]]],
            ['category' => 'kopi', 'name' => 'V60 Single Origin', 'desc' => 'Pour over V60 dengan biji single origin pilihan. Bright, fruity, kompleks.', 'price' => 45000, 'featured' => false, 'rating' => 4.7, 'orders' => 78, 'prep' => 10, 'tags' => ['specialty','pour-over'], 'variants' => []],

            // NON-KOPI
            ['category' => 'non-kopi', 'name' => 'Matcha Latte', 'desc' => 'Matcha grade ceremonial asal Uji, Jepang. Dipadukan susu segar dingin.', 'price' => 40000, 'featured' => true, 'rating' => 4.8, 'orders' => 298, 'prep' => 7, 'tags' => ['populer','matcha'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Milk', 'options' => ['Full Cream', 'Oat +5k']], ['name' => 'Manis', 'options' => ['Kurang Manis', 'Normal', 'Extra Manis']]]],
            ['category' => 'non-kopi', 'name' => 'Taro Latte', 'desc' => 'Taro ungu smooth dengan susu creamy. Warna cantik, rasa legit.', 'price' => 38000, 'featured' => false, 'rating' => 4.6, 'orders' => 167, 'prep' => 7, 'tags' => ['instagramable'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Manis', 'options' => ['Kurang Manis', 'Normal']]]],
            ['category' => 'non-kopi', 'name' => 'Chocolate Hazelnut', 'desc' => 'Dark chocolate belgia dengan sentuhan hazelnut. Kaya dan indulgent.', 'price' => 40000, 'featured' => false, 'rating' => 4.7, 'orders' => 145, 'prep' => 8, 'tags' => ['cokelat','rich'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']]]],
            ['category' => 'non-kopi', 'name' => 'Lemon Honey Tea', 'desc' => 'Teh hijau segar dengan perasan lemon asli dan madu organik. Menyegarkan!', 'price' => 28000, 'featured' => false, 'rating' => 4.5, 'orders' => 189, 'prep' => 5, 'tags' => ['segar','sehat'], 'variants' => [['name' => 'Suhu', 'options' => ['Hot', 'Iced']], ['name' => 'Manis', 'options' => ['Tanpa Gula', 'Normal']]]],

            // MAKANAN
            ['category' => 'makanan', 'name' => 'Nasi Goreng Kampung', 'desc' => 'Nasi goreng dengan bumbu rempah tradisional, telur mata sapi, kerupuk, dan acar.', 'price' => 38000, 'featured' => true, 'rating' => 4.8, 'orders' => 421, 'prep' => 15, 'tags' => ['best-seller','nasi','panas'], 'variants' => [['name' => 'Pedas', 'options' => ['Tidak Pedas', 'Pedas', 'Extra Pedas']], ['name' => 'Protein', 'options' => ['Telur', 'Ayam +8k', 'Udang +10k']]]],
            ['category' => 'makanan', 'name' => 'Avocado Toast', 'desc' => 'Sourdough panggang dengan alpukat segar, telur poached, cherry tomato, dan microgreens.', 'price' => 45000, 'featured' => false, 'rating' => 4.6, 'orders' => 198, 'prep' => 12, 'tags' => ['sehat','western'], 'variants' => [['name' => 'Tambahan', 'options' => ['Poached Egg', 'Fried Egg', 'Tanpa Telur']]]],
            ['category' => 'makanan', 'name' => 'Pasta Aglio Olio', 'desc' => 'Spaghetti dengan bawang putih, olive oil, cabai flakes, dan parsley. Simple, elegant.', 'price' => 48000, 'featured' => false, 'rating' => 4.7, 'orders' => 156, 'prep' => 18, 'tags' => ['western','vegetarian'], 'variants' => [['name' => 'Protein', 'options' => ['Tanpa Protein', 'Chicken +12k', 'Prawn +15k']], ['name' => 'Pedas', 'options' => ['Mild', 'Medium', 'Spicy']]]],

            // DESSERT
            ['category' => 'dessert', 'name' => 'Tiramisu', 'desc' => 'Tiramisu klasik Italia dengan ladyfinger, espresso, mascarpone, dan taburan cocoa.', 'price' => 42000, 'featured' => true, 'rating' => 4.9, 'orders' => 312, 'prep' => 5, 'tags' => ['best-seller','premium'], 'variants' => [['name' => 'Porsi', 'options' => ['Regular', 'Double +20k']]]],
            ['category' => 'dessert', 'name' => 'Cheesecake NY', 'desc' => 'New York style cheesecake padat dan creamy dengan graham cracker crust.', 'price' => 40000, 'featured' => false, 'rating' => 4.7, 'orders' => 187, 'prep' => 5, 'tags' => ['premium'], 'variants' => [['name' => 'Topping', 'options' => ['Original', 'Strawberry Jam', 'Blueberry Jam']]]],

            // SNACK
            ['category' => 'snack', 'name' => 'French Fries', 'desc' => 'Kentang goreng renyah dengan pilihan saus. Cocok untuk teman ngopi.', 'price' => 28000, 'featured' => false, 'rating' => 4.5, 'orders' => 289, 'prep' => 10, 'tags' => ['crispy'], 'variants' => [['name' => 'Ukuran', 'options' => ['Regular', 'Large +8k']], ['name' => 'Saus', 'options' => ['Sambal', 'BBQ', 'Mayo', 'Mix']]]],
            ['category' => 'snack', 'name' => 'Croissant Butter', 'desc' => 'Croissant fresh baked setiap pagi. Flaky, buttery, sempurna dengan kopi.', 'price' => 25000, 'featured' => false, 'rating' => 4.6, 'orders' => 198, 'prep' => 3, 'tags' => ['pastry','fresh'], 'variants' => [['name' => 'Tambahan', 'options' => ['Plain', 'Dengan Selai Stroberi', 'Dengan Butter']]]],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create([
                'menu_category_id' => $createdCats[$item['category']]->id,
                'name'             => $item['name'],
                'slug'             => Str::slug($item['name']),
                'description'      => $item['desc'],
                'price'            => $item['price'],
                'is_available'     => true,
                'is_featured'      => $item['featured'],
                'prep_time'        => $item['prep'],
                'rating_avg'       => $item['rating'],
                'rating_count'     => rand(20, 200),
                'order_count'      => $item['orders'],
                'variants'         => $item['variants'],
                'tags'             => $item['tags'],
                'sort_order'       => 0,
            ]);
        }

        // ── Voucher demo ──────────────────────────────────────────
        Voucher::create([
            'code'        => 'SELAMAT10',
            'name'        => 'Diskon 10% Pelanggan Baru',
            'type'        => 'percent',
            'value'       => 10,
            'max_discount'=> 20000,
            'min_order'   => 50000,
            'usage_limit' => 100,
            'is_active'   => true,
        ]);

        Voucher::create([
            'code'        => 'GRATIS15K',
            'name'        => 'Potongan Rp 15.000',
            'type'        => 'fixed',
            'value'       => 15000,
            'min_order'   => 75000,
            'is_active'   => true,
        ]);
    }
}
