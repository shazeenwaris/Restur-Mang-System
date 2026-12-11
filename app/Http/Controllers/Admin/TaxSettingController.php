<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxSetting;
use Illuminate\Http\Request;

class TaxSettingController extends Controller
{
    public function index()
    {
        $taxSettings = TaxSetting::where('restaurant_id', auth()->user()->restaurant_id)
            ->latest()
            ->paginate(10);

        return view('admin.tax-settings.index', compact('taxSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
        ]);

        TaxSetting::create(array_merge($validated, [
            'restaurant_id' => auth()->user()->restaurant_id,
            'is_active' => true,
        ]));

        return back()->with('success', 'Tax setting added successfully.');
    }

    public function update(Request $request, TaxSetting $taxSetting)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $taxSetting->update($validated);

        return back()->with('success', 'Tax setting updated successfully.');
    }

    public function destroy(TaxSetting $taxSetting)
    {
        $taxSetting->delete();

        return back()->with('success', 'Tax setting deleted successfully.');
    }
}