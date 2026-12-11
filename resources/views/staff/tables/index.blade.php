<x-staff-layout title="Tables">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Tables</h2>
        <p class="text-sm text-slate-500 mt-1">Update table availability</p>
    </div>

    <div class="grid grid-cols-3 gap-4">
        @forelse ($tables as $table)
            @php
                $statusStyles = ['free' => 'border-green-200 bg-green-50', 'occupied' => 'border-red-200 bg-red-50', 'reserved' => 'border-amber-200 bg-amber-50'];
                $badgeStyles = ['free' => 'bg-green-100 text-green-700', 'occupied' => 'bg-red-100 text-red-700', 'reserved' => 'bg-amber-100 text-amber-700'];
            @endphp
            <div class="rounded-2xl border p-5 {{ $statusStyles[$table->status] }}">
                <div class="flex justify-between items-start mb-3">
                    <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-lg shadow-sm">🪑</div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeStyles[$table->status] }}">
                        {{ ucfirst($table->status) }}
                    </span>
                </div>
                <p class="font-bold text-slate-800 text-base mb-3">{{ $table->table_number }}</p>
                <form method="POST" action="{{ route('staff.tables.update', $table) }}">
                    @csrf @method('PUT')
                    <select name="status" onchange="this.form.submit()"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs bg-white">
                        @foreach (['free', 'occupied', 'reserved'] as $s)
                            <option value="{{ $s }}" {{ $table->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl border border-gray-100 py-14 text-center">
                <p class="text-slate-400 text-sm">No tables yet.</p>
            </div>
        @endforelse
    </div>
</x-staff-layout>