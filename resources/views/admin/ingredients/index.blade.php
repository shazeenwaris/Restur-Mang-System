<x-admin-layout title="Ingredients">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Ingredients</h2>
        <p class="text-sm text-slate-500 mt-1">Track stock levels used in your recipes</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ingredients..."
                           class="border border-gray-200 rounded-lg px-4 py-2 text-sm w-full focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Search</button>
                </form>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Unit</th>
                    <th class="px-6 py-4">Current Stock</th>
                    <th class="px-6 py-4">Reorder Level</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($ingredients as $ing)
                    <tr class="hover:bg-gray-50/60 transition-colors" x-data="{ editing: false }">
                        <td class="px-6 py-4">
                            <div x-show="!editing" class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">🧺</div>
                                <span class="font-medium text-slate-800">{{ $ing->name }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.ingredients.update', $ing) }}" x-show="editing" class="space-y-2">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $ing->name }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <input type="text" name="unit" value="{{ $ing->unit }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full" placeholder="Unit">
                                <input type="number" step="0.01" name="current_stock" value="{{ $ing->current_stock }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full" placeholder="Stock">
                                <input type="number" step="0.01" name="reorder_level" value="{{ $ing->reorder_level }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full" placeholder="Reorder Level">
                                <button type="submit" class="text-orange-500 text-xs font-semibold">Save</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ $ing->unit }}</td>
                        <td class="px-6 py-4" x-show="!editing">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $ing->current_stock <= $ing->reorder_level ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $ing->current_stock }} {{ $ing->unit }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ $ing->reorder_level }} {{ $ing->unit }}</td>
                        <td class="px-6 py-4 text-right" x-show="!editing">
                            <div class="flex justify-end gap-4 text-xs font-semibold">
                                <button @click="editing = !editing" class="text-blue-600 hover:text-blue-700">Edit</button>
                                <form method="POST" action="{{ route('admin.ingredients.destroy', $ing) }}" onsubmit="return confirm('Delete this ingredient?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No ingredients yet — add your first one to get started.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($ingredients->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $ingredients->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add New Ingredient</h3>
            <p class="text-xs text-slate-400 mb-4">e.g. Tomato, Chicken, Flour</p>
            <form method="POST" action="{{ route('admin.ingredients.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Ingredient name"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="text" name="unit" placeholder="Unit (kg, litre, pcs)"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('unit') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="number" step="0.01" name="current_stock" placeholder="Current Stock"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('current_stock') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="number" step="0.01" name="reorder_level" placeholder="Reorder Level"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('reorder_level') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Ingredient
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>