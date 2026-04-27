<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = \App\Models\MenuItem::with('category')->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        $categories = \App\Models\MenuCategory::all();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'menu_category_id' => 'required|exists:menu_categories,id',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'prep_time' => 'required|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'tags' => 'nullable|string',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menus'), $filename);
            $data['image'] = '/images/menus/' . $filename;
        }

        if (!empty($data['tags'])) {
            $data['tags'] = array_map('trim', explode(',', $data['tags']));
        } else {
            $data['tags'] = null;
        }

        \App\Models\MenuItem::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(\App\Models\MenuItem $menu)
    {
        $categories = \App\Models\MenuCategory::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, \App\Models\MenuItem $menu)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'menu_category_id' => 'required|exists:menu_categories,id',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'prep_time' => 'required|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'tags' => 'nullable|string',
        ]);

        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menus'), $filename);
            $data['image'] = '/images/menus/' . $filename;
        }

        if (!empty($data['tags'])) {
            $data['tags'] = array_map('trim', explode(',', $data['tags']));
        } else {
            $data['tags'] = null;
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(\App\Models\MenuItem $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}
