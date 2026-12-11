<x-admin-layout title="Purchase Orders">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Purchase Orders</h2>
            <p class="text-sm text-slate-500 mt-1">Order stock from suppliers and receive inventory</p>
        </div>
        <a href="{{ route('admin.purchase-orders.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">
            + New Purchase Order
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
            <tr>
                <th class="px-6 py-4">PO #</th>
                <th class="px-6 py-4">Supplier</th>
                <th class="px-6 py-4">Items</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($purchaseOrders as $po)
                <tr class="hover:bg-gray-50/60 transition-colors">
                    <td class="px-6 py-4 font-medium text-slate-800">#{{ $po->id }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $po->supplier->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $po->items->count() }} items</td>
                    <td class="px-6 py-4 font-semibold text-slate-800">Rs. {{ number_format($po->total_amount, 0) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $po->status == 'received' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ ucfirst($po->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-4 text-xs font-semibold">
                            @if ($po->status !== 'received')
                                <form method="POST" action="{{ route('admin.purchase-orders.receive', $po) }}" onsubmit="return confirm('Mark as received? This will update inventory stock.')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-700">Receive Stock</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.purchase-orders.destroy', $po) }}" onsubmit="return confirm('Delete this purchase order?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center">
                        <p class="text-slate-400 text-sm">No purchase orders yet.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        @if ($purchaseOrders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $purchaseOrders->links() }}</div>
        @endif
    </div>
</x-admin-layout>