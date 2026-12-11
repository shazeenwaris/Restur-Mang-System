<x-staff-layout title="Menu">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Menu</h2>
        <p class="text-sm text-slate-500 mt-1">Check item availability and pricing</p>
    </div>

    <form method="GET" class="flex gap-2 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search menu items..."
               class="border border-gray-200 rounded-lg px-4 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
        <select name="category_id" onchange="this.form.submit()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Search</button>
    </form>

    <div class="grid grid-cols-3 gap-4">
        @forelse ($menuItems as $item)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex gap-3">
                @if ($item->image)
                    <img src="{{ Storage::url($item->image) }}" class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                @else
                    <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center text-orange-500 flex-shrink-0">🍔</div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-slate-800 text-sm truncate">{{ $item->name }}</p>
                    <p class="text-xs text-slate-400">{{ $item->category->name ?? '-' }}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-semibold text-slate-800 text-sm">Rs. {{ number_format($item->selling_price, 0) }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $item->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $item->is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl border border-gray-100 py-14 text-center">
                <p class="text-slate-400 text-sm">No menu items found.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $menuItems->links() }}</div>
</x-staff-layout>