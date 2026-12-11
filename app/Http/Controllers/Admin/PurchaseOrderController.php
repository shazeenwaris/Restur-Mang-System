<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::where('restaurant_id', auth()->user()->restaurant_id)
            ->with(['supplier', 'items.ingredient'])
            ->latest()
            ->paginate(10);

        return view('admin.purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('restaurant_id', auth()->user()->restaurant_id)->get();
        $ingredients = Ingredient::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('admin.purchase-orders.create', compact('suppliers', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.ingredient_id' => 'required|exists:ingredients,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_cost'];
            }

            $purchaseOrder = PurchaseOrder::create([
                'restaurant_id' => auth()->user()->restaurant_id,
                'supplier_id' => $validated['supplier_id'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
            ]);

            foreach ($validated['items'] as $item) {
                $purchaseOrder->items()->create([
                    'ingredient_id' => $item['ingredient_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                ]);
            }
        });

        return redirect()->route('admin.purchase-orders.index')->with('success', 'Purchase order created successfully.');
    }

    public function markReceived(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('error', 'This purchase order is already received.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            foreach ($purchaseOrder->items as $item) {
                Ingredient::where('id', $item->ingredient_id)
                    ->increment('current_stock', $item->quantity);
            }

            $purchaseOrder->update(['status' => 'received']);
        });

        return back()->with('success', 'Stock received and inventory updated.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return back()->with('success', 'Purchase order deleted successfully.');
    }
}