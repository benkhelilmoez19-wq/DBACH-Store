<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Liste des produits avec filtrage dynamique
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants']);

        // Recherche par nom ou description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Filtrage par catégorie
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('name', 'LIKE', '%' . $categorySlug . '%');
            });
        }

        $products = $query->latest()->get();
        
        // Groupement pour l'affichage Admin
        $groupedProducts = $products->groupBy(function ($item) {
            return $item->category->name ?? 'Sans Catégorie';
        });

        $categories = Category::all();

        return view('admin.products.index', compact('groupedProducts', 'products', 'categories'));
    }

    /**
     * AJOUT AU PANIER (Prend en compte la remise)
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        
        $size = $request->input('size', 'Unique');
        $cartKey = $id . '_' . $size;

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "product_id" => $id,
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->final_price, // Utilisation du prix après remise !
                "image" => $product->image,
                "size" => $size,
                "category" => $product->category->name ?? 'DBACH'
            ];
        }

        session()->put('cart', $cart);

        $totalCount = collect($cart)->sum('quantity');

        if($request->ajax()){
            return response()->json([
                'success' => true,
                'cartCount' => $totalCount,
                'message' => 'Article (Taille: '.$size.') ajouté au prix promo !'
            ]);
        }

        return redirect()->back()->with('success', 'Article ajouté au panier !');
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Enregistrement d'un nouveau produit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required|string', 
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'variants' => 'nullable|array',
        ]);

        $path = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount ?? 0,
            'category_id' => $request->category_id,
            'image' => $path,
            'stock' => $request->stock,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
        ]);

        // Gestion des variantes dynamiques
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['size'])) {
                    $product->variants()->create([
                        'size'   => $variant['size'],
                        'length' => $variant['length'] ?? null,
                        'stock'  => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produit créé avec succès m3alem !');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mise à jour du produit
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'variants' => 'nullable|array'
        ]);

        $data = $request->only(['name', 'description', 'price', 'discount', 'category_id', 'stock']);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Mise à jour des variantes : on supprime les anciennes et on recrée les nouvelles
        if ($request->has('variants')) {
            $product->variants()->delete();
            foreach ($request->variants as $variant) {
                if (!empty($variant['size'])) {
                    $product->variants()->create([
                        'size'   => $variant['size'],
                        'length' => $variant['length'] ?? null,
                        'stock'  => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Mise à jour effectuée m3alem !');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé !');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'variants'])->findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->limit(4)
                                  ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}