<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::where('restaurant_id', auth()->user()->restaurant_id)
            ->with('table');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->orderBy('reservation_time')->paginate(10)->withQueryString();

        return view('staff.reservations.index', compact('reservations'));
    }
}