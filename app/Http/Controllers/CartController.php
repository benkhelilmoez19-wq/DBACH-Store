<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Affiche le contenu du panier (La vue Mauve Premium)
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Ajoute un produit au panier (Gère AJAX et Form classique)
     */
    public function add(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);
        $cart = session()->get('cart', []);
        
        // Récupération de la taille (par défaut 'Unique')
        $size = $request->input('size', 'Unique');
        
        // Clé unique pour différencier le même produit avec des tailles différentes
        $cartKey = $id . '_' . $size;

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "product_id" => $id,
                "name"       => $product->name,
                "quantity"   => 1,
                "price"      => $product->final_price, // Utilise le prix après remise
                "image"      => $product->image,
                "size"       => $size,
                "category"   => $product->category->name ?? 'Premium Collection'
            ];
        }

        session()->put('cart', $cart);

        // Calcul du nombre total d'articles (somme des quantités)
        $totalCount = collect($cart)->sum('quantity');

        if($request->ajax()){
            return response()->json([
                'success'   => true,
                'cartCount' => $totalCount,
                'message'   => 'Le style (Taille: '.$size.') a été ajouté !'
            ]);
        }

        return redirect()->back()->with('success', 'Article ajouté au panier m3alem !');
    }

    /**
     * Supprime un article spécifique du panier
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produit retiré du panier.');
    }

    /**
     * Optionnel : Vide complètement le panier
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Le panier est vide.');
    }
}