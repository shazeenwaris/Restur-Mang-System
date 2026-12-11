<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\TableModel;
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

        $reservations = $query->latest()->paginate(10)->withQueryString();
        $tables = TableModel::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('admin.reservations.index', compact('reservations', 'tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'reservation_time' => 'required|date',
        ]);

        Reservation::create(array_merge($validated, [
            'restaurant_id' => auth()->user()->restaurant_id,
            'status' => 'pending',
        ]));

        TableModel::where('id', $validated['table_id'])->update(['status' => 'reserved']);

        return back()->with('success', 'Reservation created successfully.');
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update($validated);

        if ($validated['status'] === 'cancelled') {
            TableModel::where('id', $reservation->table_id)->update(['status' => 'free']);
        }

        return back()->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return back()->with('success', 'Reservation deleted successfully.');
    }
}