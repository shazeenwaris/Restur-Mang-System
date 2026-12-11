<x-admin-layout title="Tables">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Tables</h2>
        <p class="text-sm text-slate-500 mt-1">Manage seating and track table availability</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2">
            <div class="grid grid-cols-3 gap-4">
                @forelse ($tables as $table)
                    @php
                        $statusStyles = [
                            'free' => 'border-green-200 bg-green-50',
                            'occupied' => 'border-red-200 bg-red-50',
                            'reserved' => 'border-amber-200 bg-amber-50',
                        ];
                        $badgeStyles = [
                            'free' => 'bg-green-100 text-green-700',
                            'occupied' => 'bg-red-100 text-red-700',
                            'reserved' => 'bg-amber-100 text-amber-700',
                        ];
                    @endphp
                    <div class="rounded-2xl border p-5 {{ $statusStyles[$table->status] }}" x-data="{ editing: false }">
                        <div class="flex justify-between items-start mb-3">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-lg shadow-sm">🪑</div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeStyles[$table->status] }}">
                                {{ ucfirst($table->status) }}
                            </span>
                        </div>

                        <p class="font-bold text-slate-800 text-base mb-3" x-show="!editing">{{ $table->table_number }}</p>

                        <div x-show="!editing" class="flex gap-3 text-xs font-semibold">
                            <form method="POST" action="{{ route('admin.tables.update', $table) }}" class="flex-1">
                                @csrf @method('PUT')
                                <input type="hidden" name="table_number" value="{{ $table->table_number }}">
                                <select name="status" onchange="this.form.submit()"
                                        class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs bg-white">
                                    @foreach (['free', 'occupied', 'reserved'] as $s)
                                        <option value="{{ $s }}" {{ $table->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('Delete this table?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white rounded-2xl border border-gray-100 py-14 text-center">
                        <p class="text-slate-400 text-sm">No tables yet — add your first one to get started.</p>
                    </div>
                @endforelse
            </div>
            @if ($tables->hasPages())
                <div class="mt-4">{{ $tables->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add New Table</h3>
            <p class="text-xs text-slate-400 mb-4">e.g. T1, T2, VIP-1</p>
            <form method="POST" action="{{ route('admin.tables.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="table_number" placeholder="Table number"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('table_number') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Table
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>