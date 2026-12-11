<x-admin-layout title="New Purchase Order">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">New Purchase Order</h2>
        <p class="text-sm text-slate-500 mt-1">Order ingredients from a supplier</p>
    </div>

    <form method="POST" action="{{ route('admin.purchase-orders.store') }}" x-data="poForm()" class="max-w-2xl">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Supplier</label>
                <select name="supplier_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">Select Supplier</option>
                    @foreach ($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </select>
                @error('supplier_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-t border-gray-100 pt-4">
                <label class="block text-sm font-bold text-slate-800 mb-3">Items</label>
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex gap-2 mb-2">
                        <select :name="'items[' + index + '][ingredient_id]'" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <option value="">Select Ingredient</option>
                            @foreach ($ingredients as $ing)
                                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
                            @endforeach
                        </select>
                        <input type="number" step="0.01" :name="'items[' + index + '][quantity]'" placeholder="Qty" x-model.number="row.quantity" class="w-24 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        <input type="number" step="0.01" :name="'items[' + index + '][unit_cost]'" placeholder="Unit Cost" x-model.number="row.unit_cost" class="w-28 border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        <button type="button" @click="removeRow(index)" class="text-red-500 text-xs px-2">✕</button>
                    </div>
                </template>
                <button type="button" @click="addRow()" class="text-orange-500 text-sm font-semibold mt-2">+ Add Item</button>
            </div>

            <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-700">Estimated Total</span>
                <span class="text-lg font-bold text-orange-500" x-text="'Rs. ' + total()"></span>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">
                Create Purchase Order
            </button>
        </div>
    </form>

    <script>
        function poForm() {
            return {
                rows: [{ quantity: 0, unit_cost: 0 }],
                addRow() {
                    this.rows.push({ quantity: 0, unit_cost: 0 });
                },
                removeRow(index) {
                    if (this.rows.length > 1) this.rows.splice(index, 1);
                },
                total() {
                    return this.rows.reduce((sum, r) => sum + ((r.quantity || 0) * (r.unit_cost || 0)), 0).toFixed(0);
                }
            }
        }
    </script>
</x-admin-layout>