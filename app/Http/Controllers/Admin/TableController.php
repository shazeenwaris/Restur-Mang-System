<?php

namespace App\Http\Controllers\Admin;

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

        return view('admin.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:50',
        ]);

        TableModel::create([
            'restaurant_id' => auth()->user()->restaurant_id,
            'table_number' => $validated['table_number'],
            'status' => 'free',
        ]);

        return back()->with('success', 'Table added successfully.');
    }

    public function update(Request $request, TableModel $table)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:50',
            'status' => 'required|in:free,occupied,reserved',
        ]);

        $table->update($validated);

        return back()->with('success', 'Table updated successfully.');
    }

    public function destroy(TableModel $table)
    {
        $table->delete();

        return back()->with('success', 'Table deleted successfully.');
    }
}