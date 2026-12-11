<x-admin-layout title="Staff">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Staff</h2>
            <p class="text-sm text-slate-500 mt-1">Manage your restaurant team</p>
        </div>
        <a href="{{ route('admin.staff.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">
            + Add Staff
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search staff by name..."
                   class="border border-gray-200 rounded-lg px-4 py-2 text-sm w-full focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Search</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
            <tr>
                <th class="px-6 py-4">Name</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Phone</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse ($staff as $member)
                <tr class="hover:bg-gray-50/60 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if ($member->profile_image)
                                <img src="{{ Storage::url($member->profile_image) }}" class="w-9 h-9 rounded-full object-cover">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium text-slate-800">{{ $member->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-500">{{ $member->email }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $member->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-4 text-xs font-semibold">
                            <a href="{{ route('admin.staff.edit', $member) }}" class="text-blue-600 hover:text-blue-700">Edit</a>
                            <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" onsubmit="return confirm('Delete this staff member?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-14 text-center">
                        <p class="text-slate-400 text-sm">No staff members yet.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        @if ($staff->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $staff->links() }}</div>
        @endif
    </div>
</x-admin-layout>