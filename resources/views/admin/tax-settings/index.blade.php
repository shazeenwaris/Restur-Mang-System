<x-admin-layout title="Tax Settings">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Tax Settings</h2>
        <p class="text-sm text-slate-500 mt-1">Configure tax rates applied to orders</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Percentage</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($taxSettings as $tax)
                    <tr class="hover:bg-gray-50/60 transition-colors" x-data="{ editing: false }">
                        <td class="px-6 py-4">
                            <span x-show="!editing" class="font-medium text-slate-800">{{ $tax->name }}</span>
                            <form method="POST" action="{{ route('admin.tax-settings.update', $tax) }}" x-show="editing" class="flex gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $tax->name }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <input type="number" step="0.01" name="percentage" value="{{ $tax->percentage }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-24">
                                <button type="submit" class="text-orange-500 text-xs font-semibold">Save</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-slate-600" x-show="!editing">{{ $tax->percentage }}%</td>
                        <td class="px-6 py-4" x-show="!editing">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $tax->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $tax->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right" x-show="!editing">
                            <div class="flex justify-end gap-4 text-xs font-semibold">
                                <button @click="editing = !editing" class="text-blue-600 hover:text-blue-700">Edit</button>
                                <form method="POST" action="{{ route('admin.tax-settings.destroy', $tax) }}" onsubmit="return confirm('Delete this tax setting?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No tax settings yet.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($taxSettings->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $taxSettings->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add Tax Rate</h3>
            <p class="text-xs text-slate-400 mb-4">e.g. GST, Service Charge</p>
            <form method="POST" action="{{ route('admin.tax-settings.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Tax name"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <input type="number" step="0.01" name="percentage" placeholder="Percentage (%)"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('percentage') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Tax
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>