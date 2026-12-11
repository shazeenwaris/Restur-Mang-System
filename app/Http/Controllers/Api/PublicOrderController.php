<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\TableModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicOrderController extends Controller
{
    // GET /api/v1/restaurants/{slug}: menu (Next.js ka /r/[slug] page)
    public function restaurant(string $slug): JsonResponse
    {
        $restaurant = Restaurant::where('slug', $slug)->firstOrFail();
        $settings = $this->settingsOf($restaurant);

        $categories = Category::where('restaurant_id', $restaurant->id)
            ->orderBy('id')
            ->get(['id', 'name']);

        $items = MenuItem::where('restaurant_id', $restaurant->id)->orderBy('id')->get();

        return response()->json(['data' => [
            'name' => $restaurant->name,
            'slug' => $restaurant->slug,
            'tagline' => $settings['tagline'] ?? null,
            'currency' => $settings['currency'] ?? 'PKR',
            'address' => $restaurant->address,
            'phone' => $restaurant->phone,
            'hours' => $settings['hours'] ?? null,
            'categories' => $categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values(),
            'items' => $items->map(fn ($i) => [
                'id' => $i->id,
                'category_id' => $i->category_id,
                'name' => $i->name,
                'description' => null, // abhi menu_items mein description column nahi
                'price' => (float) $i->selling_price,
                'available' => (bool) $i->is_available,
                'image' => $i->image ? asset('storage/' . $i->image) : null,
            ])->values(),
        ]]);
    }

    // POST /api/v1/restaurants/{slug}/orders: customer ka order
    public function store(Request $request, string $slug): JsonResponse
    {
        $restaurant = Restaurant::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'type' => ['required', 'in:dine_in,takeaway'],
            'table' => ['nullable', 'string', 'max:20', 'required_if:type,dine_in'],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^\+?\d{10,13}$/'],
            'note' => ['nullable', 'string', 'max:300'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        // Ek hi dish do baar aaye to quantity jor do
        $qtyById = [];
        foreach ($data['items'] as $line) {
            $qtyById[$line['id']] = ($qtyById[$line['id']] ?? 0) + $line['qty'];
        }

        // Qeemat hamesha DATABASE se, browser ki bheji hui qeemat par bharosa nahi
        $menu = MenuItem::where('restaurant_id', $restaurant->id)
            ->whereIn('id', array_keys($qtyById))
            ->get()
            ->keyBy('id');

        foreach ($qtyById as $id => $qty) {
            $m = $menu->get($id);
            if (! $m || ! $m->is_available || $qty > 50) {
                throw ValidationException::withMessages([
                    'items' => 'Some items in your cart are no longer available. Please refresh the menu.',
                ]);
            }
        }

        $tableId = null;
        if ($data['type'] === 'dine_in') {
            $tableId = TableModel::where('restaurant_id', $restaurant->id)
                ->where('table_number', $data['table'])
                ->value('id');
        }

        $code = $this->newCode();

        $order = DB::transaction(function () use ($restaurant, $data, $qtyById, $menu, $tableId, $code) {
            $subtotal = 0;
            $lines = [];

            foreach ($qtyById as $id => $qty) {
                $price = (float) $menu[$id]->selling_price;
                $lineTotal = round($price * $qty, 2);
                $subtotal += $lineTotal;
                $lines[] = [
                    'menu_item_id' => $id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $lineTotal,
                ];
            }

            // Tax aur discount abhi 0 hain (tax settings baad mein jorenge)
            $order = Order::unguarded(fn () => Order::create([
                'restaurant_id' => $restaurant->id,
                'code' => $code,
                'table_id' => $tableId,
                'staff_id' => null,
                'order_type' => $data['type'],
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total' => $subtotal,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['phone'],
                'table_label' => $data['table'] ?? null,
                'note' => $data['note'] ?? null,
                'source' => 'online',
            ]));

            foreach ($lines as $line) {
                OrderItem::unguarded(fn () => OrderItem::create($line + ['order_id' => $order->id]));
            }

            return $order;
        });

        return response()->json(['data' => ['code' => $order->code]], 201);
    }

    // GET /api/v1/orders/{code}: order ki halat (Next.js ka /order/[code] page)
    public function show(string $code): JsonResponse
    {
        $order = Order::with(['items.menuItem', 'restaurant'])
            ->where('code', strtoupper($code))
            ->firstOrFail();

        $settings = $order->restaurant ? $this->settingsOf($order->restaurant) : [];

        return response()->json(['data' => [
            'code' => $order->code,
            // Tumhare dashboard mein "served" hai, frontend "completed" samajhta hai
            'status' => $order->status === 'served' ? 'completed' : $order->status,
            'type' => $order->order_type,
            'table' => $order->table_label,
            'total' => (float) $order->total,
            'currency' => $settings['currency'] ?? 'PKR',
            'items' => $order->items->map(fn ($i) => [
                'name' => $i->menuItem?->name ?? 'Item',
                'qty' => (int) $i->quantity,
                'price' => (float) $i->unit_price,
            ])->values(),
            'restaurant' => [
                'name' => $order->restaurant?->name,
                'slug' => $order->restaurant?->slug,
            ],
        ]]);
    }

    private function settingsOf(Restaurant $restaurant): array
    {
        return is_array($restaurant->settings) ? $restaurant->settings : [];
    }

    // 6 harf ka code, milte julte harf (0/O, 1/I) nahi
    private function newCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
