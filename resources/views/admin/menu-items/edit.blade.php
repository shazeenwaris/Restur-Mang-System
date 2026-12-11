<x-admin-layout title="Edit Menu Item">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                    <select name="category_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $menuItem->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $menuItem->cost_price) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('cost_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Selling Price</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $menuItem->selling_price) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                    @error('selling_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Replace Image</label>
                    @if ($menuItem->image)
                        <div class="flex items-center gap-3 mb-2">
                            <img src="{{ Storage::url($menuItem->image) }}" class="w-12 h-12 rounded-lg object-cover">
                            <span class="text-xs text-slate-400">Current image</span>
                        </div>
                    @endif
                    <input type="file" name="image" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_available" value="1" {{ $menuItem->is_available ? 'checked' : '' }} id="is_available" class="w-4 h-4 accent-orange-500">
                    <label for="is_available" class="text-sm text-slate-700">Available</label>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Recipe Ingredients</label>
                <div id="ingredient-rows" class="space-y-2">
                    @forelse ($menuItem->ingredients as $index => $ing)
                        <div class="flex gap-2 ingredient-row">
                            <select name="ingredients[{{ $index }}][id]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                                @foreach ($ingredients as $option)
                                    <option value="{{ $option->id }}" {{ $ing->id == $option->id ? 'selected' : '' }}>
                                        {{ $option->name }} ({{ $option->unit }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" step="0.01" name="ingredients[{{ $index }}][quantity]" value="{{ $ing->pivot->quantity_required }}" class="w-32 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        </div>
                    @empty
                        <div class="flex gap-2 ingredient-row">
                            <select name="ingredients[0][id]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                                <option value="">Select Ingredient</option>
                                @foreach ($ingredients as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }} ({{ $option->unit }})</option>
                                @endforeach
                            </select>
                            <input type="number" step="0.01" name="ingredients[0][quantity]" placeholder="Qty" class="w-32 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        </div>
                    @endforelse
                </div>
                <button type="button" onclick="addIngredientRow()" class="text-orange-500 text-sm font-semibold mt-2">+ Add Ingredient</button>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">Update</button>
                <a href="{{ route('admin.menu-items.index') }}" class="px-6 py-2.5 rounded-lg text-sm border border-gray-200 text-slate-600">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        let rowIndex = {{ $menuItem->ingredients->count() > 0 ? $menuItem->ingredients->count() : 1 }};
        function addIngredientRow() {
            const container = document.getElementById('ingredient-rows');
            const row = document.createElement('div');
            row.className = 'flex gap-2 ingredient-row';
            row.innerHTML = `
                <select name="ingredients[${rowIndex}][id]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">Select Ingredient</option>
                    @foreach ($ingredients as $ing)
                        <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="ingredients[${rowIndex}][quantity]" placeholder="Qty" class="w-32 border border-gray-200 rounded-lg px-3 py-2 text-sm">
            `;
            container.appendChild(row);
            rowIndex++;
        }
    </script>
</x-admin-layout>