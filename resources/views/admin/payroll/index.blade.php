<x-admin-layout title="Payroll">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Payroll</h2>
        <p class="text-sm text-slate-500 mt-1">Manage staff salaries by month</p>
    </div>

    <form method="GET" class="mb-4 flex items-center gap-2">
        <label class="text-sm text-slate-600">Month:</label>
        <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
               class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
    </form>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/70 text-slate-500 text-left uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-4">Staff</th>
                    <th class="px-6 py-4">Base Salary</th>
                    <th class="px-6 py-4">Deductions</th>
                    <th class="px-6 py-4">Net Salary</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($payrolls as $pay)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $pay->user->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-500">Rs. {{ number_format($pay->base_salary, 0) }}</td>
                        <td class="px-6 py-4 text-slate-500">Rs. {{ number_format($pay->deductions, 0) }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-800">Rs. {{ number_format($pay->net_salary, 0) }}</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.payroll.update', $pay) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 {{ $pay->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    <option value="pending" {{ $pay->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $pay->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <p class="text-slate-400 text-sm">No payroll records for this month.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            @if ($payrolls->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $payrolls->links() }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-sm font-bold text-slate-800 mb-1">Add Payroll Record</h3>
            <p class="text-xs text-slate-400 mb-4">Calculate net salary for a staff member</p>
            <form method="POST" action="{{ route('admin.payroll.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Staff</label>
                    <select name="user_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                        <option value="">Select Staff</option>
                        @foreach ($staffList as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Base Salary</label>
                    <input type="number" step="0.01" name="base_salary" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Deductions</label>
                    <input type="number" step="0.01" name="deductions" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                </div>

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200 transition-colors">
                    Save Payroll
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>