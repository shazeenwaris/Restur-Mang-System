<x-admin-layout title="Dashboard">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total Orders</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_orders'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total Revenue</p>
            <p class="text-2xl font-bold text-green-600 mt-1">Rs. {{ number_format($stats['total_revenue'], 0) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total Customers</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['total_customers'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Pending Orders</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">{{ $stats['pending_orders'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border">
        <h2 class="text-base font-semibold text-slate-800 mb-4">Recent Orders</h2>
        <table class="w-full text-sm">
            <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="pb-2">Order #</th>
                <th class="pb-2">Type</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Total</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($recentOrders as $order)
                <tr class="border-b last:border-0">
                    <td class="py-2">#{{ $order->id }}</td>
                    <td class="py-2 capitalize">{{ str_replace('_', ' ', $order->order_type) }}</td>
                    <td class="py-2">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $order->status === 'served' ? 'bg-green-100 text-green-700' :
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="py-2">Rs. {{ number_format($order->total, 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-slate-400">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>