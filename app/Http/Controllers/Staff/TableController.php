<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\TableModel;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = TableModel::where('restaurant_id', auth()->user()->restaurant_id)
            ->latest()
            ->paginate(10);

        return view('staff.tables.index', compact('tables'));
    }

    public function update(Request $request, TableModel $table)
    {
        $validated = $request->validate([
            'status' => 'required|in:free,occupied,reserved',
        ]);

        $table->update($validated);

        return back()->with('success', 'Table status updated.');
    }
}