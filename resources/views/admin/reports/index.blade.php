<x-admin-layout title="Reports">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Reports & Analytics</h2>
        <p class="text-sm text-slate-500 mt-1">Sales trends, best-sellers, and profit margins</p>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-slate-500">Total Revenue</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">Rs. {{ number_format($totalRevenue, 0) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Sales Trend (Last 7 Days)</h3>
            <canvas id="salesChart" height="200"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Best-Selling Items</h3>
            <canvas id="bestSellersChart" height="200"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-bold text-slate-800">Profit Margin by Item</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
            <tr>
                <th class="px-6 py-4">Item</th>
                <th class="px-6 py-4">Qty Sold</th>
                <th class="px-6 py-4">Revenue</th>
                <th class="px-6 py-4">Profit</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($profitMargins as $row)
                <tr class="hover:bg-gray-50/60 transition-colors">
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $row->menuItem->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $row->qty }}</td>
                    <td class="px-6 py-4 text-slate-600">Rs. {{ number_format($row->revenue, 0) }}</td>
                    <td class="px-6 py-4 font-semibold {{ $row->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Rs. {{ number_format($row->profit, 0) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-14 text-center">
                        <p class="text-slate-400 text-sm">No sales data yet.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const salesTrend = @json($salesTrend);
            const bestSellers = @json($bestSellers);

            new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: salesTrend.map(d => d.date),
                    datasets: [{
                        label: 'Revenue',
                        data: salesTrend.map(d => d.total),
                        borderColor: '#F77A00',
                        backgroundColor: 'rgba(247, 122, 0, 0.1)',
                        fill: true,
                        tension: 0.3,
                    }]
                },
                options: { plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('bestSellersChart'), {
                type: 'doughnut',
                data: {
                    labels: bestSellers.map(d => d.menu_item ? d.menu_item.name : 'Item'),
                    datasets: [{
                        data: bestSellers.map(d => d.total_qty),
                        backgroundColor: ['#F77A00', '#FFB703', '#22C55E', '#3B82F6', '#EF4444'],
                    }]
                }
            });
        });
    </script>
</x-admin-layout>