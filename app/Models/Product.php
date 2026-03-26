<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     */
    protected $fillable = [
        'category_id', 
        'name', 
        'description', 
        'price', 
        'discount', // Ajouté pour la gestion des remises
        'stock', 
        'image', 
        'is_featured'
    ];

    /**
     * RELATION : Un produit appartient à une catégorie.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * RELATION : Un produit a plusieurs variantes (Tailles et Longueurs).
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * RELATION : Un produit peut apparaître dans plusieurs lignes de commandes.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS & ACCESSORS (Logique de prix et stock)
    |--------------------------------------------------------------------------
    */

    /**
     * CALCUL : Récupérer le prix final après remise.
     * Utilisation : $product->final_price
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->discount > 0) {
            return $this->price - ($this->price * ($this->discount / 100));
        }
        return $this->price;
    }

    /**
     * AFFICHAGE : Formater le prix final (ex: 45.500 DT).
     * Utilisation : $product->formatted_final_price
     */
    public function getFormattedFinalPriceAttribute(): string
    {
        return number_format($this->final_price, 3, '.', ' ') . ' DT';
    }

    /**
     * AFFICHAGE : Formater le prix d'origine (barré).
     * Utilisation : $product->formatted_old_price
     */
    public function getFormattedOldPriceAttribute(): string
    {
        return number_format($this->price, 3, '.', ' ') . ' DT';
    }

    /**
     * HELPER : Vérifier si le produit est en rupture de stock.
     */
    public function outOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * HELPER : Vérifier si le produit a une promotion active.
     */
    public function hasDiscount(): bool
    {
        return $this->discount > 0;
    }
}