<?php

namespace App\Models; // IMPORTANT : Doit être Models, pas Controllers

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * Si une colonne manque ici, la commande ne s'enregistrera pas !
     */
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
        'payment_method',
        'notes'
    ];

    /**
     * Relation : Une commande appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Une commande contient plusieurs articles (OrderItems)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Formate le prix total pour l'affichage (ex: 150.000 DT)
     */
    public function getFormattedTotalAttribute()
    {
        return number_format($this->total_amount, 3, '.', ' ') . ' DT';
    }
}