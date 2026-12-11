<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        $payrolls = Payroll::whereHas('user', function ($q) {
            $q->where('restaurant_id', auth()->user()->restaurant_id);
        })
            ->where('month', $month)
            ->with('user')
            ->paginate(10);

        $staffList = User::where('restaurant_id', auth()->user()->restaurant_id)
            ->where('role', 'staff')
            ->get();

        return view('admin.payroll.index', compact('payrolls', 'staffList', 'month'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|string',
            'base_salary' => 'required|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
        ]);

        $deductions = $validated['deductions'] ?? 0;
        $netSalary = $validated['base_salary'] - $deductions;

        Payroll::updateOrCreate(
            ['user_id' => $validated['user_id'], 'month' => $validated['month']],
            [
                'base_salary' => $validated['base_salary'],
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'Payroll record saved successfully.');
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,pending',
        ]);

        $payroll->update($validated);

        return back()->with('success', 'Payroll status updated.');
    }
}