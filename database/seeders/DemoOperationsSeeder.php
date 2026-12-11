<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoOperationsSeeder extends Seeder
{
    // false kar do to in modules ka maujooda data nahi mitega
    private bool $wipe = true;
    private int $rid = 1;
    private array $report = ['ignored' => [], 'autofilled' => [], 'enum' => [], 'errors' => [], 'missing' => []];

    /* ===================== helpers ===================== */

    private function tableOf(array $names): ?string
    {
        foreach ($names as $n) {
            if (Schema::hasTable($n)) {
                return $n;
            }
        }
        $this->report['missing'][] = $names[0];
        return null;
    }

    // Key mein "a|b|c" likho: jo column table mein pehle mile, wahi bharega
    private function put(?string $table, array $row)
    {
        if (! $table) {
            return null;
        }

        $cols = collect(Schema::getColumns($table))->keyBy('name');
        $out = [];

        foreach ($row as $key => $val) {
            $hit = null;
            foreach (explode('|', $key) as $cand) {
                if ($cols->has($cand) && ! array_key_exists($cand, $out)) {
                    $hit = $cand;
                    break;
                }
            }
            if ($hit === null) {
                $this->report['ignored'][$table][] = explode('|', $key)[0];
                continue;
            }
            $out[$hit] = $this->cast($table, $cols[$hit], $val);
        }

        foreach (['created_at', 'updated_at'] as $ts) {
            if ($cols->has($ts) && ! array_key_exists($ts, $out)) {
                $out[$ts] = now();
            }
        }

        foreach ($cols as $name => $c) {
            if (array_key_exists($name, $out) || $c['auto_increment'] || $c['nullable'] || $c['default'] !== null) {
                continue;
            }
            $out[$name] = $this->fallback($c);
            $this->report['autofilled'][$table][] = $name;
        }

        return DB::table($table)->insertGetId($out);
    }

    private function cast(string $table, array $c, $val)
    {
        if ($val instanceof \Closure) {
            $val = $val($c);
        }

        $t = strtolower($c['type_name']);

        if ($val instanceof \DateTimeInterface) {
            $val = Carbon::instance($val);
            return match (true) {
                $t === 'date' => $val->toDateString(),
                $t === 'time' => $val->format('H:i:s'),
                default => $val->toDateTimeString(),
            };
        }

        if ($t === 'enum') {
            preg_match_all("/'([^']*)'/", $c['type'], $m);
            return $this->enumPick($table, $c['name'], $val, $m[1]);
        }

        return is_array($val) ? json_encode($val) : $val;
    }

    private function enumPick(string $table, string $col, $val, array $allowed)
    {
        $lower = array_map('strtolower', $allowed);
        $syn = [
            'percentage' => ['percent', 'percentage'],
            'fixed' => ['fixed', 'flat', 'amount', 'fixed_amount'],
            'received' => ['received', 'completed', 'delivered'],
            'pending' => ['pending', 'ordered', 'placed'],
            'confirmed' => ['confirmed', 'booked', 'reserved'],
            'completed' => ['completed', 'done', 'seated', 'served'],
            'paid' => ['paid', 'completed'],
            'cancelled' => ['cancelled', 'canceled'],
            '1' => ['active', 'enabled', '1'],
            '0' => ['inactive', 'disabled', '0'],
        ];

        $v = strtolower((string) $val);
        foreach (array_merge([$v], $syn[$v] ?? []) as $cand) {
            $i = array_search($cand, $lower, true);
            if ($i !== false) {
                return $allowed[$i];
            }
        }

        $this->report['enum'][] = "$table.$col: '$val' nahi mila, '{$allowed[0]}' use hua";
        return $allowed[0];
    }

    private function fallback(array $c)
    {
        $t = strtolower($c['type_name']);
        if ($t === 'enum') {
            preg_match("/'([^']*)'/", $c['type'], $m);
            return $m[1] ?? '';
        }
        if (str_contains($t, 'int') || in_array($t, ['decimal', 'float', 'double', 'numeric'])) {
            return 0;
        }
        return match ($t) {
            'date' => now()->toDateString(),
            'time' => '00:00:00',
            'datetime', 'timestamp' => now()->toDateTimeString(),
            'json' => '[]',
            default => '',
        };
    }

    private function module(string $name, \Closure $fn): void
    {
        try {
            DB::transaction($fn);
            $this->command?->info("OK    $name");
        } catch (\Throwable $e) {
            $this->report['errors'][] = "$name: " . Str::limit($e->getMessage(), 350);
            $this->command?->error("FAIL  $name");
        }
    }

    private function recipe(string $n): array
    {
        $rules = [
            'Butter Karahi' => [['Chicken (Dressed)', 0.5], ['Tomatoes', 0.3], ['Butter', 0.06], ['Cream', 0.05], ['Cooking Oil', 0.05], ['Ginger', 0.03], ['Garlic', 0.02], ['Green Chilies', 0.02]],
            'Chicken Karahi' => [['Chicken (Dressed)', 0.5], ['Tomatoes', 0.35], ['Cooking Oil', 0.1], ['Ginger', 0.03], ['Garlic', 0.02], ['Green Chilies', 0.03], ['Yogurt (Dahi)', 0.05], ['Red Chili Powder', 0.01]],
            'Mutton Karahi' => [['Mutton', 0.5], ['Tomatoes', 0.35], ['Cooking Oil', 0.1], ['Ginger', 0.03], ['Garlic', 0.025], ['Green Chilies', 0.03], ['Yogurt (Dahi)', 0.05], ['Red Chili Powder', 0.01]],
            'Charsi Karahi' => [['Mutton', 0.5], ['Tomatoes', 0.3], ['Desi Ghee', 0.06], ['Black Pepper', 0.005], ['Garlic', 0.03], ['Green Chilies', 0.03]],
            'Namkeen Gosht' => [['Mutton', 0.5], ['Desi Ghee', 0.06], ['Black Pepper', 0.005], ['Garlic', 0.03], ['Green Chilies', 0.03], ['Salt', 0.01]],
            'Chicken Tikka' => [['Chicken (Dressed)', 0.35], ['Yogurt (Dahi)', 0.05], ['BBQ Tikka Masala', 0.015], ['Cooking Oil', 0.02], ['Charcoal', 0.15], ['Lemons', 0.01]],
            'Seekh Kabab' => [['Beef', 0.25], ['Onions', 0.05], ['BBQ Tikka Masala', 0.02], ['Charcoal', 0.2], ['Green Chilies', 0.01]],
            'Reshmi Kabab' => [['Chicken (Dressed)', 0.25], ['Cream', 0.04], ['BBQ Tikka Masala', 0.01], ['Charcoal', 0.15]],
            'Malai Boti' => [['Chicken (Dressed)', 0.3], ['Cream', 0.05], ['Yogurt (Dahi)', 0.05], ['Charcoal', 0.15]],
            'Behari Boti' => [['Beef', 0.35], ['Yogurt (Dahi)', 0.05], ['BBQ Tikka Masala', 0.02], ['Charcoal', 0.15]],
            'Mutton Chops' => [['Mutton', 0.45], ['Yogurt (Dahi)', 0.05], ['BBQ Tikka Masala', 0.02], ['Charcoal', 0.2]],
            'Chicken Biryani' => [['Basmati Rice', 0.2], ['Chicken (Dressed)', 0.2], ['Cooking Oil', 0.05], ['Onions', 0.1], ['Yogurt (Dahi)', 0.05], ['Tomatoes', 0.05], ['Garam Masala', 0.01]],
            'Chicken Pulao' => [['Basmati Rice', 0.2], ['Chicken (Dressed)', 0.2], ['Cooking Oil', 0.04], ['Onions', 0.08], ['Garam Masala', 0.008]],
            'Beef Pulao' => [['Basmati Rice', 0.2], ['Beef', 0.2], ['Cooking Oil', 0.04], ['Onions', 0.08], ['Garam Masala', 0.008]],
            'Plain Rice' => [['Basmati Rice', 0.2], ['Cooking Oil', 0.01]],
            'Zeera Rice' => [['Basmati Rice', 0.2], ['Zeera (Cumin)', 0.01], ['Cooking Oil', 0.03]],
            'Plain Naan' => [['Maida', 0.1], ['Yogurt (Dahi)', 0.01]],
            'Roghni Naan' => [['Maida', 0.11], ['Desi Ghee', 0.01]],
            'Garlic Naan' => [['Maida', 0.1], ['Garlic', 0.01], ['Butter', 0.01]],
            'Tandoori Roti' => [['Wheat Flour (Atta)', 0.1]],
            'Raita' => [['Yogurt (Dahi)', 0.15], ['Zeera (Cumin)', 0.002], ['Salt', 0.002]],
            'Fresh Salad' => [['Onions', 0.05], ['Tomatoes', 0.08], ['Lemons', 0.02]],
            'Daal Fry' => [['Daal Chana', 0.12], ['Cooking Oil', 0.03], ['Onions', 0.05], ['Tomatoes', 0.05]],
            'Daal Mash' => [['Daal Mash', 0.12], ['Cooking Oil', 0.03], ['Onions', 0.05], ['Ginger', 0.01]],
            'Soft Drink' => [['Soft Drink Bottles', 1]],
            'Mineral Water' => [['Mineral Water', 1]],
            'Mint Margarita' => [['Mint (Pudina)', 0.02], ['Lemons', 0.05], ['Sugar', 0.03]],
            'Sweet Lassi' => [['Yogurt (Dahi)', 0.25], ['Sugar', 0.04]],
            'Fresh Lime' => [['Lemons', 0.08], ['Sugar', 0.04]],
            'Doodh Patti' => [['Milk', 0.25], ['Tea Leaves (Chai Patti)', 0.006], ['Sugar', 0.02]],
            'Kashmiri Chai' => [['Milk', 0.25], ['Tea Leaves (Chai Patti)', 0.006], ['Sugar', 0.02], ['Cream', 0.02]],
            'Gulab Jamun' => [['Milk', 0.15], ['Maida', 0.03], ['Sugar', 0.08], ['Cooking Oil', 0.03]],
            'Kheer' => [['Milk', 0.3], ['Basmati Rice', 0.03], ['Sugar', 0.04]],
            'Gajar Ka Halwa' => [['Carrots', 0.25], ['Milk', 0.1], ['Sugar', 0.08], ['Desi Ghee', 0.04]],
            'Kulfi Falooda' => [['Milk', 0.2], ['Cream', 0.05], ['Sugar', 0.04]],
            'Ice Cream' => [['Cream', 0.08], ['Milk', 0.1], ['Sugar', 0.03]],
        ];

        $scale = str_contains($n, '(Full)') ? 1.8 : 1;
        foreach ($rules as $pattern => $list) {
            if (str_contains($n, $pattern)) {
                return array_map(fn ($x) => [$x[0], round($x[1] * $scale, 3)], $list);
            }
        }
        return [];
    }

    // Staff ka shift pattern: 0 = Morning, 1 = Evening, 2 = Prep (chef)
    private function pattern(object $u): int
    {
        if (str_contains($u->email, 'chef')) {
            return 2;
        }
        return in_array($u->email, ['waiter2@restaurant.test', 'waiter3@restaurant.test']) ? 1 : 0;
    }

    /* ===================== main ===================== */

    public function run(): void
    {
        mt_srand(77);
        $rid = $this->rid;

        if ($this->wipe) {
            Schema::disableForeignKeyConstraints();
            foreach (['purchase_order_items', 'purchase_orders', 'ingredient_menu_item', 'menu_item_ingredient', 'ingredients',
                         'suppliers', 'reservations', 'shifts', 'staff_attendances', 'payrolls', 'tax_settings', 'discounts', 'expenses'] as $t) {
                if (Schema::hasTable($t)) {
                    DB::table($t)->truncate();
                }
            }
            Schema::enableForeignKeyConstraints();
        }

        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        $staff = DB::table('users')->where('restaurant_id', $rid)->where('role', 'staff')
            ->whereNull('deleted_at')->orderBy('id')->get(['id', 'name', 'email'])->values();
        $tableIds = DB::table('tables')->where('restaurant_id', $rid)->pluck('id')->all();

        if ($staff->isEmpty()) {
            $this->command?->warn('Staff users nahi mile. Pehle DemoStaffAndOrdersSeeder chalao (shifts/attendance/payroll skip honge).');
        }

        $sup = [];
        $ing = [];
        $ingInfo = [];

        /* ---------- Suppliers ---------- */
        $this->module('suppliers', function () use ($rid, &$sup) {
            $t = $this->tableOf(['suppliers']);
            $rows = [
                'meat' => ['Al-Rehman Meat Traders', 'Haji Rehmat Ali', '0300-6012345', 'alrehman.meat@supplier.test', 'Meat Market, Paris Road, Sialkot'],
                'poultry' => ['Madina Poultry Farm', 'Shahid Mehmood', '0301-6123456', 'madina.poultry@supplier.test', 'Daska Road, Sialkot'],
                'sabzi' => ['Sialkot Sabzi Mandi Supplies', 'Rafiq Ahmed', '0302-6234567', 'sabzimandi@supplier.test', 'Sabzi Mandi, Wazirabad Road, Sialkot'],
                'dairy' => ['Pak Dairy Distributors', 'Naveed Iqbal', '0321-6345678', 'pakdairy@supplier.test', 'Kashmir Road, Sialkot'],
                'oil' => ['Mehran Oil & Ghee Agency', 'Tariq Mehmood', '0333-6456789', 'mehran.oil@supplier.test', 'Rangpura, Sialkot'],
                'mill' => ['Haji Karim Rice & Flour Mills', 'Karim Bakhsh', '0345-6567890', 'hajikarim.mills@supplier.test', 'Small Industrial Estate, Sialkot'],
                'spice' => ['Khalid Masala House', 'Khalid Hussain', '0300-6678901', 'khalid.masala@supplier.test', 'Urdu Bazar, Sialkot'],
                'drinks' => ['City Beverages Distribution', 'Adeel Raza', '0312-6789012', 'citybev@supplier.test', 'Cantt, Sialkot'],
                'fuel' => ['Cantt Charcoal & Gas Depot', 'Munir Ahmed', '0315-6890123', 'charcoal.depot@supplier.test', 'Cantt Road, Sialkot'],
            ];
            foreach ($rows as $key => $r) {
                $d = now()->subDays(mt_rand(90, 400));
                $sup[$key] = $this->put($t, [
                    'restaurant_id' => $rid,
                    'name|company_name|supplier_name' => $r[0],
                    'contact_person|contact_name|contact|person' => $r[1],
                    'phone|phone_number|mobile|contact_phone' => $r[2],
                    'email' => $r[3],
                    'address|location' => $r[4],
                    'created_at' => $d,
                    'updated_at' => $d,
                ]);
            }
        });

        /* ---------- Ingredients + Recipes ---------- */
        $this->module('ingredients', function () use ($rid, &$sup, &$ing, &$ingInfo) {
            $t = $this->tableOf(['ingredients']);
            $rows = [
                ['Chicken (Dressed)', 'kg', 42, 15, 650, 'poultry'],
                ['Mutton', 'kg', 24, 10, 2300, 'meat'],
                ['Beef', 'kg', 18, 8, 1400, 'meat'],
                ['Tomatoes', 'kg', 35, 15, 120, 'sabzi'],
                ['Onions', 'kg', 60, 20, 90, 'sabzi'],
                ['Ginger', 'kg', 6, 3, 450, 'sabzi'],
                ['Garlic', 'kg', 2, 3, 600, 'sabzi'],
                ['Green Chilies', 'kg', 4, 3, 250, 'sabzi'],
                ['Fresh Coriander', 'kg', 3, 2, 200, 'sabzi'],
                ['Mint (Pudina)', 'kg', 0.5, 1.5, 150, 'sabzi'],
                ['Lemons', 'kg', 8, 4, 300, 'sabzi'],
                ['Carrots', 'kg', 12, 5, 150, 'sabzi'],
                ['Yogurt (Dahi)', 'kg', 25, 10, 260, 'dairy'],
                ['Milk', 'litre', 40, 20, 220, 'dairy'],
                ['Cream', 'litre', 2, 4, 700, 'dairy'],
                ['Butter', 'kg', 7, 4, 1700, 'dairy'],
                ['Cooking Oil', 'litre', 70, 30, 520, 'oil'],
                ['Desi Ghee', 'kg', 12, 6, 1600, 'oil'],
                ['Basmati Rice', 'kg', 90, 30, 380, 'mill'],
                ['Wheat Flour (Atta)', 'kg', 80, 30, 130, 'mill'],
                ['Maida', 'kg', 25, 10, 140, 'mill'],
                ['Daal Mash', 'kg', 10, 5, 600, 'mill'],
                ['Daal Chana', 'kg', 9, 5, 320, 'mill'],
                ['Sugar', 'kg', 30, 10, 160, 'mill'],
                ['Tea Leaves (Chai Patti)', 'kg', 4, 2, 1500, 'spice'],
                ['Salt', 'kg', 20, 5, 60, 'spice'],
                ['Red Chili Powder', 'kg', 6, 3, 900, 'spice'],
                ['Turmeric (Haldi)', 'kg', 3, 1.5, 700, 'spice'],
                ['Coriander Powder', 'kg', 3, 1.5, 600, 'spice'],
                ['Zeera (Cumin)', 'kg', 3, 1.5, 1100, 'spice'],
                ['Garam Masala', 'kg', 2.5, 1.5, 1600, 'spice'],
                ['Black Pepper', 'kg', 0.8, 1.5, 2800, 'spice'],
                ['BBQ Tikka Masala', 'kg', 5, 2, 1400, 'spice'],
                ['Charcoal', 'kg', 120, 50, 90, 'fuel'],
                ['Soft Drink Bottles', 'pcs', 20, 36, 70, 'drinks'],
                ['Mineral Water', 'pcs', 120, 48, 50, 'drinks'],
            ];
            foreach ($rows as $r) {
                $d = now()->subDays(mt_rand(30, 200));
                $ing[$r[0]] = $this->put($t, [
                    'restaurant_id' => $rid,
                    'name' => $r[0],
                    'unit|unit_of_measure|uom|measurement_unit' => $r[1],
                    'current_stock|stock|quantity|stock_quantity' => $r[2],
                    'reorder_level|minimum_stock|min_stock|low_stock_threshold|reorder_point|alert_quantity|threshold' => $r[3],
                    'cost_per_unit|unit_cost|unit_price|cost|price' => $r[4],
                    'supplier_id' => $sup[$r[5]] ?? null,
                    'created_at' => $d,
                    'updated_at' => now(),
                ]);
                $ingInfo[$r[5]][] = ['name' => $r[0], 'reorder' => $r[3], 'cost' => $r[4]];
            }

            // Recipes: har menu item ke ingredients (order par stock isi hisaab se kam hoga)
            $pivot = $this->tableOf(['ingredient_menu_item', 'menu_item_ingredient']);
            foreach (DB::table('menu_items')->where('restaurant_id', $rid)->get(['id', 'name']) as $m) {
                foreach ($this->recipe($m->name) as [$iname, $qty]) {
                    if (isset($ing[$iname])) {
                        $this->put($pivot, [
                            'menu_item_id' => $m->id,
                            'ingredient_id' => $ing[$iname],
                            'quantity_required|quantity|qty' => $qty,
                        ]);
                    }
                }
            }
        });

        /* ---------- Purchase Orders ---------- */
        $this->module('purchase_orders', function () use ($rid, $adminId, &$sup, &$ing, &$ingInfo) {
            $po = $this->tableOf(['purchase_orders']);
            $poi = $this->tableOf(['purchase_order_items', 'purchase_order_item']);
            $keys = array_keys($sup);

            for ($i = 0; $i < 16; $i++) {
                $key = $keys[$i % count($keys)];
                $ago = (int) round(58 - $i * 3.7);
                $d = now()->subDays($ago)->setTime(mt_rand(10, 17), mt_rand(0, 59));
                $status = $ago > 6 ? 'received' : 'pending';

                $pool = $ingInfo[$key] ?? [];
                shuffle($pool);
                $lines = [];
                $total = 0;
                foreach (array_slice($pool, 0, mt_rand(3, 5)) as $p) {
                    $qty = max(1, round($p['reorder'] * mt_rand(20, 40) / 10));
                    $cost = round($p['cost'] * mt_rand(97, 103) / 100, 2);
                    $line = round($qty * $cost, 2);
                    $total += $line;
                    $lines[] = [$p['name'], $qty, $cost, $line];
                }
                if (! $lines) {
                    continue;
                }

                $row = [
                    'restaurant_id' => $rid,
                    'supplier_id' => $sup[$key],
                    'po_number|order_number|reference_no|reference|po_no|code' => 'PO-' . $d->format('ymd') . '-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                    'status' => $status,
                    'total_amount|total|grand_total|total_cost|amount' => $total,
                    'order_date|ordered_at|purchase_date|date' => $d,
                    'expected_date|expected_at|expected_delivery|delivery_date' => $d->copy()->addDays(2),
                    'user_id|created_by' => $adminId,
                    'created_at' => $d,
                    'updated_at' => $d,
                ];
                if ($status === 'received') {
                    $row['received_at|received_date|received_on'] = $d->copy()->addDays(2);
                }
                $poId = $this->put($po, $row);

                foreach ($lines as [$name, $qty, $cost, $line]) {
                    $this->put($poi, [
                        'purchase_order_id' => $poId,
                        'ingredient_id' => $ing[$name],
                        'quantity|qty|quantity_ordered' => $qty,
                        'unit_cost|unit_price|cost_per_unit|cost|price' => $cost,
                        'subtotal|line_total|total_price|total|amount' => $line,
                        'received_quantity|quantity_received' => $status === 'received' ? $qty : 0,
                        'created_at' => $d,
                        'updated_at' => $d,
                    ]);
                }
            }
        });

        /* ---------- Reservations ---------- */
        $this->module('reservations', function () use ($rid, $tableIds) {
            $t = $this->tableOf(['reservations']);
            $names = ['Ali Raza', 'Sana Tariq', 'Hassan Mehmood', 'Ayesha Khan', 'Faisal Cheema', 'Maryam Iqbal', 'Usman Ghani',
                'Hina Aslam', 'Bilal Sheikh', 'Rabia Anwar', 'Kamran Butt', 'Nadia Hussain', 'Zeeshan Malik', 'Amna Siddiqui'];
            // [din offset, waqt, status, guests, note]
            $rows = [
                [-6, '20:30', 'completed', 6, 'Birthday celebration'],
                [-5, '13:30', 'completed', 3, null],
                [-4, '21:00', 'completed', 8, 'Family gathering'],
                [-3, '19:30', 'completed', 2, 'Window seat please'],
                [-2, '20:00', 'cancelled', 5, null],
                [-1, '21:15', 'completed', 4, null],
                [0, '19:00', 'confirmed', 4, 'Anniversary dinner'],
                [0, '20:30', 'confirmed', 6, null],
                [0, '21:30', 'pending', 2, null],
                [1, '13:00', 'confirmed', 10, 'Business lunch'],
                [1, '20:00', 'confirmed', 5, 'Family with kids'],
                [2, '20:30', 'confirmed', 8, 'Birthday cake will be brought'],
                [3, '21:00', 'pending', 4, null],
                [5, '19:30', 'confirmed', 12, 'Big table please'],
            ];
            foreach ($rows as $i => [$off, $time, $status, $guests, $note]) {
                $at = now()->startOfDay()->addDays($off)->setTimeFromTimeString($time);
                $created = $at->copy()->subDays(mt_rand(1, 4));
                $row = [
                    'restaurant_id' => $rid,
                    'table_id' => $tableIds ? $tableIds[array_rand($tableIds)] : null,
                    'customer_name|name|guest_name' => $names[$i],
                    'customer_phone|phone|phone_number|contact' => '03' . mt_rand(0, 4) . mt_rand(0, 9) . str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                    'reservation_datetime|reserved_at|datetime|date_time' => $at,
                    'reservation_date|booking_date|reserved_date|date' => $at,
                    'reservation_time|booking_time|reserved_time|time' => $at,
                    'guests|party_size|number_of_guests|persons|people|pax|guest_count' => $guests,
                    'status' => $status,
                    'created_at' => $created,
                    'updated_at' => $created,
                ];
                if ($note) {
                    $row['notes|note|special_request|special_requests|remarks'] = $note;
                }
                $this->put($t, $row);
            }
        });

        /* ---------- Shifts ---------- */
        $this->module('shifts', function () use ($rid, $staff) {
            $t = $this->tableOf(['shifts']);
            if (! $t) {
                return;
            }
            $defs = [['Morning', 11, 0, 19, 0], ['Evening', 15, 0, 23, 30], ['Prep', 9, 0, 17, 0]];
            $assign = collect(Schema::getColumnListing($t))->intersect(['user_id', 'staff_id', 'employee_id'])->isNotEmpty();

            if (! $assign) {
                foreach ($defs as [$name, $sh, $sm, $eh, $em]) {
                    $this->put($t, [
                        'restaurant_id' => $rid,
                        'name|title|shift_name' => $name,
                        'start_time|starts_at|start' => now()->setTime($sh, $sm),
                        'end_time|ends_at|end' => now()->setTime($eh, $em),
                    ]);
                }
                return;
            }

            foreach ($staff as $idx => $u) {
                [$name, $sh, $sm, $eh, $em] = $defs[$this->pattern($u)];
                for ($d = -7; $d <= 7; $d++) {
                    $day = now()->startOfDay()->addDays($d);
                    if ($day->dayOfWeek === (($idx + 1) % 7)) {
                        continue; // weekly off
                    }
                    $this->put($t, [
                        'restaurant_id' => $rid,
                        'user_id|staff_id|employee_id' => $u->id,
                        'shift_date|work_date|date|day' => $day,
                        'name|title|shift_name|shift_type|type' => $name,
                        'start_time|starts_at|start' => $day->copy()->setTime($sh, $sm),
                        'end_time|ends_at|end' => $day->copy()->setTime($eh, $em),
                    ]);
                }
            }
        });

        /* ---------- Attendance (pichle 30 din) ---------- */
        $this->module('attendance', function () use ($rid, $staff) {
            $t = $this->tableOf(['staff_attendances', 'attendances', 'staff_attendance']);
            $times = [[11, 19], [15, 23], [9, 17]];

            foreach ($staff as $idx => $u) {
                [$sh, $eh] = $times[$this->pattern($u)];
                for ($d = 30; $d >= 1; $d--) {
                    $day = now()->startOfDay()->subDays($d);
                    if ($day->dayOfWeek === (($idx + 1) % 7)) {
                        continue;
                    }
                    $roll = mt_rand(1, 100);
                    $status = $roll <= 88 ? 'present' : ($roll <= 96 ? 'late' : 'absent');

                    $row = [
                        'restaurant_id' => $rid,
                        'user_id|staff_id|employee_id' => $u->id,
                        'date|attendance_date|work_date' => $day,
                        'status' => $status,
                        'created_at' => $day,
                        'updated_at' => $day,
                    ];
                    if ($status !== 'absent') {
                        $in = $day->copy()->setTime($sh, 0)->addMinutes($status === 'late' ? mt_rand(20, 55) : mt_rand(-5, 10));
                        $out = $day->copy()->setTime($eh, 0)->addMinutes(mt_rand(0, 45));
                        $row['check_in|clock_in|check_in_time|time_in|in_time'] = $in;
                        $row['check_out|clock_out|check_out_time|time_out|out_time'] = $out;
                        $row['hours_worked|total_hours|worked_hours|working_hours'] = round($in->diffInMinutes($out) / 60, 2);
                    }
                    $this->put($t, $row);
                }
            }
        });

        /* ---------- Payroll (3 mahine paid + is mahine pending) ---------- */
        $this->module('payroll', function () use ($rid, $staff) {
            $t = $this->tableOf(['payrolls', 'payroll']);
            $monthVal = fn (Carbon $m) => function (array $c) use ($m) {
                $type = strtolower($c['type_name']);
                if (str_contains($type, 'int')) {
                    return $m->month;
                }
                if (in_array($type, ['date', 'datetime', 'timestamp'])) {
                    return $m->copy()->startOfMonth()->toDateString();
                }
                return $m->format('Y-m');
            };

            foreach ($staff as $u) {
                $base = str_contains($u->email, 'chef') ? 75000 : (str_contains($u->email, 'cashier') ? 45000 : 38000);
                for ($k = 3; $k >= 0; $k--) {
                    $m = now()->startOfMonth()->subMonthsNoOverflow($k);
                    $bonus = [0, 0, 1500, 3000][mt_rand(0, 3)];
                    $ded = [0, 0, 500, 1000, 2000][mt_rand(0, 4)];
                    $paid = $k > 0;

                    $row = [
                        'restaurant_id' => $rid,
                        'user_id|staff_id|employee_id' => $u->id,
                        'month|pay_period|period|salary_month|payroll_month' => $monthVal($m),
                        'year|pay_year' => $m->year,
                        'base_salary|basic_salary|salary|basic|gross_salary' => $base,
                        'bonus|bonuses|allowances|overtime' => $bonus,
                        'deductions|deduction|total_deductions' => $ded,
                        'net_salary|net_pay|net_amount|total_salary|total|amount' => $base + $bonus - $ded,
                        'status' => $paid ? 'paid' : 'pending',
                        'created_at' => $m->copy()->endOfMonth()->min(now()),
                        'updated_at' => $m->copy()->endOfMonth()->min(now()),
                    ];
                    if ($paid) {
                        $row['paid_at|payment_date|paid_on|paid_date'] = $m->copy()->endOfMonth()->addDays(2)->min(now());
                    }
                    $this->put($t, $row);
                }
            }
        });

        /* ---------- Expenses ---------- */
        $this->module('expenses', function () use ($rid) {
            $t = $this->tableOf(['expenses']);
            $fixed = [
                ['Shop Rent', 'Rent', 150000, 1],
                ['Electricity Bill (GEPCO)', 'Utilities', null, 12, [88000, 125000]],
                ['Sui Gas Bill (SNGPL)', 'Utilities', null, 14, [35000, 55000]],
                ['Water & Sewerage Bill', 'Utilities', 6000, 10],
                ['Internet & Phone Bill', 'Utilities', 8500, 8],
                ['Facebook & Instagram Ads', 'Marketing', null, 5, [12000, 20000]],
                ['Cleaning & Hygiene Supplies', 'Supplies', null, 6, [10000, 14000]],
                ['Takeaway Boxes & Packaging', 'Supplies', null, 9, [16000, 22000]],
                ['Delivery Bike Fuel', 'Transport', null, 20, [8000, 12000]],
            ];
            for ($k = 3; $k >= 0; $k--) {
                $m = now()->startOfMonth()->subMonthsNoOverflow($k);
                foreach ($fixed as $f) {
                    $date = $m->copy()->addDays($f[3] - 1);
                    if ($date->gt(now())) {
                        continue;
                    }
                    $amount = $f[2] ?? mt_rand($f[4][0] / 100, $f[4][1] / 100) * 100;
                    $this->put($t, [
                        'restaurant_id' => $rid,
                        'title|name|description' => $f[0],
                        'category' => $f[1],
                        'amount' => $amount,
                        'date|expense_date|spent_at' => $date,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }
            }
            $extras = [
                ['Tandoor Repair', 'Maintenance', 18500, 41], ['Exhaust Fan Replacement', 'Maintenance', 9500, 27],
                ['Pest Control Service', 'Maintenance', 4500, 52], ['Uniforms for Staff', 'Supplies', 24000, 63],
                ['AC Gas Refill & Service', 'Maintenance', 12000, 18], ['Banner & Menu Card Printing', 'Marketing', 7500, 33],
                ['Utensils & Crockery Purchase', 'Supplies', 31000, 22], ['Fire Extinguisher Refill', 'Maintenance', 6000, 70],
            ];
            foreach ($extras as [$title, $cat, $amt, $ago]) {
                $date = now()->subDays($ago);
                $this->put($t, [
                    'restaurant_id' => $rid,
                    'title|name|description' => $title,
                    'category' => $cat,
                    'amount' => $amt,
                    'date|expense_date|spent_at' => $date,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        });

        /* ---------- Tax ---------- */
        $this->module('tax_settings', function () use ($rid) {
            $t = $this->tableOf(['tax_settings']);
            foreach ([['Sales Tax (GST)', 16, 1], ['Service Charge', 5, 0]] as [$name, $rate, $active]) {
                $this->put($t, [
                    'restaurant_id' => $rid,
                    'name|title|tax_name' => $name,
                    'rate|percentage|tax_rate|value|amount' => $rate,
                    'type|tax_type' => 'percentage',
                    'is_active|active|enabled|status' => $active,
                ]);
            }
        });

        /* ---------- Discounts ---------- */
        $this->module('discounts', function () use ($rid) {
            $t = $this->tableOf(['discounts']);
            // [naam, code, type, value, min order, start, end, active, detail]
            $rows = [
                ['Student Discount', 'STUDENT10', 'percentage', 10, 0, -30, 90, 1, 'Student card dikhane par 10% off'],
                ['Family Feast', 'FAMILY15', 'percentage', 15, 4000, -30, 90, 1, 'Rs. 4000 se upar ke bill par 15% off'],
                ['Happy Hour (3pm - 6pm)', 'HAPPY20', 'percentage', 20, 0, -30, 60, 1, 'Dopahar 3 se 6 baje tak sirf drinks aur desserts par'],
                ['Weekend Special', 'WEEKEND10', 'percentage', 10, 2500, -30, 60, 1, 'Jumma aur Hafta ko 10% off'],
                ['Flat Rs. 500 Off', 'SAVE500', 'fixed', 500, 5000, -15, 45, 1, 'Rs. 5000 ke bill par Rs. 500 off'],
                ['Winter Special', 'WINTER10', 'percentage', 10, 3000, -10, 80, 1, 'Sardiyon mein karahi par 10% off'],
                ['New Year Offer', 'NEWYEAR15', 'percentage', 15, 2000, 15, 24, 1, '25 Dec se 2 Jan tak'],
                ['Staff Meal', 'STAFF50', 'percentage', 50, 0, -90, 270, 0, 'Sirf staff ke liye (abhi band)'],
            ];
            foreach ($rows as [$name, $code, $type, $val, $min, $start, $end, $active, $note]) {
                $this->put($t, [
                    'restaurant_id' => $rid,
                    'name|title|discount_name' => $name,
                    'code|coupon_code|promo_code' => $code,
                    'type|discount_type' => $type,
                    'value|amount|discount_value|percentage' => $val,
                    'min_order|min_order_amount|minimum_amount|min_amount|min_spend' => $min,
                    'starts_at|start_date|valid_from|start' => now()->startOfDay()->addDays($start),
                    'ends_at|end_date|valid_until|valid_to|expires_at|end' => now()->endOfDay()->addDays($end),
                    'is_active|active|enabled|status' => $active,
                    'description|notes|details' => $note,
                ]);
            }
        });

        $this->printReport();
    }

    private function printReport(): void
    {
        $c = $this->command;
        if (! $c) {
            return;
        }

        $c->newLine();
        foreach (['suppliers', 'ingredients', 'purchase_orders', 'purchase_order_items', 'reservations', 'shifts',
                     'staff_attendances', 'payrolls', 'expenses', 'tax_settings', 'discounts'] as $t) {
            if (Schema::hasTable($t)) {
                $c->line(str_pad($t, 24) . DB::table($t)->count() . ' rows');
            }
        }

        foreach (['errors' => 'ERRORS', 'missing' => 'TABLE NAHI MILI', 'enum' => 'ENUM MISMATCH'] as $k => $label) {
            if ($this->report[$k]) {
                $c->newLine();
                $c->warn($label . ':');
                foreach (array_unique($this->report[$k]) as $line) {
                    $c->line('  - ' . $line);
                }
            }
        }
        foreach (['ignored' => 'IGNORED (column nahi mila)', 'autofilled' => 'AUTO-FILLED (required column, default daali)'] as $k => $label) {
            if ($this->report[$k]) {
                $c->newLine();
                $c->warn($label . ':');
                foreach ($this->report[$k] as $table => $cols) {
                    $c->line("  - $table: " . implode(', ', array_unique($cols)));
                }
            }
        }
    }
}