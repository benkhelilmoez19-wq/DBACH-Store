<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard principal (Statistiques)
     */
    public function index()
    {
        $revenuTotal = Order::where('status', 'paid')->sum('total_amount') ?? 0;
        $totalOrders = Order::count();
        $ordersEnAttente = Order::where('status', 'pending')->count();
        $totalClients = User::where('role', 'client')->count();
        $categories = Category::withCount('products')->get();
        $totalProducts = Product::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'revenuTotal', 
            'totalOrders', 
            'ordersEnAttente', 
            'totalClients', 
            'categories', 
            'totalProducts',
            'recentOrders'
        ));
    }

    /**
     * Traitement de la commande (Checkout)
     */
    public function processOrder(Request $request)
    {
        // 1. Validation des données du formulaire
        $request->validate([
            'address' => 'required|string|min:5',
            'phone'   => 'required|string|min:8',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Votre panier est vide.');
        }

        try {
            DB::beginTransaction();

            $total = 0;
            foreach ($cart as $details) {
                $total += $details['price'] * $details['quantity'];
            }

            // 2. Création de la commande (selon ta table 'orders')
            $order = Order::create([
                'user_id'          => Auth::id(),
                'total_amount'     => $total,
                'status'           => 'pending',
                'shipping_address' => $request->address, // Nom exact dans ton SQL
                // Note: La colonne 'phone' n'existe pas dans ton SQL pour la table orders.
            ]);

            // 3. Ajout des produits (selon ta table 'order_items')
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id'          => $order->id,
                    'product_id'        => $id,
                    'quantity'          => $details['quantity'],
                    'price_at_purchase' => $details['price'], // Nom exact dans ton SQL
                    'variant_info'      => $details['category'] ?? null,
                ]);
            }

            DB::commit();

            // 4. Vider le panier
            session()->forget('cart');

            return redirect()->route('home')->with('success', 'Félicitations ! Votre commande chez MOEZ DBACH a été validée.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la commande : ' . $e->getMessage());
        }
    }

    /**
     * Liste complète des commandes
     */
    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Voir les détails d'une commande (orderShow dans ton web.php)
     */
    public function orderShow($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Mise à jour du statut (orderUpdateStatus dans ton web.php)
     */
    public function orderUpdateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour !');
    }

    /**
     * Gestion des Avis Clients
     */
    public function reviews()
    {
        $reviews = Review::with(['user', 'product'])->latest()->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Supprimer un avis (reviewDestroy dans ton web.php)
     */
    public function reviewDestroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Avis supprimé avec succès.');
    }
}