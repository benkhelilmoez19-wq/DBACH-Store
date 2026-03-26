<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Category::withCount('products')
            ->when($search, function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
            // 'image' est NULL par défaut dans ta BDD
        ]);

        return redirect()->back()->with('success', 'Catégorie ajoutée !');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->back()->with('success', 'Catégorie mise à jour !');
    }

    public function destroy(Category $category)
    {
        // On vérifie s'il y a des produits liés (clé étrangère products_category_id_foreign)
        if($category->products()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible : cette catégorie contient des articles !');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée !');
    }
}