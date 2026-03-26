<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Liaison avec la commande
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Liaison avec le produit (vêtement ou accessoire)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Informations sur l'article au moment de l'achat
            $table->integer('quantity')->default(1);
            $table->decimal('price_at_purchase', 10, 3); // Prix en DT avec 3 décimales
            
            // Optionnel : Pour stocker la taille ou la couleur choisie
            $table->string('variant_info')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};