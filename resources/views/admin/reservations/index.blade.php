<x-admin-layout title="Reservations">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Reservations</h2>
        <p class="text-sm text-slate-500 mt-1">Manage table bookings and guest details</p>
    </div>

    <div class="flex gap-2 mb-4">
        @php $statuses = ['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled']; @endphp
        @foreach ($statuses as $value => $label)
            <a href="{{ route('admin.reservations.index', ['status' => $value]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold {{ request('status', '') == $value ? 'bg-orange-500 text-white' : 'bg-white border border-gray-200 text-slate-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Guest</th>
                    <th class="px-6 py-4">Table</th>
                    <th class="px-6 py-4">Date & Time</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($reservations as $res)
                    @php
                        $statusColors = [
                            'pending' => 'bg-amber-100 text-amber-700',
                            'confirmed' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                        ];
                    @endphp
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-800">{{ $res->customer_name }}</p>
                            <p class="text-xs text-slate-400">{{ $res->customer_phone }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $res->table->table_number ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ \Carbon\Carbon::parse($res->reservation_time)->format('d M, h:i A') }}</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.reservations.update', $res) }}">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 {{ $statusColors[$res->status] }}">
                                    @foreach (['pending', 'confirmed', 'cancelled'] as $s)
                                        <option value="{{ $s }}" {{ $res->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('admin.reservations.destroy', $res) }}" onsubmit="return confirm('Delete this reservation?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-xs font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No reservations yet.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($reservations->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $reservations->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">New Reservation</h3>
            <p class="text-xs text-slate-400 mb-4">Book a table for a guest</p>
            <form method="POST" action="{{ route('admin.reservations.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Table</label>
                    <select name="table_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        <option value="">Select Table</option>
                        @foreach ($tables as $table)
                            <option value="{{ $table->id }}">{{ $table->table_number }}</option>
                        @endforeach
                    </select>
                    @error('table_id') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Guest Name</label>
                    <input type="text" name="customer_name" placeholder="Full name"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('customer_name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Phone</label>
                    <input type="text" name="customer_phone" placeholder="03XX-XXXXXXX"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('customer_phone') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Date & Time</label>
                    <input type="datetime-local" name="reservation_time"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('reservation_time') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Book Table
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>