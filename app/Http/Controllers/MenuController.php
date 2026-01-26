<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $menuGroups = Menu::with('category')
            ->orderBy('category_id')
            ->orderBy('id')
            ->paginate(30);

        return Inertia::render('app/menu/Index', [
            'menuGroups' => $menuGroups
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('app/menu/Create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menunummer' => [
                'required',
                'integer',
                Rule::unique('menus')->where(function ($query) use ($request) {
                    return $query->where('menunummer', $request->menunummer)
                        ->where('menu_toevoeging', $request->menu_toevoeging);
                }),
            ],
            'naam' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'beschrijving' => 'nullable|string',
            'menu_toevoeging' => 'nullable|string',
        ]);

        Menu::create($validated);

        return redirect()->route('app.menu.index')->with('success', 'Gerecht aangemaakt!');
    }

    public function edit(Menu $menu): Response
    {
        return Inertia::render('app/menu/Edit', [
            'menu' => $menu,
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'menunummer' => [
                'required',
                'integer',
                Rule::unique('menus')->where(function ($query) use ($request) {
                    return $query->where('menunummer', $request->menunummer)
                        ->where('menu_toevoeging', $request->menu_toevoeging);
                })->ignore($menu->id),
            ],
            'naam' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'beschrijving' => 'nullable|string',
            'menu_toevoeging' => 'nullable|string',
        ]);

        $menu->update($validated);

        return redirect()->route('app.menu.index')->with('success', 'Gerecht bijgewerkt!');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();
        return redirect()->route('app.menu.index')->with('success', 'Gerecht verwijderd!');
    }
}
