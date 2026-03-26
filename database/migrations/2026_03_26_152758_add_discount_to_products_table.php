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
        Schema::table('products', function (Blueprint $table) {
            // Ajoute la colonne discount après le prix
            // decimal(5,2) permet d'aller jusqu'à 100.00%
            $table->decimal('discount', 5, 2)->default(0)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Supprime la colonne si on fait un rollback
            $table->dropColumn('discount');
        });
    }
};