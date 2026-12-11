<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\TableModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('restaurant_id', auth()->user()->restaurant_id)
            ->with(['table', 'items.menuItem']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('staff.orders.index', compact('orders'));
    }


    public function create()
    {
        $menuItems = MenuItem::where('restaurant_id', auth()->user()->restaurant_id)
            ->where('is_available', true)
            ->get();

        $tables = TableModel::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('staff.orders.create', compact('menuItems', 'tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'order_type' => 'required|in:dine_in,takeaway,delivery',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);
                $lineTotal = $menuItem->selling_price * $item['quantity'];
                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $menuItem->selling_price,
                    'subtotal' => $lineTotal,
                ];
            }

            $taxAmount = $request->input('tax_amount', 0);
            $discountAmount = $request->input('discount_amount', 0);
            $total = $subtotal + $taxAmount - $discountAmount;

            $order = Order::create([
                'restaurant_id' => auth()->user()->restaurant_id,
                'table_id' => $validated['table_id'] ?? null,
                'staff_id' => auth()->id(),
                'order_type' => $validated['order_type'],
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total' => $total,
            ]);

            foreach ($orderItemsData as $data) {
                $order->items()->create($data);

                $menuItem = MenuItem::with('ingredients')->find($data['menu_item_id']);
                foreach ($menuItem->ingredients as $ingredient) {
                    $requiredQty = $ingredient->pivot->quantity_required * $data['quantity'];
                    Ingredient::where('id', $ingredient->id)->decrement('current_stock', $requiredQty);
                }
            }

            if ($order->table_id) {
                TableModel::where('id', $order->table_id)->update(['status' => 'occupied']);
            }
        });

        return redirect()->route('staff.orders.index')->with('success', 'Order placed successfully.');
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,cancelled',
        ]);

        $order->update($validated);

        if ($validated['status'] === 'served' && $order->table_id) {
            TableModel::where('id', $order->table_id)->update(['status' => 'free']);
        }

        return back()->with('success', 'Order status updated.');
    }
 
}