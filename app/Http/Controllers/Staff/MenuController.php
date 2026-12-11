<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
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

        $menuItems = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)->get();

        return view('staff.menu.index', compact('menuItems', 'categories'));
    }
}