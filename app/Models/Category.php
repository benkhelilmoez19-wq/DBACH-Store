<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug', 'image'])]
class Category extends Model
{
    use HasFactory;

    /**
     * Relation : Une catégorie contient plusieurs produits.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Helper : Compter le nombre d'articles dans cette catégorie.
     */
    public function productsCount(): int
    {
        return $this->products()->count();
    }
}