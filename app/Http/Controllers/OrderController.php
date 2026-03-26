<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Traite la commande et renvoie une réponse JSON pour le script AJAX.
     */
    public function process(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'address' => 'required|string|min:2',
            'phone' => 'required|string|min:8',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            // Renvoie une erreur JSON au lieu d'une redirection pour éviter le crash JS
            return response()->json([
                'success' => false, 
                'error' => 'Votre panier est vide !'
            ], 400);
        }

        try {
            // Utilisation d'une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            $total = 0;
            foreach ($cart as $details) {
                $total += $details['price'] * $details['quantity'];
            }

            // 2. Création de la commande (Table 'orders')
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->address,
            ]);

            // 3. Enregistrement des articles (Table 'order_items')
            foreach ($cart as $key => $details) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $details['product_id'], // Utilise l'ID produit stocké dans le tableau, pas la clé $key
                    'quantity'   => $details['quantity'],
                    'price_at_purchase' => $details['price'],
                    'variant_info' => $details['size'] ?? null,
                ]);
            }

            DB::commit();

            // 4. Vider le panier après succès
            session()->forget('cart');

            // RÉPONSE JSON : Indispensable pour ton script dans index.blade.php
            return response()->json([
                'success' => true,
                'message' => 'Commande validée m3alem !'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur commande : " . $e->getMessage());
            
            return response()->json([
                'success' => false, 
                'error' => 'Erreur lors de la commande : ' . $e->getMessage()
            ], 500);
        }
    }
}