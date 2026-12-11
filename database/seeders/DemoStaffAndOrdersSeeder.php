<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DemoStaffAndOrdersSeeder extends Seeder
{
    // false kar do agar maujooda orders rakhne hain
    private bool $wipeOrders = true;
    private int $days = 30;

    private array $mains = [];
    private array $sides = [];
    private array $usedCodes = [];
    private array $staffIds = [];

    private function only(string $table, array $row): array
    {
        return array_intersect_key($row, array_flip(Schema::getColumnListing($table)));
    }

    public function run(): void
    {
        mt_srand(2026);
        $rid = 1;
        $now = now();

        // 1) Staff users (password sab ka: Staff@12345)
        $staff = [
            ['Ahmed Raza', 'waiter1@restaurant.test', '03001111111'],
            ['Bilal Hussain', 'waiter2@restaurant.test', '03012222222'],
            ['Hamza Ali', 'waiter3@restaurant.test', '03043333333'],
            ['Sana Malik', 'cashier@restaurant.test', '03024444444'],
            ['Usman Tariq', 'chef@restaurant.test', '03035555555'],
        ];

        foreach ($staff as [$name, $email, $phone]) {
            $row = $this->only('users', [
                'restaurant_id' => $rid,
                'name' => $name,
                'email' => $email,
                'role' => 'staff',
                'phone' => $phone,
                'password' => Hash::make('Staff@12345'),
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if (DB::table('users')->where('email', $email)->exists()) {
                unset($row['created_at']);
                DB::table('users')->where('email', $email)->update($row);
            } else {
                DB::table('users')->insert($row);
            }
        }

        $this->staffIds = DB::table('users')
            ->where('restaurant_id', $rid)->where('role', 'staff')
            ->pluck('id')->all();

        // 2) Menu aur tables load
        $items = DB::table('menu_items')
            ->join('categories', 'categories.id', '=', 'menu_items.category_id')
            ->where('menu_items.restaurant_id', $rid)
            ->where('menu_items.is_available', 1)
            ->whereNull('menu_items.deleted_at')
            ->select('menu_items.id', 'menu_items.selling_price', 'categories.name as cat')
            ->get();

        if ($items->isEmpty()) {
            $this->command?->error('Menu khali hai. Pehle DemoMenuSeeder chalao.');
            return;
        }

        $mainCats = ['Karahi', 'Grill & BBQ', 'Rice & Biryani'];
        $this->mains = $items->filter(fn ($i) => in_array($i->cat, $mainCats))->values()->all();
        $this->sides = $items->reject(fn ($i) => in_array($i->cat, $mainCats))->values()->all();

        $tables = DB::table('tables')->where('restaurant_id', $rid)->get(['id', 'table_number']);

        // 3) Purane orders saaf
        if ($this->wipeOrders) {
            Schema::disableForeignKeyConstraints();
            DB::table('order_items')->truncate();
            DB::table('orders')->truncate();
            Schema::enableForeignKeyConstraints();
        }
        $this->usedCodes = array_flip(DB::table('orders')->whereNotNull('code')->pluck('code')->all());

        // 4) Pichle 30 din ke orders
        $hours = [12, 13, 13, 14, 14, 15, 19, 20, 20, 21, 21, 22, 23];

        for ($d = $this->days - 1; $d >= 0; $d--) {
            $day = now()->subDays($d)->startOfDay();
            $weekend = in_array($day->dayOfWeek, [5, 6]); // Jumma, Hafta
            $count = $weekend ? mt_rand(12, 18) : mt_rand(6, 10);

            for ($n = 0; $n < $count; $n++) {
                $hour = $hours[mt_rand(0, count($hours) - 1)];
                $minute = $hour === 23 ? mt_rand(0, 29) : mt_rand(0, 59);
                $at = $day->copy()->setTime($hour, $minute);

                if ($at->gt(now()->subMinutes(40))) {
                    continue; // aaj ke aakhri 40 min ko live orders ke liye chhor do
                }

                $roll = mt_rand(1, 10);
                $type = $roll <= 7 ? 'dine_in' : ($roll <= 9 ? 'takeaway' : 'delivery');
                $source = ($type !== 'delivery' && mt_rand(1, 100) <= 40) ? 'online' : 'pos';
                $status = mt_rand(1, 100) <= 93 ? 'served' : 'cancelled';
                $table = $type === 'dine_in' ? $tables[mt_rand(0, $tables->count() - 1)] : null;
                $staffId = $source === 'pos' ? $this->staffIds[array_rand($this->staffIds)] : null;

                $this->createOrder($rid, $type, $status, $source, $at, $table, $staffId);
            }
        }

        // 5) Abhi ke "live" orders (staff board ke liye): pending / preparing / ready
        DB::table('tables')->where('restaurant_id', $rid)->update(['status' => 'free']);
        $free = $tables->shuffle()->values();
        $live = [['pending', 2], ['pending', 6], ['pending', 11], ['preparing', 17], ['preparing', 24], ['ready', 33]];

        foreach ($live as $k => [$status, $mins]) {
            $table = $free[$k];
            $this->createOrder($rid, 'dine_in', $status, 'online', now()->subMinutes($mins), $table, null);
            DB::table('tables')->where('id', $table->id)->update(['status' => 'occupied']);
        }

        $this->command?->info(
            'Done: ' . DB::table('orders')->count() . ' orders, revenue Rs. ' .
            number_format(DB::table('orders')->where('status', '!=', 'cancelled')->sum('total')) .
            ', staff accounts: ' . count($this->staffIds)
        );
    }

    private function createOrder(int $rid, string $type, string $status, string $source, $at, $table, $staffId): void
    {
        $names = ['Ali Khan', 'Zunaira Malik', 'Hassan Raza', 'Ayesha Siddiqui', 'Usman Tariq', 'Fatima Noor',
            'Bilal Ahmed', 'Sara Iqbal', 'Hamza Butt', 'Maryam Chaudhry', 'Imran Sheikh', 'Talha Mehmood',
            'Kiran Javed', 'Faisal Cheema', 'Hina Aslam', 'Danish Gill', 'Rabia Anwar', 'Saad Mirza'];
        $notes = ['Less spicy please', 'Extra raita please', 'No onion in salad', 'Jaldi please, bachon ke saath hain',
            'Roti garam chahiye', 'Mirch kam rakhna'];
        $prefixes = ['0300', '0301', '0302', '0321', '0333', '0345'];

        // Items: 1-3 main dishes + 0-3 sides
        $lines = [];
        $subtotal = 0;
        $nMain = [1, 1, 1, 1, 2, 2, 2, 2, 3, 3][mt_rand(0, 9)];
        $picked = [];
        foreach ($this->pickMany($this->mains, $nMain) as $m) {
            $picked[] = [$m, mt_rand(1, 10) <= 8 ? 1 : 2];
        }
        $nSide = mt_rand(0, 3);
        if ($nSide > 0) {
            foreach ($this->pickMany($this->sides, $nSide) as $s) {
                $picked[] = [$s, mt_rand(1, 10) <= 7 ? 1 : 2];
            }
        }
        foreach ($picked as [$item, $qty]) {
            $price = (float) $item->selling_price;
            $lineTotal = round($price * $qty, 2);
            $subtotal += $lineTotal;
            $lines[] = ['menu_item_id' => $item->id, 'quantity' => $qty, 'unit_price' => $price, 'subtotal' => $lineTotal];
        }

        $isCustomer = $source === 'online' || $type === 'delivery';
        $note = null;
        if ($type === 'delivery') {
            $note = 'Delivery: House ' . mt_rand(1, 80) . ', Street ' . mt_rand(1, 20) . ', Sialkot';
        } elseif ($isCustomer && mt_rand(1, 100) <= 25) {
            $note = $notes[array_rand($notes)];
        }

        $orderId = DB::table('orders')->insertGetId($this->only('orders', [
            'code' => $source === 'online' ? $this->newCode() : null,
            'restaurant_id' => $rid,
            'table_id' => $table->id ?? null,
            'staff_id' => $staffId,
            'order_type' => $type,
            'status' => $status,
            'subtotal' => $subtotal,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => $subtotal,
            'customer_name' => $isCustomer ? $names[array_rand($names)] : null,
            'customer_phone' => $isCustomer ? $prefixes[array_rand($prefixes)] . str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT) : null,
            'table_label' => $table->table_number ?? null,
            'note' => $note,
            'source' => $source,
            'created_at' => $at,
            'updated_at' => $at,
        ]));

        foreach ($lines as $line) {
            DB::table('order_items')->insert($this->only('order_items', $line + [
                'order_id' => $orderId,
                'created_at' => $at,
                'updated_at' => $at,
            ]));
        }
    }

    private function pickMany(array $pool, int $n): array
    {
        $keys = (array) array_rand($pool, min($n, count($pool)));
        return array_map(fn ($k) => $pool[$k], $keys);
    }

    private function newCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
            }
        } while (isset($this->usedCodes[$code]));

        $this->usedCodes[$code] = true;
        return $code;
    }
}