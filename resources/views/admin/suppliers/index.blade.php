<x-admin-layout title="Suppliers">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Suppliers</h2>
        <p class="text-sm text-slate-500 mt-1">Manage your ingredient vendors</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($suppliers as $sup)
                    <tr class="hover:bg-gray-50/60 transition-colors" x-data="{ editing: false }">
                        <td class="px-6 py-4">
                            <div x-show="!editing" class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">🚚</div>
                                <span class="font-medium text-slate-800">{{ $sup->name }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.suppliers.update', $sup) }}" x-show="editing" class="space-y-2">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $sup->name }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <input type="text" name="contact" value="{{ $sup->contact }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full" placeholder="Contact">
                                <input type="email" name="email" value="{{ $sup->email }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full" placeholder="Email">
                                <button type="submit" class="text-orange-500 text-xs font-semibold">Save</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ $sup->contact ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ $sup->email ?? '-' }}</td>
                        <td class="px-6 py-4 text-right" x-show="!editing">
                            <div class="flex justify-end gap-4 text-xs font-semibold">
                                <button @click="editing = !editing" class="text-blue-600 hover:text-blue-700">Edit</button>
                                <form method="POST" action="{{ route('admin.suppliers.destroy', $sup) }}" onsubmit="return confirm('Delete this supplier?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No suppliers yet — add your first one to get started.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($suppliers->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $suppliers->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add New Supplier</h3>
            <p class="text-xs text-slate-400 mb-4">Vendor for ingredient procurement</p>
            <form method="POST" action="{{ route('admin.suppliers.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Supplier name"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="text" name="contact" placeholder="Contact number"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">

                <input type="email" name="email" placeholder="Email address"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Supplier
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>