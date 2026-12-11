<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoMenuSeeder extends Seeder
{
    // false kar do agar purane test orders/menu mitana nahi
    private bool $wipeOld = true;

    // sirf wahi columns rakho jo table mein sach mein hain
    private function only(string $table, array $row): array
    {
        return array_intersect_key($row, array_flip(Schema::getColumnListing($table)));
    }

    public function run(): void
    {
        $now = now();
        $rid = 1;

        // 1) Restaurant ki pehchan
        DB::table('restaurants')->updateOrInsert(['id' => $rid], $this->only('restaurants', [
            'name' => 'Karahi Junction',
            'slug' => 'demo-restaurant',
            'address' => 'Main Boulevard, Sialkot',
            'phone' => '0300-1234567',
            'settings' => json_encode([
                'tagline' => 'Charcoal grills and slow-cooked karahi, served hot.',
                'currency' => 'PKR',
                'hours' => 'Open 12:00 pm to 11:30 pm',
            ]),
            'created_at' => $now,
            'updated_at' => $now,
        ]));

        // 2) Purana test data saaf
        if ($this->wipeOld) {
            Schema::disableForeignKeyConstraints();
            foreach (['order_items', 'orders', 'menu_item_ingredient', 'ingredient_menu_item', 'menu_items', 'categories'] as $t) {
                if (Schema::hasTable($t)) {
                    DB::table($t)->truncate();
                }
            }
            Schema::enableForeignKeyConstraints();
        }

        // 3) Menu: [naam, cost, selling, available]
        $menu = [
            'Karahi' => [
                ['Chicken Karahi (Half)', 800, 1450],
                ['Chicken Karahi (Full)', 1500, 2650],
                ['Mutton Karahi (Half)', 1500, 2400],
                ['Mutton Karahi (Full)', 2900, 4500],
                ['Charsi Karahi (Half)', 1650, 2600],
                ['Namkeen Gosht (Half)', 1600, 2500],
                ['Butter Karahi (Half)', 950, 1650],
            ],
            'Grill & BBQ' => [
                ['Chicken Tikka (Leg)', 230, 420],
                ['Chicken Tikka (Chest)', 250, 450],
                ['Seekh Kabab (4 pcs)', 380, 650],
                ['Reshmi Kabab (4 pcs)', 400, 700],
                ['Malai Boti (8 pcs)', 550, 950],
                ['Beef Behari Boti (8 pcs)', 650, 1050],
                ['Mutton Chops (4 pcs)', 1250, 1900],
            ],
            'Rice & Biryani' => [
                ['Chicken Biryani', 260, 480],
                ['Chicken Pulao', 250, 460],
                ['Beef Pulao', 300, 520],
                ['Plain Rice', 110, 250],
                ['Zeera Rice', 130, 300],
            ],
            'Breads & Sides' => [
                ['Plain Naan', 18, 40],
                ['Roghni Naan', 32, 70],
                ['Garlic Naan', 42, 90],
                ['Tandoori Roti', 10, 25],
                ['Raita', 30, 80],
                ['Fresh Salad', 50, 120],
                ['Daal Fry', 170, 380],
                ['Daal Mash', 200, 450],
            ],
            'Drinks' => [
                ['Soft Drink (Regular)', 70, 120],
                ['Mineral Water', 50, 100],
                ['Mint Margarita', 80, 220],
                ['Sweet Lassi', 110, 250],
                ['Fresh Lime', 60, 180],
                ['Doodh Patti Chai', 50, 150],
                ['Kashmiri Chai', 90, 250],
            ],
            'Desserts' => [
                ['Gulab Jamun (2 pcs)', 80, 200],
                ['Kheer', 110, 250],
                ['Gajar Ka Halwa', 150, 300],
                ['Kulfi Falooda', 160, 350, false], // demo: "khatam ho gaya"
                ['Ice Cream Scoop', 70, 150],
            ],
        ];

        foreach ($menu as $categoryName => $items) {
            $categoryId = DB::table('categories')->insertGetId($this->only('categories', [
                'restaurant_id' => $rid,
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));

            foreach ($items as $i) {
                DB::table('menu_items')->insert($this->only('menu_items', [
                    'restaurant_id' => $rid,
                    'category_id' => $categoryId,
                    'name' => $i[0],
                    'cost_price' => $i[1],
                    'selling_price' => $i[2],
                    'image' => null,
                    'is_available' => $i[3] ?? true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        // 4) 12 tables (jo pehle se hain unhein dobara nahi banata), sab free
        for ($n = 1; $n <= 12; $n++) {
            $exists = DB::table('tables')
                ->where('restaurant_id', $rid)
                ->where('table_number', (string) $n)
                ->exists();

            if (! $exists) {
                DB::table('tables')->insert($this->only('tables', [
                    'restaurant_id' => $rid,
                    'table_number' => (string) $n,
                    'status' => 'free',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
        DB::table('tables')->where('restaurant_id', $rid)->update(['status' => 'free']);

        $this->command?->info('Done: 6 categories, ' . DB::table('menu_items')->count() . ' menu items, 12 tables.');
    }
}