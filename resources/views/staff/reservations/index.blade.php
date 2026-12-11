<x-staff-layout title="Reservations">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Reservations</h2>
        <p class="text-sm text-slate-500 mt-1">Today's and upcoming table bookings</p>
    </div>

    <div class="flex gap-2 mb-4">
        @php $statuses = ['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled']; @endphp
        @foreach ($statuses as $value => $label)
            <a href="{{ route('staff.reservations.index', ['status' => $value]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold {{ request('status', '') == $value ? 'bg-orange-500 text-white' : 'bg-white border border-gray-200 text-slate-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
            <tr>
                <th class="px-6 py-4">Guest</th>
                <th class="px-6 py-4">Table</th>
                <th class="px-6 py-4">Date & Time</th>
                <th class="px-6 py-4">Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($reservations as $res)
                @php
                    $statusColors = ['pending' => 'bg-amber-100 text-amber-700', 'confirmed' => 'bg-green-100 text-green-700', 'cancelled' => 'bg-red-100 text-red-700'];
                @endphp
                <tr class="hover:bg-gray-50/60 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-800">{{ $res->customer_name }}</p>
                        <p class="text-xs text-slate-400">{{ $res->customer_phone }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $res->table->table_number ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ \Carbon\Carbon::parse($res->reservation_time)->format('d M, h:i A') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$res->status] }}">
                            {{ ucfirst($res->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-14 text-center">
                        <p class="text-slate-400 text-sm">No reservations found.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        @if ($reservations->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $reservations->links() }}</div>
        @endif
    </div>
</x-staff-layout>