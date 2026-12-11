<x-admin-layout title="Orders">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Orders</h2>
            <p class="text-sm text-slate-500 mt-1">Manage dine-in, takeaway & delivery orders</p>
        </div>
        <a href="{{ route('admin.orders.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">
            + New Order
        </a>
    </div>

    <div class="flex gap-2 mb-4">
        @php $statuses = ['' => 'All', 'pending' => 'Pending', 'preparing' => 'Preparing', 'ready' => 'Ready', 'served' => 'Served', 'cancelled' => 'Cancelled']; @endphp
        @foreach ($statuses as $value => $label)
            <a href="{{ route('admin.orders.index', ['status' => $value]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold {{ request('status', '') == $value ? 'bg-orange-500 text-white' : 'bg-white border border-gray-200 text-slate-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
            <tr>
                <th class="px-6 py-4">Order #</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Table</th>
                <th class="px-6 py-4">Type</th>
                <th class="px-6 py-4">Items</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Time</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($orders as $order)
                @php
                    $statusColors = [
                        'pending' => 'bg-amber-100 text-amber-700',
                        'preparing' => 'bg-blue-100 text-blue-700',
                        'ready' => 'bg-green-100 text-green-700',
                        'served' => 'bg-slate-100 text-slate-600',
                        'cancelled' => 'bg-red-100 text-red-700',
                    ];
                    $isOnline = $order->source === 'online';
                    $isNewOnline = $isOnline && $order->status === 'pending';
                    $tableText = $order->table->table_number ?? $order->table_label ?? '-';
                @endphp
                <tr class="hover:bg-gray-50/60 transition-colors {{ $isNewOnline ? 'bg-amber-50/60' : '' }}">
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800">#{{ $order->id }}</div>
                        @if ($order->code)
                            <div class="text-xs text-slate-400 font-mono">{{ $order->code }}</div>
                        @endif
                        @if ($isOnline)
                            <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wide bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full">Online</span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        @if ($order->customer_name)
                            <div class="font-medium text-slate-800">{{ $order->customer_name }}</div>
                            @if ($order->customer_phone)
                                <a href="tel:{{ $order->customer_phone }}" class="text-xs text-slate-500 hover:text-orange-600">{{ $order->customer_phone }}</a>
                            @endif
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-slate-600 font-medium">{{ $tableText }}</td>

                    <td class="px-6 py-4 capitalize text-slate-600">{{ str_replace('_', ' ', $order->order_type) }}</td>

                    <td class="px-6 py-4 text-slate-500">
                        <div class="text-slate-700 font-medium">{{ $order->items->sum('quantity') }} items</div>
                        <ul class="text-xs text-slate-500 mt-1 space-y-0.5">
                            @foreach ($order->items as $line)
                                <li>{{ $line->quantity }} x {{ $line->menuItem->name ?? 'Item' }}</li>
                            @endforeach
                        </ul>
                        @if ($order->note)
                            <div class="text-xs text-amber-700 mt-1">Note: {{ $order->note }}</div>
                        @endif
                    </td>

                    <td class="px-6 py-4 font-semibold text-slate-800">Rs. {{ number_format($order->total, 0) }}</td>

                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                @foreach (['pending', 'preparing', 'ready', 'served', 'cancelled'] as $s)
                                    <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>

                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <span class="text-xs text-slate-400">{{ $order->created_at->format('d M, h:i A') }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-14 text-center">
                        <p class="text-slate-400 text-sm">No orders found.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        @if ($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $orders->links() }}</div>
        @endif
    </div>

    {{-- Har 30 second mein page refresh, taake naye online orders khud aa jayen.
         Agar koi status dropdown khula/focus mein ho to refresh nahi hota. --}}
    <script>
        setTimeout(function () {
            var el = document.activeElement;
            if (!el || el.tagName !== 'SELECT') {
                window.location.reload();
            }
        }, 30000);
    </script>
</x-admin-layout>