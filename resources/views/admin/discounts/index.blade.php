<x-admin-layout title="Discounts">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Discounts</h2>
        <p class="text-sm text-slate-500 mt-1">Create discount codes for orders</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Code</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Value</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($discounts as $disc)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">🎟</div>
                                <span class="font-medium text-slate-800">{{ $disc->code }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 capitalize text-slate-600">{{ $disc->type }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $disc->type == 'percentage' ? $disc->value . '%' : 'Rs. ' . number_format($disc->value, 0) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $disc->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $disc->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('admin.discounts.destroy', $disc) }}" onsubmit="return confirm('Delete this discount?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-xs font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No discounts yet.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($discounts->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $discounts->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add Discount Code</h3>
            <p class="text-xs text-slate-400 mb-4">e.g. WELCOME10, EID20</p>
            <form method="POST" action="{{ route('admin.discounts.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="code" placeholder="Discount code"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('code') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <select name="type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                    <option value="percentage">Percentage</option>
                    <option value="fixed">Fixed Amount</option>
                </select>

                <input type="number" step="0.01" name="value" placeholder="Value"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('value') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Discount
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>