<x-admin-layout title="New Order">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">New Order</h2>
        <p class="text-sm text-slate-500 mt-1">Select items and confirm order details</p>
    </div>

    <form method="POST" action="{{ route('admin.orders.store') }}" x-data="orderForm()">
        @csrf

        <div class="grid grid-cols-3 gap-6">
            {{-- Menu Items --}}
            <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Menu Items</h3>
                <div class="grid grid-cols-2 gap-3 max-h-[500px] overflow-y-auto pr-2">
                    @foreach ($menuItems as $item)
                        <div class="border border-gray-200 rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-slate-800 text-sm">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">Rs. {{ number_format($item->selling_price, 0) }}</p>
                            </div>
                            <button type="button" @click="addItem({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->selling_price }})"
                                    class="w-8 h-8 rounded-full bg-orange-50 text-orange-500 hover:bg-orange-500 hover:text-white text-lg font-bold transition-colors">
                                +
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Order Summary</h3>

                <div class="space-y-3 mb-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Order Type</label>
                        <select name="order_type" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <option value="dine_in">Dine In</option>
                            <option value="takeaway">Takeaway</option>
                            <option value="delivery">Delivery</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Table (optional)</label>
                        <select name="table_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <option value="">No Table</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}">{{ $table->table_number }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-3 space-y-2 max-h-64 overflow-y-auto">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex-1">
                                <p class="text-slate-700" x-text="item.name"></p>
                                <p class="text-xs text-slate-400" x-text="'Rs. ' + item.price + ' x ' + item.quantity"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="decreaseQty(index)" class="w-6 h-6 rounded-full bg-gray-100 text-slate-600">-</button>
                                <span class="text-sm w-4 text-center" x-text="item.quantity"></span>
                                <button type="button" @click="increaseQty(index)" class="w-6 h-6 rounded-full bg-gray-100 text-slate-600">+</button>
                            </div>
                            <input type="hidden" :name="'items[' + index + '][menu_item_id]'" :value="item.id">
                            <input type="hidden" :name="'items[' + index + '][quantity]'" :value="item.quantity">
                        </div>
                    </template>
                    <p x-show="items.length === 0" class="text-xs text-slate-400 text-center py-4">No items added yet.</p>
                </div>

                <div class="border-t border-gray-100 mt-4 pt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-medium" x-text="'Rs. ' + subtotal()"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-xs text-slate-500 flex-1">Tax (Rs.)</label>
                        <input type="number" name="tax_amount" x-model="tax" min="0" step="0.01" class="w-24 border border-gray-200 rounded-lg px-2 py-1 text-sm text-right">
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-xs text-slate-500 flex-1">Discount (Rs.)</label>
                        <input type="number" name="discount_amount" x-model="discount" min="0" step="0.01" class="w-24 border border-gray-200 rounded-lg px-2 py-1 text-sm text-right">
                    </div>
                    <div class="flex justify-between text-base font-bold pt-2 border-t border-gray-100">
                        <span>Total</span>
                        <span class="text-orange-500" x-text="'Rs. ' + total()"></span>
                    </div>
                </div>

                <button type="submit" :disabled="items.length === 0"
                        class="w-full mt-5 bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    Place Order
                </button>
            </div>
        </div>
    </form>

    <script>
        function orderForm() {
            return {
                items: [],
                tax: 0,
                discount: 0,
                addItem(id, name, price) {
                    const existing = this.items.find(i => i.id === id);
                    if (existing) {
                        existing.quantity++;
                    } else {
                        this.items.push({ id, name, price, quantity: 1 });
                    }
                },
                increaseQty(index) {
                    this.items[index].quantity++;
                },
                decreaseQty(index) {
                    if (this.items[index].quantity > 1) {
                        this.items[index].quantity--;
                    } else {
                        this.items.splice(index, 1);
                    }
                },
                subtotal() {
                    return this.items.reduce((sum, i) => sum + (i.price * i.quantity), 0).toFixed(0);
                },
                total() {
                    const sub = parseFloat(this.subtotal());
                    const tax = parseFloat(this.tax) || 0;
                    const disc = parseFloat(this.discount) || 0;
                    return (sub + tax - disc).toFixed(0);
                }
            }
        }
    </script>
</x-admin-layout>