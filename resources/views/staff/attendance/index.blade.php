<x-staff-layout title="Attendance">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Attendance</h2>
        <p class="text-sm text-slate-500 mt-1">Clock in and out for your shift</p>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Shift</th>
                    <th class="px-6 py-4">Clock In</th>
                    <th class="px-6 py-4">Clock Out</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($attendances as $att)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-800">{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $att->shift->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('h:i A') : '-' }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('h:i A') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No attendance records yet.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($attendances->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $attendances->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Today's Status</h3>
            @if ($today)
                <p class="text-xs text-slate-400 mb-4">
                    In: {{ $today->clock_in ? \Carbon\Carbon::parse($today->clock_in)->format('h:i A') : 'Not clocked in' }}
                    | Out: {{ $today->clock_out ? \Carbon\Carbon::parse($today->clock_out)->format('h:i A') : 'Not clocked out' }}
                </p>
            @else
                <p class="text-xs text-slate-400 mb-4">You haven't clocked in today.</p>
            @endif

            <form method="POST" action="{{ route('staff.attendance.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Shift</label>
                    <select name="shift_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        <option value="">Select Shift</option>
                        @foreach ($shifts as $sh)
                            <option value="{{ $sh->id }}">{{ $sh->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" name="action" value="clock_in"
                            class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold">
                        Clock In
                    </button>
                    <button type="submit" name="action" value="clock_out"
                            class="flex-1 bg-slate-800 hover:bg-slate-900 text-white py-2.5 rounded-lg text-sm font-semibold">
                        Clock Out
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-staff-layout>