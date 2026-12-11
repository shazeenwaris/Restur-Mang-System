<x-admin-layout title="Shifts">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Shifts</h2>
        <p class="text-sm text-slate-500 mt-1">Define working shifts for staff scheduling</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Shift Name</th>
                    <th class="px-6 py-4">Start Time</th>
                    <th class="px-6 py-4">End Time</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($shifts as $shift)
                    <tr class="hover:bg-gray-50/60 transition-colors" x-data="{ editing: false }">
                        <td class="px-6 py-4">
                            <div x-show="!editing" class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">⏰</div>
                                <span class="font-medium text-slate-800">{{ $shift->name }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.shifts.update', $shift) }}" x-show="editing" class="space-y-2">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $shift->name }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <input type="time" name="start_time" value="{{ $shift->start_time }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <input type="time" name="end_time" value="{{ $shift->end_time }}" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-full">
                                <button type="submit" class="text-orange-500 text-xs font-semibold">Save</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }}</td>
                        <td class="px-6 py-4 text-slate-500" x-show="!editing">{{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}</td>
                        <td class="px-6 py-4 text-right" x-show="!editing">
                            <div class="flex justify-end gap-4 text-xs font-semibold">
                                <button @click="editing = !editing" class="text-blue-600 hover:text-blue-700">Edit</button>
                                <form method="POST" action="{{ route('admin.shifts.destroy', $shift) }}" onsubmit="return confirm('Delete this shift?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No shifts yet — add your first one to get started.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($shifts->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $shifts->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add New Shift</h3>
            <p class="text-xs text-slate-400 mb-4">e.g. Morning, Evening, Night</p>
            <form method="POST" action="{{ route('admin.shifts.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Shift name"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Start Time</label>
                    <input type="time" name="start_time" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">End Time</label>
                    <input type="time" name="end_time" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                </div>
                @error('end_time') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    + Add Shift
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>