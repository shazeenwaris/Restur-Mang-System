<x-admin-layout title="Menu Items">
    <div class="flex justify-between items-center mb-5">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search menu items..."
                   class="border rounded-lg px-3 py-2 text-sm w-64">
            <select name="category_id" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
        </form>

        <a href="{{ route('admin.menu-items.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            + Add Menu Item
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-slate-500 text-left">
            <tr>
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Cost Price</th>
                <th class="px-4 py-3">Selling Price</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($menuItems as $item)
                <tr class="border-t">
                    <td class="px-4 py-3">
                        @if ($item->image)
                            <img src="{{ Storage::url($item->image) }}" class="w-10 h-10 rounded-lg object-cover">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-gray-100"></div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $item->category->name ?? '-' }}</td>
                    <td class="px-4 py-3">Rs. {{ number_format($item->cost_price, 0) }}</td>
                    <td class="px-4 py-3 font-semibold">Rs. {{ number_format($item->selling_price, 0) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $item->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $item->is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.menu-items.edit', $item) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">No menu items found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $menuItems->links() }}</div>
</x-admin-layout>