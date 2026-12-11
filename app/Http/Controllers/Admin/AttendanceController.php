<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $attendances = StaffAttendance::whereHas('user', function ($q) {
            $q->where('restaurant_id', auth()->user()->restaurant_id);
        })
            ->whereDate('date', $date)
            ->with(['user', 'shift'])
            ->paginate(15);

        $staffList = User::where('restaurant_id', auth()->user()->restaurant_id)
            ->where('role', 'staff')
            ->get();

        $shifts = Shift::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('admin.attendance.index', compact('attendances', 'staffList', 'shifts', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
        ]);

        $clockIn = $validated['clock_in'] ? $validated['date'] . ' ' . $validated['clock_in'] : null;
        $clockOut = $validated['clock_out'] ? $validated['date'] . ' ' . $validated['clock_out'] : null;

        StaffAttendance::updateOrCreate(
            ['user_id' => $validated['user_id'], 'date' => $validated['date']],
            ['shift_id' => $validated['shift_id'], 'clock_in' => $clockIn, 'clock_out' => $clockOut]
        );

        return back()->with('success', 'Attendance recorded successfully.');
    }
}