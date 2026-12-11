<x-admin-layout title="Expenses">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Expenses</h2>
        <p class="text-sm text-slate-500 mt-1">Track operational costs</p>
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="category" value="{{ request('category') }}" placeholder="Filter by category..."
               class="border border-gray-200 rounded-lg px-4 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
    </form>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($expenses as $exp)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">📉</div>
                                <span class="font-medium text-slate-800">{{ $exp->title }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $exp->category }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-800">Rs. {{ number_format($exp->amount, 0) }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ \Carbon\Carbon::parse($exp->date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('admin.expenses.destroy', $exp) }}" onsubmit="return confirm('Delete this expense?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-xs font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No expenses recorded yet.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($expenses->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $expenses->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add Expense</h3>
            <p class="text-xs text-slate-400 mb-4">Record an operational cost</p>
            <form method="POST" action="{{ route('admin.expenses.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="title" placeholder="Expense title"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('title') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="text" name="category" placeholder="Category (e.g. Utilities)"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('category') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="number" step="0.01" name="amount" placeholder="Amount"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('amount') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="date" name="date"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('date') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Expense
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>