<x-staff-layout title="Dashboard">
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-slate-500">My Orders Today</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $todayOrders }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-slate-500">Pending Orders</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">{{ $pendingOrders }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-slate-500">Today's Status</p>
            <p class="text-lg font-bold mt-1 {{ $todayAttendance && $todayAttendance->clock_in ? 'text-green-600' : 'text-red-500' }}">
                {{ $todayAttendance && $todayAttendance->clock_in ? 'Clocked In' : 'Not Clocked In' }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-sm font-bold text-slate-800 mb-2">Quick Actions</h3>
        <div class="flex gap-3">
            <a href="{{ route('staff.orders.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ New Order</a>
            <a href="{{ route('staff.attendance.index') }}" class="border border-gray-200 px-4 py-2 rounded-lg text-sm font-semibold text-slate-600">Mark Attendance</a>
        </div>
    </div>
</x-staff-layout>