<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\TableModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Realistic demo data for "Karahi Junction" (Sialkot).
 *
 * Run:   php artisan db:seed --class=KarahiJunctionSeeder
 *
 * Safe to run again: menu/tables/staff are updateOrCreate, and only the
 * demo orders (codes starting with "DM") are deleted and regenerated.
 */
class KarahiJunctionSeeder extends Seeder
{
    private const DEMO_PREFIX = 'DM';
    private const STAFF_SOURCE = 'pos';
    private const TZ = 'Asia/Karachi';
    private const DAYS_BACK = 21;
    private const TABLE_COUNT = 12;
    private const TAX_RATE = 0;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Refusing to seed demo data in production.');
            return;
        }

        mt_srand(2026);
        Model::unguard();

        try {
            DB::transaction(function () {
                $restaurant = $this->restaurant();
                $menu = $this->menu($restaurant);
                $tables = $this->tables($restaurant);
                $staffIds = $this->staff($restaurant);
                $count = $this->orders($restaurant, $menu, $tables, $staffIds);

                $this->command?->info("Karahi Junction ready: restaurant #{$restaurant->id} ({$restaurant->slug}), "
                    . collect($menu)->flatten()->count() . ' menu items, '
                    . count($tables) . ' tables, '
                    . count($staffIds) . " staff, {$count} demo orders.");
            });
        } finally {
            Model::reguard();
        }
    }

    private function restaurant(): Restaurant
    {
        $details = [
            'name' => 'Karahi Junction',
            'address' => 'Paris Road, Sialkot',
            'phone' => '0524-560123',
        ];

        $admin = User::where('role', 'admin')->whereNotNull('restaurant_id')->orderBy('id')->first();
        if ($admin && $admin->restaurant) {
            $admin->restaurant->update($details);
            return $admin->restaurant;
        }

        DB::table('restaurants')->where('slug', 'karahi-junction')->update(['deleted_at' => null]);
        $restaurant = Restaurant::updateOrCreate(['slug' => 'karahi-junction'], $details);

        $user = User::updateOrCreate(['email' => 'admin@karahijunction.test'], [
            'restaurant_id' => $restaurant->id,
            'name' => 'Restaurant Admin',
            'role' => 'admin',
            'phone' => '03001234567',
            'password' => Hash::make('password'),
        ]);
        $this->assignRole($user, 'admin');

        return $restaurant;
    }

    private function catalog(): array
    {
        return [
            'Karahi' => [
                ['Chicken Karahi (Half)', 1300],
                ['Chicken Karahi (Full)', 2400],
                ['Chicken White Karahi (Half)', 1450],
                ['Mutton Karahi (Half)', 2200],
                ['Mutton Karahi (Full)', 4200],
                ['Namkeen Gosht (Half)', 2300],
            ],
            'BBQ & Tikka' => [
                ['Seekh Kabab (4 pcs)', 650],
                ['Chicken Tikka (Leg)', 480],
                ['Chicken Tikka (Chest)', 550],
                ['Malai Boti (8 pcs)', 950],
                ['Reshmi Kabab (4 pcs)', 700],
                ['Beef Bihari Boti (8 pcs)', 900],
                ['Mutton Chops (4 pcs)', 1700],
            ],
            'Daal & Sabzi' => [
                ['Daal Mash', 350],
                ['Daal Fry', 380],
                ['Mixed Vegetable', 380],
                ['Palak Paneer', 480],
                ['Chana Masala', 340],
            ],
            'Rice & Biryani' => [
                ['Plain Rice', 250],
                ['Zeera Rice', 300],
                ['Chicken Biryani', 480],
                ['Chicken Pulao', 420],
            ],
            'Naan & Roti' => [
                ['Plain Naan', 60],
                ['Garlic Naan', 120],
                ['Roghni Naan', 100],
                ['Tandoori Roti', 40],
                ['Lachha Paratha', 100],
            ],
            'Starters & Sides' => [
                ['Raita', 130],
                ['Fresh Salad', 180],
                ['Chicken Corn Soup', 320],
                ['Hot & Sour Soup', 350],
                ['French Fries', 300],
            ],
            'Drinks' => [
                ['Soft Drink (Regular)', 120],
                ['Soft Drink (1.5L)', 280],
                ['Mineral Water', 100],
                ['Fresh Lime', 180],
                ['Sweet Lassi', 220],
                ['Salted Lassi', 200],
                ['Doodh Patti Chai', 120],
                ['Kashmiri Chai', 220],
                ['Mint Margarita', 260],
            ],
            'Desserts' => [
                ['Kheer', 220],
                ['Gulab Jamun (2 pcs)', 200],
                ['Gajar Halwa', 300],
                ['Kulfi Falooda', 350],
            ],
        ];
    }

    private function menu(Restaurant $restaurant): array
    {
        $menu = [];

        foreach ($this->catalog() as $categoryName => $items) {
            $category = Category::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'name' => $categoryName]
            );

            foreach ($items as [$name, $price]) {
                $menu[$categoryName][] = MenuItem::updateOrCreate(
                    ['restaurant_id' => $restaurant->id, 'name' => $name],
                    [
                        'category_id' => $category->id,
                        'selling_price' => $price,
                        'cost_price' => round($price * 0.55 / 5) * 5,
                        'is_available' => true,
                    ]
                );
            }
        }

        return $menu;
    }

    private function tables(Restaurant $restaurant): array
    {
        $tables = [];
        for ($i = 1; $i <= self::TABLE_COUNT; $i++) {
            $tables[] = TableModel::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'table_number' => (string) $i],
                ['status' => 'free']
            );
        }

        return $tables;
    }

    private function staff(Restaurant $restaurant): array
    {
        $people = [
            'Usman Tariq', 'Bilal Ahmed', 'Kamran Akbar', 'Zeeshan Haider',
            'Imran Shahid', 'Faisal Mehmood', 'Rizwan Ali', 'Adeel Butt',
        ];

        $password = Hash::make('password');
        $ids = [];

        foreach ($people as $name) {
            $user = User::updateOrCreate(
                ['email' => Str::slug($name, '.') . '@karahijunction.test'],
                [
                    'restaurant_id' => $restaurant->id,
                    'name' => $name,
                    'role' => 'staff',
                    'phone' => $this->phone(),
                    'password' => $password,
                ]
            );
            $this->assignRole($user, 'staff');
            $ids[] = $user->id;
        }

        return $ids;
    }

    private function assignRole(User $user, string $role): void
    {
        if (class_exists(Role::class) && Role::where('name', $role)->where('guard_name', 'web')->exists()) {
            $user->syncRoles([$role]);
        }
    }

    private function orders(Restaurant $restaurant, array $menu, array $tables, array $staffIds): int
    {
        $this->clearDemoOrders($restaurant);

        $now = Carbon::now(self::TZ);
        $appTz = config('app.timezone');
        $customers = $this->customers();
        $usedCodes = array_flip(Order::pluck('code')->filter()->all());
        $busyTables = [];
        $created = 0;

        foreach ($this->timestamps($now) as $at) {
            $type = $this->weighted(['dine_in' => 60, 'takeaway' => 25, 'delivery' => 15]);
            $source = mt_rand(1, 100) <= 35 ? 'online' : self::STAFF_SOURCE;
            $status = $this->statusFor($at, $now);
            $isLive = in_array($status, ['pending', 'preparing', 'ready'], true);

            $table = null;
            if ($type === 'dine_in') {
                $table = $tables[mt_rand(0, count($tables) - 1)];
                for ($try = 0; $isLive && isset($busyTables[$table->id]) && $try < 20; $try++) {
                    $table = $tables[mt_rand(0, count($tables) - 1)];
                }
                if ($isLive) {
                    $busyTables[$table->id] = true;
                }
            }

            $customer = null;
            if ($source === 'online' || $type !== 'dine_in' || mt_rand(1, 100) <= 45) {
                $customer = $customers[mt_rand(0, count($customers) - 1)];
            }

            $lines = $this->basket($menu, $type);
            $subtotal = 0.0;
            foreach ($lines as $line) {
                $subtotal += $line['qty'] * (float) $line['item']->selling_price;
            }

            $discount = mt_rand(1, 100) <= 8 ? round($subtotal * [5, 10][mt_rand(0, 1)] / 100, -1) : 0;
            $tax = round($subtotal * self::TAX_RATE);

            $updated = $at->copy()->addMinutes($status === 'pending' ? 0 : mt_rand(3, 55));
            if ($updated->gt($now)) {
                $updated = $now->copy();
            }

            $createdAt = $at->copy()->setTimezone($appTz);
            $updatedAt = $updated->copy()->setTimezone($appTz);

            $order = Order::create([
                'code' => $this->uniqueCode($usedCodes),
                'restaurant_id' => $restaurant->id,
                'table_id' => $table?->id,
                'staff_id' => ($source === 'online' && $status === 'pending')
                    ? null
                    : $staffIds[mt_rand(0, count($staffIds) - 1)],
                'order_type' => $type,
                'status' => $status,
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'discount_amount' => $discount,
                'total' => $subtotal + $tax - $discount,
                'customer_name' => $customer['name'] ?? null,
                'customer_phone' => $customer['phone'] ?? null,
                'table_label' => $table?->table_number,
                'note' => mt_rand(1, 100) <= 12 ? $this->note() : null,
                'source' => $source,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            DB::table('order_items')->insert(array_map(fn ($line) => [
                'order_id' => $order->id,
                'menu_item_id' => $line['item']->id,
                'quantity' => $line['qty'],
                'unit_price' => $line['item']->selling_price,
                'subtotal' => $line['qty'] * (float) $line['item']->selling_price,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ], $lines));

            $created++;
        }

        $this->syncTableStatuses($restaurant, $tables, $busyTables);

        return $created;
    }

    private function clearDemoOrders(Restaurant $restaurant): void
    {
        $ids = DB::table('orders')
            ->where('restaurant_id', $restaurant->id)
            ->where('code', 'like', self::DEMO_PREFIX . '%')
            ->pluck('id');

        foreach ($ids->chunk(500) as $chunk) {
            DB::table('order_items')->whereIn('order_id', $chunk)->delete();
            DB::table('orders')->whereIn('id', $chunk)->delete();
        }
    }

    private function syncTableStatuses(Restaurant $restaurant, array $tables, array $busyTables): void
    {
        TableModel::where('restaurant_id', $restaurant->id)->update(['status' => 'free']);

        if ($busyTables) {
            TableModel::whereIn('id', array_keys($busyTables))->update(['status' => 'occupied']);
        }

        $reserved = collect($tables)->reject(fn ($t) => isset($busyTables[$t->id]))->take(-2)->pluck('id');
        if ($reserved->isNotEmpty()) {
            TableModel::whereIn('id', $reserved)->update(['status' => 'reserved']);
        }
    }

    private function timestamps(Carbon $now): array
    {
        $hours = [12 => 6, 13 => 12, 14 => 9, 15 => 3, 16 => 2, 17 => 3, 18 => 6, 19 => 12, 20 => 16, 21 => 16, 22 => 10, 23 => 4];
        $cutoff = $now->copy()->subMinutes(45);
        $stamps = [];

        for ($d = self::DAYS_BACK; $d >= 0; $d--) {
            $day = $now->copy()->subDays($d)->startOfDay();
            $busy = in_array($day->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY, Carbon::SUNDAY], true);
            $count = $busy ? mt_rand(28, 44) : mt_rand(14, 28);

            for ($i = 0; $i < $count; $i++) {
                $at = $day->copy()->setTime((int) $this->weighted($hours), mt_rand(0, 59), mt_rand(0, 59));
                if ($at->lt($cutoff)) {
                    $stamps[] = $at;
                }
            }
        }

        for ($i = 0; $i < 9; $i++) {
            $stamps[] = $now->copy()->subMinutes(mt_rand(1, 38))->subSeconds(mt_rand(0, 59));
        }

        usort($stamps, fn ($a, $b) => $a->getTimestamp() <=> $b->getTimestamp());

        return $stamps;
    }

    private function statusFor(Carbon $at, Carbon $now): string
    {
        $ageMinutes = ($now->getTimestamp() - $at->getTimestamp()) / 60;

        return match (true) {
            $ageMinutes < 6 => 'pending',
            $ageMinutes < 20 => 'preparing',
            $ageMinutes < 32 => 'ready',
            default => mt_rand(1, 100) <= 7 ? 'cancelled' : 'served',
        };
    }

    private function basket(array $menu, string $type): array
    {
        $party = $type === 'dine_in' ? mt_rand(1, 6) : mt_rand(1, 4);
        $lines = [];

        $add = function (string $category, int $qty) use (&$lines, $menu): void {
            $item = $menu[$category][mt_rand(0, count($menu[$category]) - 1)];
            $lines[$item->id] = [
                'item' => $item,
                'qty' => ($lines[$item->id]['qty'] ?? 0) + $qty,
            ];
        };

        $mains = (int) ceil($party / 2);
        for ($i = 0; $i < $mains; $i++) {
            $add($this->weighted(['Karahi' => 35, 'BBQ & Tikka' => 30, 'Rice & Biryani' => 20, 'Daal & Sabzi' => 15]), 1);
        }

        if (mt_rand(1, 100) <= 85) {
            $add('Naan & Roti', max(1, $party + mt_rand(-1, 1)));
        }
        if (mt_rand(1, 100) <= 25) {
            $add('Daal & Sabzi', 1);
        }
        if (mt_rand(1, 100) <= 25) {
            $add('Rice & Biryani', 1);
        }
        if (mt_rand(1, 100) <= 45) {
            $add('Starters & Sides', mt_rand(1, 2));
        }
        if (mt_rand(1, 100) <= 75) {
            $add('Drinks', $party);
        }
        if (mt_rand(1, 100) <= 15) {
            $add('Desserts', mt_rand(1, $party));
        }

        return array_values($lines);
    }

    private function weighted(array $weights): string|int
    {
        $roll = mt_rand(1, array_sum($weights));
        foreach ($weights as $key => $weight) {
            $roll -= $weight;
            if ($roll <= 0) {
                return $key;
            }
        }

        return array_key_first($weights);
    }

    private function uniqueCode(array &$used): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = self::DEMO_PREFIX;
            for ($i = 0; $i < 4; $i++) {
                $code .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
            }
        } while (isset($used[$code]));

        $used[$code] = true;

        return $code;
    }

    private function phone(): string
    {
        return '03' . mt_rand(0, 4) . str_pad((string) mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
    }

    private function customers(): array
    {
        $names = [
            'Ayesha Siddiqui', 'Saad Mirza', 'Danish Gill', 'Hina Aslam', 'Ali Raza', 'Sana Malik',
            'Hamza Cheema', 'Maryam Iqbal', 'Taha Butt', 'Noor Fatima', 'Ahmed Warraich', 'Zainab Khan',
            'Hassan Sheikh', 'Iqra Nawaz', 'Fahad Chaudhry', 'Mehwish Anwar', 'Omar Farooq', 'Rabia Javed',
            'Shahzaib Ahmad', 'Laiba Tariq', 'Talha Mehmood', 'Amna Rauf', 'Junaid Sethi', 'Kiran Bashir',
            'Waqas Gondal', 'Sidra Hanif', 'Arslan Virk', 'Bushra Naseem', 'Moeen Ashraf', 'Tehreem Zafar',
            'Haris Dar', 'Fatima Qureshi', 'Rehan Bhatti', 'Anum Saleem', 'Daniyal Ranjha', 'Hira Mushtaq',
            'Yasir Cheema', 'Mahnoor Akram', 'Adnan Randhawa', 'Palwasha Ijaz',
        ];

        return array_map(fn ($name) => ['name' => $name, 'phone' => $this->phone()], $names);
    }

    private function note(): string
    {
        $notes = [
            'Mirch kam rakhna', 'Extra spicy please', 'No onion in salad', 'Naan garam bhejain',
            'Jaldi chahiye', 'Raita zyada dena', 'Without green chili', 'Pack separately',
            'Karahi mein adrak zyada', 'Allergic to nuts',
        ];

        return $notes[mt_rand(0, count($notes) - 1)];
    }
}