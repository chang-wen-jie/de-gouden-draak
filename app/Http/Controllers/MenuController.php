<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuController extends Controller
{
    public function index()
    {
        $menuGroups = Menu::with('category')
            ->orderBy('category_id')
            ->orderBy('id')
            ->get();

        return Inertia::render('app/menu/Index', [
            'menuGroups' => $menuGroups
        ]);
    }

    public function create()
    {
        return Inertia::render('app/menu/Create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menunummer' => 'required|string|unique:menus,menunummer',
            'naam' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'beschrijving' => 'nullable|string',
            'menu_toevoeging' => 'nullable|string',
        ]);

        Menu::create($validated);

        return redirect()->route('app.menu.index')->with('success', 'Gerecht aangemaakt!');
    }

    public function edit(Menu $menu)
    {
        return Inertia::render('app/menu/Edit', [
            'menu' => $menu,
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'menunummer' => 'required|string|unique:menus,menunummer,' . $menu->id,
            'naam' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'beschrijving' => 'nullable|string',
            'menu_toevoeging' => 'nullable|string',
        ]);

        $menu->update($validated);

        return redirect()->route('app.menu.index')->with('success', 'Gerecht bijgewerkt!');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('app.menu.index')->with('success', 'Gerecht verwijderd!');
    }
}
