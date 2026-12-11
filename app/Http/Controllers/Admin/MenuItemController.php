<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::where('restaurant_id', auth()->user()->restaurant_id)
            ->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $menuItems = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('admin.menu-items.index', compact('menuItems', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)->get();
        $ingredients = Ingredient::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('admin.menu-items.create', compact('categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'boolean',
            'ingredients' => 'nullable|array',
            'ingredients.*.id' => 'exists:ingredients,id',
            'ingredients.*.quantity' => 'nullable|numeric|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-items', 'public');
        }

        $menuItem = MenuItem::create([
            'restaurant_id' => auth()->user()->restaurant_id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available', true),
        ]);

        if ($request->filled('ingredients')) {
            $syncData = [];
            foreach ($request->ingredients as $ingredient) {
                if (!empty($ingredient['id']) && !empty($ingredient['quantity'])) {
                    $syncData[$ingredient['id']] = ['quantity_required' => $ingredient['quantity']];
                }
            }
            $menuItem->ingredients()->sync($syncData);
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menuItem)
    {
        $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)->get();
        $ingredients = Ingredient::where('restaurant_id', auth()->user()->restaurant_id)->get();
        $menuItem->load('ingredients');

        return view('admin.menu-items.edit', compact('menuItem', 'categories', 'ingredients'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'boolean',
            'ingredients' => 'nullable|array',
            'ingredients.*.id' => 'exists:ingredients,id',
            'ingredients.*.quantity' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete($menuItem->image);
            }
            $validated['image'] = $request->file('image')->store('menu-items', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available', true);

        $menuItem->update($validated);

        if ($request->filled('ingredients')) {
            $syncData = [];
            foreach ($request->ingredients as $ingredient) {
                if (!empty($ingredient['id']) && !empty($ingredient['quantity'])) {
                    $syncData[$ingredient['id']] = ['quantity_required' => $ingredient['quantity']];
                }
            }
            $menuItem->ingredients()->sync($syncData);
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $menuItem->delete();

        return back()->with('success', 'Menu item deleted successfully.');
    }
}