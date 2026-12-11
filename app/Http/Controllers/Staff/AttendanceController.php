<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = StaffAttendance::where('user_id', auth()->id())
            ->with('shift')
            ->latest('date')
            ->paginate(15);

        $shifts = Shift::where('restaurant_id', auth()->user()->restaurant_id)->get();

        $today = StaffAttendance::where('user_id', auth()->id())
            ->whereDate('date', now()->toDateString())
            ->first();

        return view('staff.attendance.index', compact('attendances', 'shifts', 'today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'action' => 'required|in:clock_in,clock_out',
        ]);

        $today = now()->toDateString();

        $attendance = StaffAttendance::firstOrNew([
            'user_id' => auth()->id(),
            'date' => $today,
        ]);

        $attendance->shift_id = $validated['shift_id'];

        if ($validated['action'] === 'clock_in') {
            $attendance->clock_in = now();
        } else {
            $attendance->clock_out = now();
        }

        $attendance->save();

        return back()->with('success', ucfirst(str_replace('_', ' ', $validated['action'])) . ' recorded.');
    }
}