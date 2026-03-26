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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Pour les pulls (S, M, L, XL) ou pantalons (36, 38...)
            $table->string('size')->nullable(); 
            
            // Pour la longueur des pantalons (32, 34...)
            $table->string('length')->nullable(); 
            
            // Pour la couleur
            $table->string('color')->nullable(); 
            
            // Stock spécifique à cette combinaison (ex: Pantalon 36/32 en Bleu)
            $table->integer('stock')->default(0); 
            
            // Ajustement de prix (ex: +5.000 DT pour une taille spéciale)
            $table->decimal('price_modifier', 10, 3)->default(0); 
            
            $table->timestamps();
        });
    } // <-- L'accolade manquante était ici

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};